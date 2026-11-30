<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

// Ảnh đa hình (docs/03 mục 7.2, T08); chỉ tạo qua ImageService
class Image extends Model
{
    protected $fillable = [
        'imageable_type',
        'imageable_id',
        'path_thumb',
        'path_medium',
        'path_large',
        'width',
        'height',
        'size_kb',
        'alt',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'size_kb' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    // Workshop, Product, ProductionLot, LotMilestone, MaterialBatch, Post, News
    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }
}
