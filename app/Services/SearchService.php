<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Builder;

class SearchService
{
    public function query(string $term, string $type): Builder
    {
        $query = $type === 'ho' ? Workshop::active() : Product::where('status', Product::STATUS_PUBLISHED)
            ->where('hidden_by_admin', false)->whereHas('workshop', fn ($q) => $q->active())->with('workshop');

        return $query->where('name', 'like', '%'.addcslashes($term, '\\%_').'%')
            ->with(['images' => fn ($q) => $q->limit(1)])->orderBy('name')->orderBy('id');
    }

    public function suggestions(string $term, ?string $type): array
    {
        if ($term === '') return [];
        $rows = [];
        foreach ($type ? [$type] : ['san-pham', 'ho'] as $kind) {
            foreach ($this->query($term, $kind)->limit(8)->get() as $index => $item) {
                $path = $item->images->first()?->path_thumb;
                $rows[2 * $index + (int) ($kind === 'ho')] = [
                    'type' => $kind === 'ho' ? 'workshop' : 'product',
                    'name' => $item->name,
                    'url' => route($kind === 'ho' ? 'workshops.show' : 'products.show', $item->slug, false),
                    'thumb' => $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null,
                ];
            }
        }
        ksort($rows);
        return array_slice($rows, 0, 8);
    }
}
