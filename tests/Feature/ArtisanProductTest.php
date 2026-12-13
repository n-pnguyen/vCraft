<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtisanProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_can_create_product_with_own_lot_and_category(): void
    {
        [$user, $workshop, $category, $lot] = $this->artisanContext('mot');

        $response = $this->actingAs($user)->post(route('artisan.products.store'), $this->validData($category, $lot));

        $product = Product::query()->firstOrFail();
        $response->assertRedirect(route('artisan.products.edit', $product));
        $this->assertSame($workshop->id, $product->workshop_id);
        $this->assertSame($lot->id, $product->production_lot_id);
        $this->assertSame('binh-men-lam', $product->slug);
        $this->assertSame(250000, $product->price);
    }

    public function test_artisan_cannot_clear_admin_hidden_flag(): void
    {
        [$user, $workshop, $category, $lot] = $this->artisanContext('mot');
        $product = $this->product($workshop, $category, $lot);
        $product->update(['hidden_by_admin' => true]);
        $this->actingAs($user)->put(route('artisan.products.update', $product),
            $this->validData($category, $lot) + ['hidden_by_admin' => false])
            ->assertRedirect(route('artisan.products.edit', $product));
        $this->assertTrue($product->fresh()->hidden_by_admin);
    }

    public function test_product_requires_a_production_lot(): void
    {
        [$user, , $category, $lot] = $this->artisanContext('mot');
        $data = $this->validData($category, $lot);
        unset($data['production_lot_id']);

        $this->actingAs($user)->post(route('artisan.products.store'), $data)
            ->assertSessionHasErrors('production_lot_id');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_artisan_cannot_assign_another_workshops_lot(): void
    {
        [$user, , $category] = $this->artisanContext('mot');
        [, , , $otherLot] = $this->artisanContext('hai');

        $this->actingAs($user)->post(route('artisan.products.store'), $this->validData($category, $otherLot))
            ->assertSessionHasErrors('production_lot_id');
    }

    public function test_artisan_cannot_edit_update_or_delete_another_workshops_product(): void
    {
        [$firstUser, , $firstCategory, $firstLot] = $this->artisanContext('mot');
        [, $secondWorkshop, $secondCategory, $secondLot] = $this->artisanContext('hai');
        $product = $this->product($secondWorkshop, $secondCategory, $secondLot);

        $this->actingAs($firstUser)->get(route('artisan.products.edit', $product))->assertForbidden();
        $this->actingAs($firstUser)->put(
            route('artisan.products.update', $product),
            $this->validData($firstCategory, $firstLot),
        )->assertForbidden();
        $this->actingAs($firstUser)->delete(route('artisan.products.destroy', $product))->assertForbidden();
    }

    public function test_deleting_own_product_removes_image_records_and_files(): void
    {
        Storage::fake('public');
        [$user, $workshop, $category, $lot] = $this->artisanContext('mot');
        $product = $this->product($workshop, $category, $lot);
        $image = $product->images()->create([
            'path_thumb' => 'uploads/products/1/thumb.jpg',
            'path_medium' => 'uploads/products/1/medium.jpg',
            'path_large' => 'uploads/products/1/large.jpg',
            'width' => 1200, 'height' => 800, 'size_kb' => 100,
            'alt' => 'Bình men lam', 'sort_order' => 0,
        ]);
        Storage::disk('public')->put($image->path_thumb, 'thumb');
        Storage::disk('public')->put($image->path_medium, 'medium');
        Storage::disk('public')->put($image->path_large, 'large');

        $this->actingAs($user)->delete(route('artisan.products.destroy', $product))
            ->assertRedirect(route('artisan.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->path_thumb);
        Storage::disk('public')->assertMissing($image->path_medium);
        Storage::disk('public')->assertMissing($image->path_large);
    }

    /** @return array{User, Workshop, Category, ProductionLot} */
    private function artisanContext(string $suffix): array
    {
        $user = User::factory()->create([
            'email' => "artisan-{$suffix}@vcraft.test",
            'role' => 'artisan',
            'status' => 'active',
        ]);
        $workshop = Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng {$suffix}",
            'slug' => "xuong-{$suffix}",
            'owner_name' => "Nghệ nhân {$suffix}",
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu xưởng.',
            'family_history' => 'Lịch sử gia đình.',
            'address' => 'Bát Tràng, Hà Nội',
        ]);
        $category = Category::query()->create([
            'name' => "Bình lọ {$suffix}",
            'slug' => "binh-lo-{$suffix}",
        ]);
        $workshop->categories()->attach($category);
        $lot = $workshop->productionLots()->create([
            'code' => "BT-2026-{$suffix}",
            'name' => "Lô {$suffix}",
            'story' => 'Câu chuyện lô sản xuất.',
            'quantity' => 10,
            'started_on' => '2026-12-01',
            'status' => ProductionLot::STATUS_IN_PROGRESS,
            'qr_token' => str_pad($suffix, 10, 'x'),
        ]);

        return [$user, $workshop, $category, $lot];
    }

    /** @return array<string, mixed> */
    private function validData(Category $category, ProductionLot $lot): array
    {
        return [
            'category_id' => $category->id,
            'production_lot_id' => $lot->id,
            'name' => 'Bình men lam',
            'description' => 'Bình gốm vẽ tay, nung ở nhiệt độ cao.',
            'price' => 250000,
            'unit' => 'chiếc',
            'dimensions' => 'Cao 25 cm',
            'glaze' => 'Men lam',
            'is_unique' => '1',
            'stock' => 1,
            'status' => Product::STATUS_PUBLISHED,
        ];
    }

    private function product(Workshop $workshop, Category $category, ProductionLot $lot): Product
    {
        return Product::query()->create([
            'workshop_id' => $workshop->id,
            'category_id' => $category->id,
            'production_lot_id' => $lot->id,
            'name' => 'Sản phẩm kiểm thử',
            'slug' => 'san-pham-'.$workshop->id,
            'description' => 'Mô tả sản phẩm kiểm thử.',
            'price' => 100000,
            'unit' => 'chiếc',
            'stock' => 1,
            'status' => Product::STATUS_PUBLISHED,
        ]);
    }
}
