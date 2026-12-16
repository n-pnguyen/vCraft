<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProductionLot;
use Illuminate\Http\JsonResponse;

class LotApiController extends Controller
{
    public function show(string $qrToken): JsonResponse
    {
        $lot = ProductionLot::query()->with(['workshop', 'milestones.images', 'materialBatches.images'])
            ->where('qr_token', $qrToken)->where('is_public', true)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->active())->firstOrFail();

        return response()->json(['data' => [
            'code' => $lot->code, 'name' => $lot->name, 'story' => $lot->story, 'status' => $lot->status,
            'workshop' => ['name' => $lot->workshop->name, 'slug' => $lot->workshop->slug],
            'milestones' => $lot->milestones->map(fn ($milestone) => ['stage' => $milestone->stage, 'title' => $milestone->title, 'happened_on' => $milestone->happened_on?->toDateString(), 'description' => $milestone->description, 'images' => $milestone->images->pluck('path_medium')->values()])->values(),
            'materials' => $lot->materialBatches->map(fn ($material) => ['code' => $material->code, 'type' => $material->material_type, 'source_location' => $material->source_location])->values(),
        ]]);
    }
}
