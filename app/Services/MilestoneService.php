<?php

namespace App\Services;

use App\Models\LotMilestone;
use App\Models\ProductionLot;
use Illuminate\Support\Facades\DB;

class MilestoneService
{
    public function __construct(private readonly ImageProcessor $images) {}

    /** @param array<string, mixed> $data */
    public function create(ProductionLot $lot, array $data): LotMilestone
    {
        $data['sort_order'] = ((int) $lot->milestones()->max('sort_order')) + 1;

        return $lot->milestones()->create($data);
    }

    /** @param array<string, mixed> $data */
    public function update(LotMilestone $milestone, array $data): LotMilestone
    {
        $milestone->update($data);

        return $milestone->refresh();
    }

    public function delete(LotMilestone $milestone): void
    {
        $milestone->load('images');
        DB::transaction(function () use ($milestone): void {
            $milestone->images->each(fn ($image) => $this->images->delete($image));
            $milestone->delete();
        });
    }
}
