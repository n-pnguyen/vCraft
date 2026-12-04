<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Workshop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    /** @param array<string, mixed> $data */
    public function create(Workshop $workshop, array $data): Product
    {
        $data['workshop_id'] = $workshop->id;
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['hidden_by_admin'] = false;
        $data['view_count'] = 0;

        return Product::query()->create($data);
    }

    /** @param array<string, mixed> $data */
    public function update(Product $product, array $data): Product
    {
        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        $product->update($data);

        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        $paths = $product->images->flatMap(fn ($image) => [
            $image->path_thumb,
            $image->path_medium,
            $image->path_large,
        ])->all();

        DB::transaction(function () use ($product): void {
            $product->images()->delete();
            $product->delete();
        });

        Storage::disk('public')->delete($paths);
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name) ?: 'san-pham';
        $slug = $base;
        $suffix = 2;

        while (Product::query()
            ->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
