<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Chào giá (docs/03 mục 7.3)
class Bid extends Model
{
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_WITHDRAWN = 'withdrawn';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'quote_request_id',
        'workshop_id',
        'unit_price',
        'quantity_offered',
        'total_price',
        'delivery_date',
        'note',
        'status',
        'allocated_quantity',
        'production_lot_id',
        'confirmed_at',
    ];

    // Nhãn tiếng Việt cho giao diện (GT 6.2.4 match)
    public static function label(string $status): string
    {
        return match ($status) {
            self::STATUS_SUBMITTED => 'Đã gửi',
            self::STATUS_WITHDRAWN => 'Đã rút',
            self::STATUS_ACCEPTED => 'Được chọn',
            self::STATUS_REJECTED => 'Không được chọn',
            default => $status,
        };
    }

    protected function casts(): array
    {
        return [
            'unit_price' => 'integer',
            'quantity_offered' => 'integer',
            'total_price' => 'integer',
            'delivery_date' => 'date',
            'allocated_quantity' => 'integer',
            'confirmed_at' => 'datetime',
        ];
    }

    public function quoteRequest(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function productionLot(): BelongsTo
    {
        return $this->belongsTo(ProductionLot::class);
    }
}
