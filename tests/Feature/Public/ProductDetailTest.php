<?php

namespace Tests\Feature\Public;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_workshop_published_product_has_a_detail_page(): void
    {
        $product = $this->makeProduct();

        $this->withoutVite()->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($product->workshop->name)
            ->assertSee($product->productionLot->code);
    }

    public function test_unpublished_or_admin_hidden_products_are_not_public(): void
    {
        $unpublished = $this->makeProduct(['status' => Product::STATUS_HIDDEN]);
        $hiddenByAdmin = $this->makeProduct(['hidden_by_admin' => true]);

        $this->get(route('products.show', $unpublished->slug))->assertNotFound();
        $this->get(route('products.show', $hiddenByAdmin->slug))->assertNotFound();
    }

    public function test_product_of_inactive_workshop_is_not_public(): void
    {
        $unapproved = $this->makeProduct([], ['approved_at' => null]);
        $lockedOwnerProduct = $this->makeProduct([], [], User::STATUS_LOCKED);

        $this->get(route('products.show', $unapproved->slug))->assertNotFound();
        $this->get(route('products.show', $lockedOwnerProduct->slug))->assertNotFound();
    }

    public function test_recent_cookie_and_catalog_query_budget(): void
    {
        $first = $this->makeProduct();
        $second = $this->makeProduct();
        $this->withoutVite()->get(route('products.show', $first->slug))->assertOk()
            ->assertCookie('vc_recent', (string) $first->id);
        $this->assertSame(1, $first->fresh()->view_count);
        $this->withCookie('vc_recent', (string) $first->id)->get(route('products.show', $second->slug))
            ->assertOk()->assertSee('Đã xem gần đây')->assertSee($first->slug)
            ->assertCookie('vc_recent', $second->id.','.$first->id);

        Product::factory()->count(298)->for($first->productionLot)->create(['status' => Product::STATUS_PUBLISHED]);
        \Illuminate\Support\Facades\DB::enableQueryLog();
        $start = microtime(true);
        $this->get(route('products.index'))->assertOk()->assertSee('300 sản phẩm');
        $elapsed = microtime(true) - $start;
        $count = count(\Illuminate\Support\Facades\DB::getQueryLog());
        \Illuminate\Support\Facades\DB::disableQueryLog();
        fwrite(STDERR, sprintf("Catalog: %d SQL, %.3fs\n", $count, $elapsed));
        $this->assertLessThanOrEqual(5, $count);
    }

    private function makeProduct(array $productData = [], array $workshopData = [], string $userStatus = User::STATUS_ACTIVE): Product
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ARTISAN,
            'status' => $userStatus,
        ]);
        $workshop = Workshop::create(array_merge([
            'user_id' => $user->id,
            'name' => 'Xưởng thử nghiệm',
            'slug' => 'xuong-thu-nghiem-'.$user->id,
            'owner_name' => $user->name,
            'style' => 'traditional',
            'short_intro' => 'Xưởng dùng trong kiểm tra trang chi tiết.',
            'family_history' => 'Câu chuyện xưởng.',
            'address' => 'Bát Tràng, Hà Nội',
            'approved_at' => now(),
        ], $workshopData));
        $category = Category::create([
            'name' => 'Bát đĩa',
            'slug' => 'bat-dia-'.$user->id,
        ]);
        $lot = ProductionLot::create([
            'workshop_id' => $workshop->id,
            'code' => 'BT-2026-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
            'name' => 'Lô thử nghiệm',
            'story' => 'Câu chuyện lô gốm.',
            'quantity' => 10,
            'started_on' => today()->toDateString(),
            'status' => ProductionLot::STATUS_COMPLETED,
            'is_public' => false,
            'qr_token' => str_pad((string) $user->id, 10, '0', STR_PAD_LEFT),
            'hidden_by_admin' => false,
        ]);

        return Product::create(array_merge([
            'workshop_id' => $workshop->id,
            'category_id' => $category->id,
            'production_lot_id' => $lot->id,
            'name' => 'Bình gốm thử nghiệm',
            'slug' => 'binh-gom-thu-nghiem-'.$user->id,
            'description' => 'Sản phẩm dùng để kiểm tra trang chi tiết.',
            'price' => 250000,
            'unit' => 'chiếc',
            'dimensions' => 'Cao 20 cm',
            'glaze' => 'Men lam',
            'is_unique' => false,
            'stock' => 10,
            'status' => Product::STATUS_PUBLISHED,
            'hidden_by_admin' => false,
        ], $productData));
    }
}
