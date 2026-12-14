<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use App\Repositories\StatsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// S3-3 (C06): dashboard số liệu từ StatsRepository (PDO), cảnh báo đăng nhập sai (TC29, TC34)
class StatsDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
    }

    private function workshop(string $slug, string $status, bool $approved = true): Workshop
    {
        $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => $status]);

        return Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng {$slug}",
            'slug' => $slug,
            'owner_name' => "Nghệ nhân {$slug}",
            'style' => 'modern',
            'short_intro' => 'Giới thiệu.',
            'family_history' => 'Lịch sử.',
            'address' => 'Bát Tràng, Hà Nội',
            'approved_at' => $approved ? now() : null,
        ]);
    }

    private function quote(string $code, string $status, Category $category): QuoteRequest
    {
        $buyer = User::factory()->create(['role' => User::ROLE_BUYER]);
        $quote = new QuoteRequest([
            'code' => $code,
            'buyer_id' => $buyer->id,
            'type' => 'open',
            'category_id' => $category->id,
            'title' => "Yêu cầu {$code}",
            'description' => 'Mô tả',
            'quantity' => 100,
            'unit' => 'chiếc',
            'needed_by' => '2027-01-31',
            'bidding_deadline' => '2027-01-15 17:00:00',
            'delivery_address' => 'Hà Nội',
            'contact_phone' => '0912345678',
        ]);
        // Chỉ dùng trong test để dựng dữ liệu; code thật đổi status qua QuoteStateMachine
        $quote->status = $status;
        $quote->save();

        return $quote;
    }

    private function failedLogins(int $count): void
    {
        foreach (range(1, $count) as $i) {
            ActivityLog::create(['action' => 'login_failed', 'ip' => '10.0.0.9', 'user_agent' => 'PHPUnit', 'meta' => ['email' => "x{$i}@vcraft.test"]]);
        }
    }

    public function test_chi_admin_xem_duoc_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $artisan = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_ACTIVE]);
        $this->actingAs($artisan)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_so_ho_theo_trang_thai_du_moi_trang_thai(): void
    {
        $this->workshop('ho-a', User::STATUS_ACTIVE);
        $this->workshop('ho-b', User::STATUS_ACTIVE);
        $this->workshop('ho-c', User::STATUS_PENDING, approved: false);
        $this->workshop('ho-d', User::STATUS_LOCKED);
        // User artisan chưa có hồ sơ xưởng không tính (INNER JOIN, D28)
        User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_PENDING]);

        $this->assertSame(
            ['pending' => 1, 'active' => 2, 'locked' => 1, 'rejected' => 0],
            app(StatsRepository::class)->workshopsByStatus(),
        );
    }

    public function test_yeu_cau_theo_trang_thai_va_san_pham_theo_danh_muc(): void
    {
        $binh = Category::create(['name' => 'Bình lọ', 'slug' => 'binh-lo', 'sort_order' => 1]);
        $gach = Category::create(['name' => 'Gạch gốm', 'slug' => 'gach-gom', 'sort_order' => 2]);

        $this->quote('YC-2026-0001', QuoteRequest::STATUS_DRAFT, $binh);
        $this->quote('YC-2026-0002', QuoteRequest::STATUS_BIDDING, $binh);
        $this->quote('YC-2026-0003', QuoteRequest::STATUS_BIDDING, $binh);

        $workshop = $this->workshop('ho-a', User::STATUS_ACTIVE);
        $lot = ProductionLot::factory()->for($workshop)->create();
        Product::factory()->count(3)->create(['production_lot_id' => $lot->id, 'category_id' => $binh->id]);

        $stats = app(StatsRepository::class);

        $quotes = $stats->quotesByStatus();
        $this->assertCount(7, $quotes);
        $this->assertSame(1, $quotes['draft']);
        $this->assertSame(2, $quotes['bidding']);
        $this->assertSame(0, $quotes['delivered']);

        // Danh mục chưa có sản phẩm vẫn hiện 0 (LEFT JOIN)
        $this->assertSame([
            ['name' => 'Bình lọ', 'slug' => 'binh-lo', 'total' => 3],
            ['name' => 'Gạch gốm', 'slug' => 'gach-gom', 'total' => 0],
        ], $stats->productsByCategory());

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Bình lọ')
            ->assertSee('data-stat="quotes-open">2<', false)
            ->assertSee('data-stat="workshops-active">1<', false);
    }

    public function test_dang_nhap_sai_chi_tinh_trong_24_gio(): void
    {
        $this->travelTo(now()->subHours(25));
        $this->failedLogins(5);   // quá 24h, không tính
        $this->travelBack();

        $this->travelTo(now()->subHours(23));
        $this->failedLogins(2);
        $this->travelBack();

        ActivityLog::create(['action' => 'login_success', 'ip' => '10.0.0.9', 'user_agent' => 'PHPUnit']);

        $this->assertSame(2, app(StatsRepository::class)->failedLoginsLast24h());
    }

    public function test_20_lan_sai_chua_canh_bao(): void
    {
        $this->failedLogins(StatsRepository::FAILED_LOGIN_ALERT);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-stat="failed-logins">20<', false)
            ->assertDontSee('Cảnh báo bảo mật');
    }

    public function test_21_lan_sai_hien_canh_bao_do(): void
    {
        $this->failedLogins(StatsRepository::FAILED_LOGIN_ALERT + 1);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('alert alert-danger', false)
            ->assertSee('Cảnh báo bảo mật')
            ->assertSee(route('admin.logs.index', ['hanh-dong' => 'login_failed']), false);
    }

    public function test_dang_nhap_sai_that_lam_tang_so_lieu(): void
    {
        // TC29: đăng nhập sai qua form thật → dashboard tăng số
        $this->post(route('login.store'), ['email' => 'khong-co@vcraft.test', 'password' => 'sai']);
        $this->post(route('login.store'), ['email' => $this->admin->email, 'password' => 'sai-mat-khau']);

        $this->assertSame(2, app(StatsRepository::class)->failedLoginsLast24h());
    }
}
