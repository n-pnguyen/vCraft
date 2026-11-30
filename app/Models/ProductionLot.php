<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Lô sản phẩm (docs/03 mục 7.2)
class ProductionLot extends Model
{
    use HasFactory;

    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'workshop_id',
        'code',
        'name',
        'story',
        'quantity',
        'started_on',
        'finished_on',
        'status',
        'is_public',
        'qr_token',
        'hidden_by_admin',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'started_on' => 'date',
            'finished_on' => 'date',
            'is_public' => 'boolean',
            'hidden_by_admin' => 'boolean',
        ];
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(LotMilestone::class)->orderBy('happened_on');
    }

    // Sản phẩm cùng lô dùng chung QR (T02)
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // N–N qua lot_material
    public function materialBatches(): BelongsToMany
    {
        return $this->belongsToMany(MaterialBatch::class, 'lot_material');
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }
}
