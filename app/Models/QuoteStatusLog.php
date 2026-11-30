<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Dòng thời gian trạng thái yêu cầu báo giá (docs/03 mục 7.3)
class QuoteStatusLog extends Model
{
    public const UPDATED_AT = null;   // bảng chỉ có created_at

    protected $fillable = [
        'quote_request_id',
        'from_status',
        'to_status',
        'actor_id',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function quoteRequest(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    // null = hệ thống
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
