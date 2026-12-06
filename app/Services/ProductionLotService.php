<?php

namespace App\Services;

use App\Models\ProductionLot;
use App\Models\Workshop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductionLotService
{
    public function __construct(private readonly ImageProcessor $images) {}

    /** @param array<string, mixed> $data */
    public function create(Workshop $workshop, array $data): ProductionLot
    {
        return DB::transaction(function () use ($workshop, $data): ProductionLot {
            $materialIds = $data['material_batch_ids'] ?? [];
            unset($data['material_batch_ids']);

            $lot = $workshop->productionLots()->create([
                ...$data,
                'code' => $this->nextCode(),
                'qr_token' => $this->uniqueQrToken(),
                'is_public' => false,
                'hidden_by_admin' => false,
            ]);
            $lot->materialBatches()->sync($materialIds);

            return $lot;
        });
    }

    /** @param array<string, mixed> $data */
    public function update(ProductionLot $lot, array $data): ProductionLot
    {
        return DB::transaction(function () use ($lot, $data): ProductionLot {
            $materialIds = $data['material_batch_ids'] ?? [];
            unset($data['material_batch_ids']);
            $lot->update($data);
            $lot->materialBatches()->sync($materialIds);

            return $lot->refresh();
        });
    }

    public function publish(ProductionLot $lot): void
    {
        $lot->load(['milestones.images', 'materialBatches']);
        $missing = [];

        if ($lot->milestones->count() < 3) {
            $missing[] = 'ít nhất 3 mốc thời gian';
        }
        if ($lot->milestones->contains(fn ($milestone) => $milestone->images->isEmpty())) {
            $missing[] = 'mỗi mốc phải có ít nhất 1 ảnh';
        }
        if ($lot->materialBatches->isEmpty()) {
            $missing[] = 'ít nhất 1 lô nguyên liệu';
        }

        if ($missing !== []) {
            throw ValidationException::withMessages([
                'is_public' => 'Chưa thể công khai: '.implode('; ', $missing).'.',
            ]);
        }

        $lot->update(['is_public' => true]);
    }

    public function delete(ProductionLot $lot): void
    {
        if ($lot->products()->exists()) {
            throw ValidationException::withMessages([
                'lot' => 'Không thể xóa lô đang có sản phẩm liên kết.',
            ]);
        }

        $lot->load(['images', 'milestones.images']);
        DB::transaction(function () use ($lot): void {
            foreach ($lot->milestones as $milestone) {
                $milestone->images->each(fn ($image) => $this->images->delete($image));
            }
            $lot->images->each(fn ($image) => $this->images->delete($image));
            $lot->materialBatches()->detach();
            $lot->delete();
        });
    }

    private function nextCode(): string
    {
        $year = now()->year;
        $last = ProductionLot::query()
            ->where('code', 'like', "BT-{$year}-%")
            ->lockForUpdate()
            ->max('code');
        $number = $last ? ((int) substr($last, -4) + 1) : 1;

        return sprintf('BT-%d-%04d', $year, $number);
    }

    private function uniqueQrToken(): string
    {
        do {
            $token = Str::lower(Str::random(10));
        } while (ProductionLot::query()->where('qr_token', $token)->exists());

        return $token;
    }
}
