<?php

namespace App\Services;

use App\Models\News;
use Illuminate\Database\Eloquent\Builder;

class PublicNewsService
{
    public const LABELS = [
        'gia_nguyen_lieu' => 'Giá nguyên liệu',
        'lich_cat_dien' => 'Lịch cắt điện',
        'chinh_sach' => 'Chính sách hỗ trợ',
        'xuc_tien' => 'Xúc tiến – quảng bá',
    ];

    public function published(): Builder
    {
        return News::where('published_at', '<=', now())
            ->with(['images' => fn ($q) => $q->limit(1)])
            ->orderByDesc('is_featured')->latest('published_at')->latest('id');
    }
}
