<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Services\ImageProcessor;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LotSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_300_products_with_correct_lots_categories_and_samples_without_duplicates(): void
    {
        Storage::fake('public');
        $this->seed([UserSeeder::class, CategorySeeder::class, WorkshopSeeder::class, LotSeeder::class]);
        $source = UploadedFile::fake()->image('demo.jpg', 40, 40);
        $seeder = app(ProductSeeder::class);
        $seeder->sourcePath = $source->getPathname();
        $seeder->run(app(ImageProcessor::class));
        $seeder->run(app(ImageProcessor::class));

        $this->assertDatabaseCount('products', 300);
        $visible = Product::where('category_id', Category::where('slug', 'binh-lo')->value('id'))
            ->where('status', Product::STATUS_PUBLISHED)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->active());
        $this->assertGreaterThanOrEqual(100, $visible->count());
        $this->assertGreaterThanOrEqual(96, (clone $visible)->where('name', 'like', 'Bình gốm men lam mẫu %')->count());
        $this->assertSame(0, Product::whereDoesntHave('images')->count());
        $this->assertSame(300, Product::withCount('images')->get()->sum('images_count'));
        $product = Product::where('name', 'Bình men lam Liên Ngư')->with(['productionLot', 'category'])->firstOrFail();
        $this->assertSame('BT-2026-0001', $product->productionLot->code);
        $this->assertSame('binh-lo', $product->category->slug);
        $this->assertSame(1850000, $product->price);
        Storage::disk('public')->assertExists($product->images()->firstOrFail()->path_thumb);
        $this->withoutVite()->get(route('categories.show', 'binh-lo'))->assertOk()
            ->assertSee('Xem thêm sản phẩm')->assertSee('_thumb.jpg');
        $this->assertSame(0, Product::whereHas('productionLot', fn ($q) => $q->whereColumn('production_lots.workshop_id', '!=', 'products.workshop_id'))->count());
        $this->assertSame(0, Product::whereDoesntHave('workshop.categories', fn ($q) => $q->whereColumn('categories.id', 'products.category_id'))->count());
    }
}
