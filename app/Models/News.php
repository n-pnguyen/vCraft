<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Tin tức (docs/03 mục 7.4, C02, C03)
class News extends Model
{
    public const CATEGORY_GIA_NGUYEN_LIEU = 'gia_nguyen_lieu';
    public const CATEGORY_LICH_CAT_DIEN = 'lich_cat_dien';
    public const CATEGORY_CHINH_SACH = 'chinh_sach';
    public const CATEGORY_XUC_TIEN = 'xuc_tien';

    // 4 chuyên mục (C02); chỉ xuc_tien được đánh dấu nổi bật (C03, D26)
    public const CATEGORY_LABELS = [
        self::CATEGORY_GIA_NGUYEN_LIEU => 'Giá nguyên liệu',
        self::CATEGORY_LICH_CAT_DIEN => 'Lịch cắt điện',
        self::CATEGORY_CHINH_SACH => 'Chính sách hỗ trợ',
        self::CATEGORY_XUC_TIEN => 'Xúc tiến – quảng bá',
    ];

    protected $table = 'news';

    protected $fillable = [
        'author_id',
        'category',
        'title',
        'slug',
        'summary',
        'body',
        'is_featured',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',   // null = bản nháp
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }
}
