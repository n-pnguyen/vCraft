<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Danh mục sản phẩm (docs/03 mục 7.1)
class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    // N–N qua category_workshop
    public function workshops(): BelongsToMany
    {
        return $this->belongsToMany(Workshop::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
