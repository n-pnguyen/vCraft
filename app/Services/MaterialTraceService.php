<?php

namespace App\Services;

use App\Models\MaterialBatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MaterialTraceService
{
    public function findVisible(int $id): MaterialBatch
    {
        return MaterialBatch::query()->whereKey($id)->whereHas('workshop', fn ($q) => $q->active())
            ->with(['workshop', 'images'])
            ->firstOrFail();
    }

    public function lots(MaterialBatch $material): LengthAwarePaginator
    {
        return $material->productionLots()->where('is_public', true)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->active())->orderBy('code')->paginate(24);
    }
}
