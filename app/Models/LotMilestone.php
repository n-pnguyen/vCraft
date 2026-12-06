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

    public const STAGE_LABELS = [
        'chon_dat' => 'Chọn đất',
        'nhao_dat' => 'Nhào đất',
        'tao_hinh' => 'Tạo hình',
        'phoi_say' => 'Phơi, sấy',
        've_hoa_van' => 'Vẽ hoa văn',
        'trang_men' => 'Tráng men',
        'nung' => 'Nung',
        'hoan_thien' => 'Hoàn thiện',
        'khac' => 'Khác',
    ];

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
