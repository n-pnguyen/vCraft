<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// S3-3 (C06): trang nhật ký hoạt động – lọc theo action, ngày; phân trang (TC14, TC34)
class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
    }

    private function log(string $action, ?User $user = null, array $meta = [], ?string $at = null): ActivityLog
    {
        $log = ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'ip' => '10.0.0.1',
            'user_agent' => 'PHPUnit',
            'meta' => $meta ?: null,
        ]);

        if ($at) {
            $log->forceFill(['created_at' => Carbon::parse($at)])->save();
        }

        return $log;
    }

    public function test_chi_admin_xem_duoc_nhat_ky(): void
    {
        $this->get(route('admin.logs.index'))->assertRedirect(route('login'));

        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
        $this->actingAs($buyer)->get(route('admin.logs.index'))->assertForbidden();

        // EnsureRole ghi lại lần truy cập trái phép (TC14)
        $this->assertDatabaseHas('activity_logs', ['user_id' => $buyer->id, 'action' => 'forbidden_access']);
    }

    public function test_hien_nguoi_thuc_hien_khach_va_he_thong(): void
    {
        $admin = $this->admin();
        $artisan = User::factory()->create(['name' => 'Hộ Gửi Chào Giá', 'role' => User::ROLE_ARTISAN]);
        $this->log('login_failed', null, ['email' => 'sai@vcraft.test']);
        $this->log('quote_status_changed', $artisan, ['from' => 'sent', 'to' => 'bidding', 'by' => 'system']);

        $this->actingAs($admin)->get(route('admin.logs.index'))
            ->assertOk()
            ->assertSee('Khách')
            ->assertSee('sai@vcraft.test')
            ->assertSee('Hệ thống')
            ->assertSee('theo yêu cầu của Hộ Gửi Chào Giá')
            ->assertSee('10.0.0.1');
    }

    public function test_loc_theo_hanh_dong(): void
    {
        $admin = $this->admin();
        $this->log('forbidden_access', null, ['path' => 'xuong/san-pham/9/sua']);
        $this->log('logout', null, ['path' => 'khong-hien']);

        $response = $this->actingAs($admin)->get(route('admin.logs.index', ['hanh-dong' => 'forbidden_access']));

        $response->assertOk()->assertSee('xuong/san-pham/9/sua')->assertDontSee('khong-hien');
        $this->assertSame(['forbidden_access'], $response->viewData('logs')->pluck('action')->all());
    }

    public function test_loc_theo_ngay_tinh_het_ngay_cuoi(): void
    {
        $admin = $this->admin();
        $this->log('logout', null, ['n' => 'truoc'], '2026-12-09 23:59:59');
        $this->log('logout', null, ['n' => 'dau-ngay'], '2026-12-10 00:00:00');
        $this->log('logout', null, ['n' => 'cuoi-ngay'], '2026-12-11 23:59:59');
        $this->log('logout', null, ['n' => 'sau'], '2026-12-12 00:00:00');

        $logs = $this->actingAs($admin)
            ->get(route('admin.logs.index', ['tu-ngay' => '2026-12-10', 'den-ngay' => '2026-12-11']))
            ->assertOk()
            ->viewData('logs');

        $this->assertEqualsCanonicalizing(['dau-ngay', 'cuoi-ngay'], $logs->pluck('meta.n')->all());
    }

    public function test_bo_loc_sai_quay_ve_trang_kem_loi(): void
    {
        $admin = $this->admin();

        // Trang GET: Form Request lỗi → 302 + lỗi trong phiên (không phải 422)
        $this->actingAs($admin)
            ->get(route('admin.logs.index', ['hanh-dong' => 'xoa_du_lieu', 'tu-ngay' => '2026-12-11', 'den-ngay' => '2026-12-10']))
            ->assertRedirect(route('admin.logs.index'))
            ->assertSessionHasErrors(['hanh-dong', 'den-ngay']);

        $this->actingAs($admin)
            ->get(route('admin.logs.index', ['tu-ngay' => '10/12/2026']))
            ->assertSessionHasErrors('tu-ngay');
    }

    public function test_phan_trang_24_dong_moi_nhat_truoc(): void
    {
        $admin = $this->admin();
        foreach (range(1, 30) as $i) {
            $this->log('logout', null, ['i' => $i], Carbon::parse('2026-12-01 08:00')->addMinutes($i)->toDateTimeString());
        }

        $page1 = $this->actingAs($admin)->get(route('admin.logs.index', ['hanh-dong' => 'logout']))->viewData('logs');
        $this->assertCount(24, $page1->items());
        $this->assertSame(30, $page1->first()->meta['i']);
        $this->assertSame(30, $page1->total());

        $page2 = $this->actingAs($admin)->get(route('admin.logs.index', ['hanh-dong' => 'logout', 'page' => 2]))
            ->assertSee('hanh-dong=logout', false)   // withQueryString giữ bộ lọc ở link phân trang
            ->viewData('logs');
        $this->assertCount(6, $page2->items());
    }
}
