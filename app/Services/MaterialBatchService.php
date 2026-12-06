<?php

namespace App\Services;

use App\Models\MaterialBatch;
use App\Models\Workshop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaterialBatchService
{
    public function __construct(private readonly ImageProcessor $images) {}

    /** @param array<string, mixed> $data */
    public function create(Workshop $workshop, array $data): MaterialBatch
    {
        return DB::transaction(fn () => $workshop->materialBatches()->create([
            ...$data,
            'code' => $this->nextCode(),
            'qr_token' => $this->uniqueQrToken(),
        ]));
    }

    /** @param array<string, mixed> $data */
    public function update(MaterialBatch $material, array $data): MaterialBatch
    {
        $material->update($data);

        return $material->refresh();
    }

    public function delete(MaterialBatch $material): void
    {
        $material->load('images');
        DB::transaction(function () use ($material): void {
            $material->productionLots()->detach();
            $material->images->each(fn ($image) => $this->images->delete($image));
            $material->delete();
        });
    }

    private function nextCode(): string
    {
        $year = now()->year;
        $last = MaterialBatch::query()
            ->where('code', 'like', "NL-{$year}-%")
            ->lockForUpdate()
            ->max('code');
        $number = $last ? ((int) substr($last, -4) + 1) : 1;

        return sprintf('NL-%d-%04d', $year, $number);
    }

    private function uniqueQrToken(): string
    {
        do {
            $token = Str::lower(Str::random(10));
        } while (MaterialBatch::query()->where('qr_token', $token)->exists());

        return $token;
    }
}
