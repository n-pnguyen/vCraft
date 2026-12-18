<?php

namespace Tests\Feature\Public;

use App\Models\Product;
use App\Models\User;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFeaturedTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_only_shows_featured_active_workshops_and_public_products(): void
    {
        $this->withoutVite();
        $this->seed(CategorySeeder::class);

        $active = $this->workshop('Xưởng tiêu biểu', 'active', true, true);
        $this->workshop('Xưởng không tiêu biểu', 'active', true, false);
        $pending = $this->workshop('Xưởng chưa duyệt', 'active', false, true);
        $locked = $this->workshop('Xưởng bị khóa', 'locked', true, true);

        foreach ([[$active, 'Bình công khai', 'published', false], [$active, 'Bình chưa công bố', 'hidden', false], [$active, 'Bình bị ẩn', 'published', true], [$pending, 'Bình chưa duyệt', 'published', false], [$locked, 'Bình bị khóa', 'published', false]] as [$workshop, $name, $status, $hidden]) {
            Product::factory()->create(['workshop_id' => $workshop->id, 'name' => $name, 'status' => $status, 'hidden_by_admin' => $hidden]);
        }

        $this->get(route('home'))->assertOk()
            ->assertSee('Hộ sản xuất tiêu biểu')->assertSee('Sản phẩm nổi bật')
            ->assertSee('Xưởng tiêu biểu')->assertSee('Bình công khai')
            ->assertDontSee('Xưởng không tiêu biểu')->assertDontSee('Xưởng chưa duyệt')
            ->assertDontSee('Xưởng bị khóa')->assertDontSee('Bình chưa công bố')
            ->assertDontSee('Bình bị ẩn')->assertDontSee('Bình chưa duyệt')->assertDontSee('Bình bị khóa');
    }

    private function workshop(string $name, string $status, bool $approved, bool $featured): Workshop
    {
        $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => $status]);

        return Workshop::create([
            'user_id' => $user->id, 'name' => $name, 'slug' => 'xuong-'.$user->id,
            'owner_name' => 'Chủ hộ', 'style' => 'traditional', 'short_intro' => 'Giới thiệu',
            'family_history' => 'Câu chuyện', 'address' => 'Bát Tràng',
            'approved_at' => $approved ? now() : null, 'is_featured' => $featured,
        ]);
    }
}
