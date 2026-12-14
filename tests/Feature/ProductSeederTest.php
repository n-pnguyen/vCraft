<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LotSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_300_products_with_correct_lots_categories_and_samples_without_duplicates(): void
    {
        Storage::fake('public');
        $this->seed([UserSeeder::class, CategorySeeder::class, WorkshopSeeder::class, LotSeeder::class]);
        $this->seed(ProductSeeder::class);
        $this->seed(ProductSeeder::class);

        $this->assertDatabaseCount('products', 300);
        $product = Product::where('name', 'Bình men lam Liên Ngư')->with(['productionLot', 'category'])->firstOrFail();
        $this->assertSame('BT-2026-0001', $product->productionLot->code);
        $this->assertSame('binh-lo', $product->category->slug);
        $this->assertSame(1850000, $product->price);
        $this->assertSame(0, Product::whereHas('productionLot', fn ($q) => $q->whereColumn('production_lots.workshop_id', '!=', 'products.workshop_id'))->count());
        $this->assertSame(0, Product::whereDoesntHave('workshop.categories', fn ($q) => $q->whereColumn('categories.id', 'products.category_id'))->count());
    }
}
