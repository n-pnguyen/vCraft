<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// S1-2 (C01): quản lý người dùng, cấp tài khoản hộ, khóa/mở khóa (TC04)
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
    }

    private function user(string $role, string $status): User
    {
        return User::factory()->create(['role' => $role, 'status' => $status]);
    }

    private function artisanPayload(array $overrides = []): array
    {
        $category = Category::create(['name' => 'Bình lọ', 'slug' => 'binh-lo']);

        return array_merge([
            'name' => 'Nguyễn Văn Gốm',
            'email' => 'moi@vcraft.test',
            'phone' => '0912345678',
            'workshop_name' => 'Xưởng Gốm Mới',
            'style' => 'traditional',
            'short_intro' => 'Hộ do Ban quản lý cấp tài khoản',
            'family_history' => 'Ba đời làm gốm',
            'address' => 'Bát Tràng, Gia Lâm, Hà Nội',
            'latitude' => 20.975,
            'longitude' => 105.913,
            'categories' => [$category->id],
        ], $overrides);
    }

    // ---- Danh sách + phân quyền ----

    public function test_admin_sees_user_list_with_filter(): void
    {
        $this->user(User::ROLE_BUYER, User::STATUS_ACTIVE)->update(['email' => 'mua@vcraft.test']);
        $this->user(User::ROLE_ARTISAN, User::STATUS_ACTIVE)->update(['email' => 'ho@vcraft.test']);

        $this->actingAs($this->admin())
            ->get(route('admin.users.index', ['vai-tro' => 'buyer']))
            ->assertOk()
            ->assertSee('mua@vcraft.test')
            ->assertDontSee('ho@vcraft.test');
    }

    public function test_non_admin_gets_403(): void
    {
        $buyer = $this->user(User::ROLE_BUYER, User::STATUS_ACTIVE);
        $target = $this->user(User::ROLE_BUYER, User::STATUS_ACTIVE);

        $this->actingAs($buyer)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($buyer)->patchJson(route('admin.users.lock', $target))->assertForbidden();
        $this->assertSame(User::STATUS_ACTIVE, $target->fresh()->status);
    }

    // ---- Cấp tài khoản hộ (docs/04 mục 8.3 bước 5) ----

    public function test_admin_creates_artisan_who_can_log_in_with_temp_password(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->artisanPayload())
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('temp_account');

        $password = $response->getSession()->get('temp_account')['password'];

        $artisan = User::where('email', 'moi@vcraft.test')->firstOrFail();
        $this->assertSame(User::ROLE_ARTISAN, $artisan->role);
        $this->assertSame(User::STATUS_ACTIVE, $artisan->status);

        $workshop = $artisan->workshop;
        $this->assertSame('xuong-gom-moi', $workshop->slug);
        $this->assertSame($admin->id, $workshop->approved_by);
        $this->assertNotNull($workshop->approved_at);
        $this->assertNull($workshop->membership_proof_path);
        $this->assertCount(1, $workshop->categories);

        // Mật khẩu tạm đăng nhập được ngay
        auth()->logout();
        $this->post(route('login.store'), ['email' => 'moi@vcraft.test', 'password' => $password])
            ->assertRedirect(route('artisan.dashboard'));
        $this->assertAuthenticatedAs($artisan);
    }

    public function test_create_rejects_location_outside_village(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), $this->artisanPayload(['latitude' => 21.5]))
            ->assertSessionHasErrors('latitude');

        $this->assertDatabaseMissing('users', ['email' => 'moi@vcraft.test']);
    }

    // D22 (A07): form Admin dùng chung ô chọn giờ mở cửa
    public function test_create_saves_opening_hours_in_d22_format(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), $this->artisanPayload([
                'opening_time' => '08:00',
                'closing_time' => '18:00',
                'opening_days' => 'T2–T7',
            ]))
            ->assertRedirect(route('admin.users.index'));

        $workshop = User::where('email', 'moi@vcraft.test')->firstOrFail()->workshop;
        $this->assertSame('08:00–18:00, T2–T7', $workshop->opening_hours);
    }

    // ---- Khóa / mở khóa ----

    public function test_lock_and_unlock_write_separate_actions(): void
    {
        $admin = $this->admin();
        $artisan = $this->user(User::ROLE_ARTISAN, User::STATUS_ACTIVE);

        $this->actingAs($admin)
            ->patchJson(route('admin.users.lock', $artisan))
            ->assertOk()
            ->assertJson(['status' => 'locked']);
        $this->assertSame(User::STATUS_LOCKED, $artisan->fresh()->status);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'user_locked', 'user_id' => $admin->id, 'subject_id' => $artisan->id,
        ]);

        $artisan->forceFill(['failed_logins' => 3])->save();

        $this->actingAs($admin)
            ->patchJson(route('admin.users.unlock', $artisan))
            ->assertOk()
            ->assertJson(['status' => 'active']);
        $fresh = $artisan->fresh();
        $this->assertSame(User::STATUS_ACTIVE, $fresh->status);
        $this->assertSame(0, $fresh->failed_logins);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'user_unlocked', 'user_id' => $admin->id, 'subject_id' => $artisan->id,
        ]);
        // Mở khóa không bị đếm nhầm thành khóa (D20)
        $this->assertSame(1, \App\Models\ActivityLog::where('action', 'user_locked')->count());
    }

    public function test_admin_cannot_lock_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patchJson(route('admin.users.lock', $admin))
            ->assertStatus(409)
            ->assertJson(['code' => 'USER_STATUS_CONFLICT']);

        $this->assertSame(User::STATUS_ACTIVE, $admin->fresh()->status);
        $this->assertDatabaseMissing('activity_logs', ['action' => 'user_locked']);
    }

    public function test_cannot_lock_pending_or_rejected(): void
    {
        $admin = $this->admin();

        foreach ([User::STATUS_PENDING, User::STATUS_REJECTED] as $status) {
            $artisan = $this->user(User::ROLE_ARTISAN, $status);

            $this->actingAs($admin)
                ->patchJson(route('admin.users.lock', $artisan))
                ->assertStatus(409);

            $this->assertSame($status, $artisan->fresh()->status);
        }
    }

    public function test_unlock_active_account_returns_409(): void
    {
        $this->actingAs($this->admin())
            ->patchJson(route('admin.users.unlock', $this->user(User::ROLE_BUYER, User::STATUS_ACTIVE)))
            ->assertStatus(409);
    }

    public function test_form_submit_conflict_redirects_back_with_error(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->patch(route('admin.users.lock', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('user');
    }

    // ---- TC04: tài khoản bị khóa bị đăng xuất ở lần yêu cầu kế tiếp ----

    public function test_locked_user_is_logged_out_on_next_page_request(): void
    {
        $artisan = $this->user(User::ROLE_ARTISAN, User::STATUS_ACTIVE);
        $this->actingAs($artisan)->get(route('artisan.dashboard'))->assertOk();

        $artisan->update(['status' => User::STATUS_LOCKED]);

        $this->get(route('artisan.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Tài khoản đã bị Ban quản lý khóa.']);
        $this->assertGuest();
    }

    public function test_locked_user_gets_401_json_on_ajax(): void
    {
        $artisan = $this->user(User::ROLE_ARTISAN, User::STATUS_LOCKED);

        // Middleware chạy trước role:admin nên nhận 401 chứ không phải 403
        $this->actingAs($artisan)
            ->patchJson(route('ajax.admin.approvals.approve', $artisan))
            ->assertStatus(401)
            ->assertJson(['code' => 'ACCOUNT_INACTIVE', 'message' => 'Tài khoản đã bị Ban quản lý khóa.']);
        $this->assertGuest();
        $this->assertDatabaseMissing('activity_logs', ['action' => 'forbidden_access']);
    }
}
