<?php

namespace App\Services;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class WorkshopDirectoryService
{
    // GT 10.2.6: chỉ hiển thị hộ đã duyệt và tài khoản đang hoạt động.
    private function visible(): Builder
    {
        return Workshop::query()
            ->whereNotNull('approved_at')
            ->whereHas('user', fn (Builder $query) => $query->where('status', User::STATUS_ACTIVE));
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
        return $this->visible()->with([
            'images' => fn ($query) => $query->orderBy('sort_order')->limit(1),
            'posts' => fn ($query) => $query
                ->whereNotNull('published_at')
                ->with(['images' => fn ($imageQuery) => $imageQuery->orderBy('sort_order')->limit(1)])
                ->latest('published_at'),
        ])
            ->findOrFail($id);
    }
}
