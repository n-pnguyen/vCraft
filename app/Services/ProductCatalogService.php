<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductCatalogService
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        // GT 10.2.6: chỉ hiển thị sản phẩm của hộ đủ điều kiện công khai.
        $query = Product::query()->where('status', Product::STATUS_PUBLISHED)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->whereNotNull('approved_at')->whereHas('user', fn ($u) => $u->where('status', User::STATUS_ACTIVE)))
            ->with(['workshop', 'category', 'images' => fn ($q) => $q->orderBy('sort_order')->limit(1)]);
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

    public function categories() { return Category::orderBy('sort_order')->orderBy('name')->get(); }
    public function workshops() { return Workshop::whereNotNull('approved_at')->whereHas('user', fn ($q) => $q->where('status', User::STATUS_ACTIVE))->orderBy('name')->get(); }
}
