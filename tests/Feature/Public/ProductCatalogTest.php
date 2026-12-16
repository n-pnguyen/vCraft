<?php

namespace Tests\Feature\Public;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(CategorySeeder::class); }

    public function test_only_published_products_from_approved_active_workshops_are_visible(): void
    {
        $active = $this->workshop('active', true);
        $pending = $this->workshop('active', false);
        $locked = $this->workshop('locked', true);
        foreach ([[$active, 'Cong khai', 'published', false], [$active, 'An trang thai', 'hidden', false], [$active, 'An quan tri', 'published', true], [$pending, 'Chua duyet', 'published', false], [$locked, 'Da khoa', 'published', false]] as [$workshop, $name, $status, $hidden]) {
            Product::factory()->create(['workshop_id' => $workshop->id, 'name' => $name, 'status' => $status, 'hidden_by_admin' => $hidden]);
        }
        $this->get(route('products.index'))->assertOk()->assertSee('Cong khai')->assertDontSee('An trang thai')->assertDontSee('An quan tri')->assertDontSee('Chua duyet')->assertDontSee('Da khoa');
        $this->getJson(route('ajax.suggest', ['q' => 'a', 'loai' => 'san-pham']))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Cong khai');
        $this->get(route('search', ['q' => 'khai']))->assertOk()->assertSee('Cong khai');
        $this->get(route('search', ['q' => $active->name, 'loai' => 'ho']))->assertOk()->assertSee($active->slug);
        $this->get(route('ajax.products.index'))->assertOk()->assertSee('Cong khai')->assertDontSee('Da khoa');
    }

    public function test_filters_and_load_more_keep_selection(): void
    {
        $workshop = $this->workshop('active', true);
        $category = Category::firstOrFail();
        Product::factory()->count(25)->create(['workshop_id' => $workshop->id, 'category_id' => $category->id, 'status' => 'published', 'hidden_by_admin' => false, 'price' => 100000, 'is_unique' => true]);
        Product::factory()->create(['workshop_id' => $workshop->id, 'status' => 'published', 'hidden_by_admin' => false, 'price' => 300000, 'name' => 'Ngoai gia']);
        $filters = ['danh-muc' => $category->slug, 'ho' => $workshop->slug, 'gia-tu' => 50000, 'gia-den' => 150000, 'doc-ban' => 1, 'sap-xep' => 'gia-tang'];
        $this->get(route('products.index', $filters))->assertOk()->assertSee('25 sản phẩm')->assertSee('Xem thêm sản phẩm')->assertDontSee('Ngoai gia');
        $this->get(route('ajax.products.index', $filters + ['page' => 2]))->assertOk()->assertDontSee('Xem thêm sản phẩm')->assertDontSee('Ngoai gia');
        $this->get(route('categories.show', $category->slug))->assertOk()->assertSee('Khám phá sản phẩm');
        $this->from(route('products.index'))->get(route('products.index', ['gia-tu' => 100, 'gia-den' => 50]))->assertRedirect(route('products.index'))->assertSessionHasErrors('gia-den');
    }

    public function test_catalog_and_ajax_use_only_thumbnail_image(): void
    {
        $workshop = $this->workshop('active', true);
        $product = Product::factory()->create(['workshop_id' => $workshop->id, 'status' => 'published', 'hidden_by_admin' => false]);
        $product->images()->create([
            'path_thumb' => 'test/ceramic_thumb.jpg', 'path_medium' => 'test/ceramic_medium.jpg',
            'path_large' => 'test/ceramic_large.jpg', 'width' => 800, 'height' => 600,
            'size_kb' => 10, 'alt' => 'Ảnh gốm', 'sort_order' => 0,
        ]);
        foreach (['products.index', 'ajax.products.index'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('/storage/test/ceramic_thumb.jpg')
                ->assertDontSee('/storage/test/ceramic_medium.jpg')->assertDontSee('/storage/test/ceramic_large.jpg');
        }
    }

    private function workshop(string $status, bool $approved): Workshop
    {
        $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => $status]);
        return Workshop::create(['user_id' => $user->id, 'name' => 'Xưởng '.$user->id, 'slug' => 'xuong-'.$user->id, 'owner_name' => 'Chủ hộ', 'style' => 'traditional', 'short_intro' => 'Giới thiệu', 'family_history' => 'Câu chuyện', 'address' => 'Bát Tràng', 'approved_at' => $approved ? now() : null]);
    }
}
