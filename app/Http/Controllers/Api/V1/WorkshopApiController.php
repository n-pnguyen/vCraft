<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\Http\JsonResponse;

class WorkshopApiController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $workshop = Workshop::query()->with(['images', 'categories'])->active()->where('slug', $slug)->firstOrFail();

        return response()->json(['data' => [
            'slug' => $workshop->slug, 'name' => $workshop->name, 'owner_name' => $workshop->owner_name,
            'style' => $workshop->style, 'short_intro' => $workshop->short_intro, 'address' => $workshop->address,
            'latitude' => (float) $workshop->latitude, 'longitude' => (float) $workshop->longitude,
            'opening_hours' => $workshop->opening_hours, 'categories' => $workshop->categories->pluck('name'),
            'images' => $workshop->images->map(fn ($image) => ['thumb' => $image->path_thumb, 'medium' => $image->path_medium, 'alt' => $image->alt])->values(),
        ]]);
    }
}
