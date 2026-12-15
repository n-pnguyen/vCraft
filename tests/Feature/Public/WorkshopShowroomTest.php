<?php

namespace Tests\Feature\Public;

use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkshopShowroomTest extends TestCase
{
    use RefreshDatabase;

    public function test_showroom_only_lists_visible_content_of_selected_workshop(): void
    {
        Storage::fake('local');
        $this->seed([UserSeeder::class, CategorySeeder::class, WorkshopSeeder::class]);
        [$shop, $other] = Workshop::active()->take(2)->get();
        $lot = ProductionLot::factory()->for($shop)->create(['is_public' => true]);
        $private = ProductionLot::factory()->for($shop)->create(['is_public' => false]);
        $products = Product::factory()->for($lot)->state(['status' => Product::STATUS_PUBLISHED]);
        $products->create(['name' => 'Bình trưng bày']);
        $products->create(['name' => 'Bình bị ẩn', 'hidden_by_admin' => true]);
        $products->create(['name' => 'Bình chưa đăng', 'status' => Product::STATUS_HIDDEN]);
        foreach ([[$shop, 'da-dang', now()], [$shop, 'hen-gio', now()->addDay()], [$other, 'ho-khac', now()]] as [$owner, $slug, $date]) {
            $owner->posts()->create(['slug' => $slug, 'title' => $slug, 'body' => 'Gốm', 'published_at' => $date]);
        }
        $this->withoutVite()->get(route('workshops.show', $shop->slug))->assertOk()
            ->assertSee('Bình trưng bày')->assertDontSee('Bình bị ẩn')->assertDontSee('Bình chưa đăng')
            ->assertSee('da-dang')->assertDontSee('hen-gio')->assertDontSee('ho-khac')
            ->assertSee($lot->qr_token)->assertDontSee($private->qr_token)
            ->assertSee(route('buyer.quotes.create', ['ho' => $shop->slug]));
    }
}
