<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Yêu cầu báo giá (docs/03 mục 7.3); status chỉ đổi qua App\Services\QuoteStateMachine
class QuoteRequest extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENT = 'sent';
    public const STATUS_BIDDING = 'bidding';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_IN_PRODUCTION = 'in_production';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    public const TYPE_OPEN = 'open';
    public const TYPE_DIRECT = 'direct';

    // Không có 'status': tránh gán trạng thái hàng loạt ngoài QuoteStateMachine
    protected $fillable = [
        'code',
        'buyer_id',
        'type',
        'target_workshop_id',
        'category_id',
        'title',
        'description',
        'quantity',
        'unit',
        'budget_per_unit',
        'needed_by',
        'bidding_deadline',
        'delivery_address',
        'contact_phone',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'budget_per_unit' => 'integer',
            'needed_by' => 'date',
            'bidding_deadline' => 'datetime',
            'delivery_address' => 'encrypted',  // GT 8.2.4
            'contact_phone' => 'encrypted',     // GT 8.2.4
            'sent_at' => 'datetime',
            'accepted_at' => 'datetime',
            'production_started_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function targetWorkshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class, 'target_workshop_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(QuoteStatusLog::class);
    }

    // N–N qua quote_invitations (C05)
    public function invitedWorkshops(): BelongsToMany
    {
        return $this->belongsToMany(Workshop::class, 'quote_invitations')
            ->withPivot('seen_at', 'invited_by')
            ->withTimestamps();
    }
}
