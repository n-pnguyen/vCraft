<?php

namespace App\Services;

use App\Models\Workshop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class WorkshopDirectoryService
{
    public function featured(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->visible()->where('is_featured', true)
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->limit(1)])
            ->orderBy('name')->orderBy('id')->limit(2)->get();
    }

    // GT 10.2.6: chỉ hiển thị hộ đã duyệt và tài khoản đang hoạt động.
    private function visible(): Builder
    {
        return Workshop::query()->active();
    }

    public function paginate(): LengthAwarePaginator
    {
        return $this->visible()
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->limit(1)])
            ->orderBy('name')->orderBy('id')
            ->paginate(24);
    }

    public function findVisible(int $id): Workshop
    {
        return $this->visible()->with(['images', 'certificates'])->findOrFail($id);
    }

    public function showroom(int $id): array
    {
        // GT 10.2.6: chỉ lấy nội dung thuộc hộ đã duyệt và đang hoạt động.
        $workshop = $this->findVisible($id);
        $products = $workshop->products()->where('status', \App\Models\Product::STATUS_PUBLISHED)
            ->where('hidden_by_admin', false)->with(['workshop', 'images' => fn ($q) => $q->limit(1)])
            ->latest('id')->paginate(24, ['*'], 'products')->withQueryString()->fragment('san-pham');
        $posts = $workshop->posts()->where('published_at', '<=', now())
            ->with(['images' => fn ($q) => $q->limit(1)])->latest('published_at')->latest('id')
            ->paginate(24, ['*'], 'posts')->withQueryString()->fragment('bai-viet');
        $lots = $workshop->productionLots()->where('is_public', true)->where('hidden_by_admin', false)
            ->latest('id')->paginate(24, ['*'], 'lots')->withQueryString()->fragment('lo');

        return compact('workshop', 'products', 'posts', 'lots');
    }
}
