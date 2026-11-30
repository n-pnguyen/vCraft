<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Sản phẩm (docs/03 mục 7.2)
class Product extends Model
{
    use HasFactory;

    public const STATUS_PUBLISHED = 'published';
    public const STATUS_HIDDEN = 'hidden';

    protected $fillable = [
        'workshop_id',
        'category_id',
        'production_lot_id',
        'name',
        'slug',
        'description',
        'price',
        'unit',
        'dimensions',
        'glaze',
        'is_unique',
        'stock',
        'status',
        'hidden_by_admin',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',       // DECIMAL(12,0), VNĐ
            'is_unique' => 'boolean',
            'stock' => 'integer',
            'hidden_by_admin' => 'boolean',
            'view_count' => 'integer',
        ];
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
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
