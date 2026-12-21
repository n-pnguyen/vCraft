<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\Workshop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductCatalogService
{
    public function featured(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::query()->where('status', Product::STATUS_PUBLISHED)
            ->where('hidden_by_admin', false)->whereHas('workshop', fn ($query) => $query->active())
            ->with(['workshop', 'images' => fn ($query) => $query->orderBy('sort_order')->limit(1)])
            ->latest('id')->limit(8)->get();
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        // GT 10.2.6: chỉ hiển thị sản phẩm của hộ đủ điều kiện công khai.
        $query = Product::query()->where('status', Product::STATUS_PUBLISHED)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->active())
            ->withAggregate('workshop', 'name')
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)]);
        if (! empty($filters['danh-muc'])) $query->whereHas('category', fn ($q) => $q->where('slug', $filters['danh-muc']));
        if (! empty($filters['ho'])) $query->whereHas('workshop', fn ($q) => $q->where('slug', $filters['ho']));
        if (isset($filters['gia-tu'])) $query->where('price', '>=', $filters['gia-tu']);
        if (isset($filters['gia-den'])) $query->where('price', '<=', $filters['gia-den']);
        if (! empty($filters['doc-ban'])) $query->where('is_unique', true);
        match ($filters['sap-xep'] ?? 'moi-nhat') {
            'gia-tang' => $query->orderBy('price'),
            'gia-giam' => $query->orderByDesc('price'),
            default => $query->orderByDesc('created_at'),
        };
        return $query->orderByDesc('id')->paginate(24)->appends($filters);
    }

    public function findVisible(Product $product): Product
    {
        return Product::query()
            ->whereKey($product->id)
            ->where('status', Product::STATUS_PUBLISHED)
            ->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($query) => $query->active())
            ->with([
                'category',
                'images',
                'workshop.images' => fn ($query) => $query->orderBy('sort_order')->limit(1),
                'productionLot',
            ])
            ->firstOrFail();
    }

    public function relatedByLot(Product $product): LengthAwarePaginator
    {
        return Product::query()
            ->where('production_lot_id', $product->production_lot_id)
            ->whereKeyNot($product->id)
            ->where('status', Product::STATUS_PUBLISHED)
            ->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($query) => $query->active())
            ->with([
                'workshop',
                'category',
                'images' => fn ($query) => $query->orderBy('sort_order')->limit(1),
            ])
            ->orderBy('name')
            ->paginate(24);
    }

    public function recentlyViewed(Product $product): \Illuminate\Support\Collection
    {
        // GT 8.1.1: chỉ lưu sáu ID, mới nhất trước.
        $ids = array_values(array_unique(array_filter(array_map('intval',
            explode(',', (string) request()->cookie('vc_recent', ''))))));
        $previous = array_slice(array_values(array_diff($ids, [$product->id])), 0, 6);
        cookie()->queue('vc_recent', implode(',', array_slice([$product->id, ...$previous], 0, 6)), 43200);

        return Product::whereKey($previous)->where('status', Product::STATUS_PUBLISHED)
            ->where('hidden_by_admin', false)->whereHas('workshop', fn ($q) => $q->active())
            ->with(['workshop', 'images' => fn ($q) => $q->limit(1)])->get()
            ->sortBy(fn ($item) => array_search($item->id, $previous, true));
    }

    public function categories() { return Category::orderBy('sort_order')->orderBy('name')->get(); }
    public function workshops() { return Workshop::active()->orderBy('name')->get(); }
}
