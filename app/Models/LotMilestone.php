<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Mốc thời gian của lô (docs/03 mục 7.2, T01)
class LotMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_lot_id',
        'stage',
        'title',
        'happened_on',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'happened_on' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function productionLot(): BelongsTo
    {
        return $this->belongsTo(ProductionLot::class);
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }
}
