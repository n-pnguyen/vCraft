<?php

namespace App\Services;

use App\Models\Workshop;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

class WorkshopMapService
{
    public function workshops(bool $openOnly = false): Collection
    {
        return Workshop::query()
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->limit(1)])
            ->active()
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->when($openOnly, fn ($query) => $query->where('is_open_for_visit', true))
            ->orderBy('name')
            ->get()
            ->map(fn (Workshop $workshop) => [
                'slug' => $workshop->slug,
                'name' => $workshop->name,
                'lat' => (float) $workshop->latitude,
                'lng' => (float) $workshop->longitude,
                'is_open' => $workshop->is_open_for_visit,
                'opening_hours' => $workshop->opening_hours,
                'style' => $workshop->style,
                'thumb' => $workshop->images->first()?->path_thumb ? Storage::disk('public')->url($workshop->images->first()->path_thumb) : null,
                'short_intro' => $workshop->short_intro,
                'url' => Route::has('workshops.show') ? route('workshops.show', ['workshop' => $workshop->slug]) : null,
            ]);
    }
}
