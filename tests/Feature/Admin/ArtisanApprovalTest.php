<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// S1-2 (C01): duyệt / từ chối hộ qua AJAX, xem giấy xác nhận (TC02, TC03)
class ArtisanApprovalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
    }

    private function pendingArtisan(?string $proofPath = null): User
    {
        $user = User::factory()->create([
            'email' => 'pending@vcraft.test',
            'password' => 'password',
            'role' => User::ROLE_ARTISAN,
            'status' => User::STATUS_PENDING,
        ]);

        Workshop::create([
            'user_id' => $user->id,
            'name' => 'Gốm Đất Mới',
            'slug' => 'gom-dat-moi',
            'owner_name' => $user->name,
            'style' => 'traditional',
            'short_intro' => 'Hộ mới đăng ký',
            'family_history' => 'Lịch sử gia đình',
            'address' => 'Bát Tràng, Gia Lâm, Hà Nội',
            'latitude' => 20.975,
            'longitude' => 105.913,
            'membership_proof_path' => $proofPath,
        ]);

        return $user;
    }

    public function test_admin_sees_pending_list(): void
    {
        $this->pendingArtisan();

        $this->actingAs($this->admin())
            ->get(route('admin.approvals.index'))
            ->assertOk()
            ->assertSee('Gốm Đất Mới');
    }

    public function test_approve_activates_account_and_artisan_can_log_in(): void
    {
        $admin = $this->admin();
        $artisan = $this->pendingArtisan();

        $this->actingAs($admin)
            ->patchJson(route('ajax.admin.approvals.approve', $artisan))
            ->assertOk()
            ->assertJsonStructure(['message']);

        $this->assertSame(User::STATUS_ACTIVE, $artisan->fresh()->status);
        $workshop = $artisan->workshop()->first();
        $this->assertSame($admin->id, $workshop->approved_by);
        $this->assertNotNull($workshop->approved_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'artisan_approved', 'user_id' => $admin->id]);

        // Hộ vừa duyệt đăng nhập được ngay (TC02)
        auth()->logout();
        $this->post(route('login.store'), ['email' => 'pending@vcraft.test', 'password' => 'password'])
            ->assertRedirect(route('artisan.dashboard'));
        $this->assertAuthenticatedAs($artisan->fresh());
    }

    public function test_approving_twice_returns_409(): void
    {
        $admin = $this->admin();
        $artisan = $this->pendingArtisan();

        $this->actingAs($admin)->patchJson(route('ajax.admin.approvals.approve', $artisan))->assertOk();
        $this->actingAs($admin)->patchJson(route('ajax.admin.approvals.approve', $artisan))
            ->assertStatus(409)
            ->assertJsonPath('code', 'ARTISAN_NOT_PENDING');
    }

    public function test_reject_requires_reason(): void
    {
        $artisan = $this->pendingArtisan();

        $this->actingAs($this->admin())
            ->patchJson(route('ajax.admin.approvals.reject', $artisan), ['reject_reason' => '   '])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['reject_reason' => 'Vui lòng nhập lý do từ chối.']);

        $this->assertSame(User::STATUS_PENDING, $artisan->fresh()->status);
    }

    public function test_reject_saves_reason_and_logs(): void
    {
        $admin = $this->admin();
        $artisan = $this->pendingArtisan();

        $this->actingAs($admin)
            ->patchJson(route('ajax.admin.approvals.reject', $artisan), ['reject_reason' => 'Giấy xác nhận không rõ'])
            ->assertOk();

        $this->assertSame(User::STATUS_REJECTED, $artisan->fresh()->status);
        $this->assertSame('Giấy xác nhận không rõ', $artisan->workshop()->first()->reject_reason);
        $this->assertDatabaseHas('activity_logs', ['action' => 'artisan_rejected', 'user_id' => $admin->id]);
    }

    public function test_non_admin_gets_403(): void
    {
        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
        $artisan = $this->pendingArtisan();

        $this->actingAs($buyer)->get(route('admin.approvals.index'))->assertForbidden();
        $this->actingAs($buyer)->patchJson(route('ajax.admin.approvals.approve', $artisan))->assertForbidden();
        $this->assertSame(User::STATUS_PENDING, $artisan->fresh()->status);
    }

    public function test_proof_only_visible_to_admin(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('proofs/1/giay.jpg', 'fake-image');
        $artisan = $this->pendingArtisan('proofs/1/giay.jpg');

        $this->get(route('admin.approvals.proof', $artisan))->assertRedirect(route('login'));

        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
        $this->actingAs($buyer)->get(route('admin.approvals.proof', $artisan))->assertForbidden();

        $this->actingAs($this->admin())->get(route('admin.approvals.proof', $artisan))->assertOk();
    }
}
