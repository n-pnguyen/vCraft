<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductionLot;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ModerationService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function change(string $type, int $id, bool $hidden): void
    {
        DB::transaction(function () use ($type, $id, $hidden) {
            $class = match ($type) {
                'san-pham' => Product::class,
                'lo' => ProductionLot::class,
                default => abort(404),
            };
            /** @var Model $item */
            $item = $class::query()->lockForUpdate()->findOrFail($id);
            if ((bool) $item->hidden_by_admin === $hidden) {
                return;
            }
            $item->hidden_by_admin = $hidden;
            $item->save();
            $this->logger->log($hidden ? 'content_hidden' : 'content_unhidden', $item);
        });
    }
}
