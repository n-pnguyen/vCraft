<?php

namespace Tests\Feature\Public;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HeaderAuthLinksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Route::get('/kiem-thu-menu', fn () => view('layouts.public'));
    }

    public function test_guest_sees_login_and_registration(): void
    {
        $this->get('/kiem-thu-menu')->assertOk()
            ->assertSee('Đăng nhập / Đăng ký')->assertDontSee('Đăng xuất');
    }

    public function test_admin_and_artisan_see_their_own_area_and_logout(): void
    {
        foreach ([User::ROLE_ADMIN => ['Quản trị', 'admin.dashboard'], User::ROLE_ARTISAN => ['Xưởng của tôi', 'artisan.dashboard']] as $role => [$label, $route]) {
            $this->actingAs(new User(['name' => '<Tên>', 'role' => $role]))
                ->get('/kiem-thu-menu')->assertOk()->assertSee($label)
                ->assertSee(route($route))->assertSee('&lt;Tên&gt;', false)
                ->assertSee('Đăng xuất')->assertDontSee('Đăng nhập / Đăng ký')
                ->assertSee('aria-expanded="false"', false)->assertSee(route('account.edit'));
        }
    }

    // S2-1 đã có route buyer.quotes.index nên người mua luôn thấy liên kết
    public function test_buyer_sees_quote_link(): void
    {
        $this->actingAs(new User(['name' => 'Người mua', 'role' => User::ROLE_BUYER]));
        $this->get('/kiem-thu-menu')->assertOk()->assertSee('Người mua')
            ->assertSee('Đăng xuất')->assertSee('Yêu cầu báo giá')
            ->assertSee(route('buyer.quotes.index'));
    }

    public function test_seeded_accounts_can_log_in_and_see_their_menu(): void
    {
        $this->seed(UserSeeder::class);

        foreach ([
            'admin@vcraft.test' => 'Quản trị',
            'baxoan@vcraft.test' => 'Xưởng của tôi',
            'ongly@vcraft.test' => 'Xưởng của tôi',
            'buyer@vcraft.test' => 'Người mua mẫu',
        ] as $email => $label) {
            $this->post(route('login.store'), ['email' => $email, 'password' => 'password'])
                ->assertRedirect();
            $this->assertAuthenticated();
            $this->get('/kiem-thu-menu')->assertOk()->assertSee($label)->assertSee('Đăng xuất');
            $this->post(route('logout'))->assertRedirect();
            $this->assertGuest();
        }
    }
}
