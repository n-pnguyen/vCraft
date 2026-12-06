<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\DestroyMilestoneRequest;
use App\Http\Requests\Artisan\StoreMilestoneRequest;
use App\Http\Requests\Artisan\UpdateMilestoneRequest;
use App\Models\LotMilestone;
use App\Models\ProductionLot;
use App\Services\MilestoneService;
use Illuminate\Http\JsonResponse;

class MilestoneController extends Controller
{
    public function store(
        StoreMilestoneRequest $request,
        ProductionLot $lot,
        MilestoneService $service,
    ): JsonResponse {
        $milestone = $service->create($lot, $request->validated());

        return response()->json(['data' => $this->data($milestone)], 201);
    }

    public function update(
        UpdateMilestoneRequest $request,
        LotMilestone $milestone,
        MilestoneService $service,
    ): JsonResponse {
        $milestone = $service->update($milestone, $request->validated());

        return response()->json(['data' => $this->data($milestone)]);
    }

    public function destroy(
        DestroyMilestoneRequest $request,
        LotMilestone $milestone,
        MilestoneService $service,
    ): JsonResponse {
        $service->delete($milestone);

        return response()->json(null, 204);
    }

    /** @return array<string, mixed> */
    private function data(LotMilestone $milestone): array
    {
        return [
            'id' => $milestone->id,
            'stage' => $milestone->stage,
            'title' => $milestone->title,
            'happened_on' => $milestone->happened_on->toDateString(),
            'description' => $milestone->description,
            'sort_order' => $milestone->sort_order,
        ];
    }
}
