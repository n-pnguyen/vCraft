<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

// Nhật ký hoạt động (docs/03 mục 7.4, C06, GT 8.2.3); ghi qua App\Services\ActivityLogger
class ActivityLog extends Model
{
    public const UPDATED_AT = null;   // bảng chỉ có created_at

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'ip',
        'user_agent',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
