<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LotTraceService
{
    public function findPublic(int $id): ProductionLot
    {
        // GT 10.2.6: chỉ công khai lô được phép hiển thị.
        return ProductionLot::query()->whereKey($id)->where('is_public', true)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->whereNotNull('approved_at')->whereHas('user', fn ($u) => $u->where('status', User::STATUS_ACTIVE)))
            ->with(['workshop', 'images', 'milestones.images', 'materialBatches.images'])->firstOrFail();
    }

    public function products(ProductionLot $lot): LengthAwarePaginator
    {
        return $lot->products()->where('status', Product::STATUS_PUBLISHED)->where('hidden_by_admin', false)
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->limit(1)])->orderBy('id')->paginate(24);
    }
}
