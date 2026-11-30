<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Lô nguyên liệu (docs/03 mục 7.2, A06)
class MaterialBatch extends Model
{
    protected $fillable = [
        'workshop_id',
        'code',
        'material_type',
        'source_location',
        'supplier',
        'received_on',
        'quantity_note',
        'description',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'received_on' => 'date',
        ];
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    // N–N qua lot_material
    public function productionLots(): BelongsToMany
    {
        return $this->belongsToMany(ProductionLot::class, 'lot_material');
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }
}
