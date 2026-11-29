<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Hồ sơ xưởng / hộ sản xuất (docs/03 mục 7.1)
class Workshop extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'owner_name',
        'style',
        'short_intro',
        'family_history',
        'founded_year',
        'generations',
        'address',
        'latitude',
        'longitude',
        'is_open_for_visit',
        'opening_hours',
        'experience_info',
        'video_url',
        'membership_proof_path',
        'approved_by',
        'approved_at',
        'reject_reason',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'founded_year' => 'integer',
            'generations' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_open_for_visit' => 'boolean',
            'approved_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function productionLots(): HasMany
    {
        return $this->hasMany(ProductionLot::class);
    }

    public function materialBatches(): HasMany
    {
        return $this->hasMany(MaterialBatch::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    // N–N qua category_workshop
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }
}
