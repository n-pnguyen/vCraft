<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

// Nhật ký hoạt động (docs/03 mục 7.4, C06, GT 8.2.3); ghi qua App\Services\ActivityLogger
class ActivityLog extends Model
{
    public const UPDATED_AT = null;   // bảng chỉ có created_at

    // Danh sách action đúng docs/03 (activity_logs.action) + nhãn tiếng Việt cho trang nhật ký (S3-3)
    public const ACTIONS = [
        'login_success' => 'Đăng nhập thành công',
        'login_failed' => 'Đăng nhập sai',
        'logout' => 'Đăng xuất',
        'artisan_approved' => 'Duyệt hộ',
        'artisan_rejected' => 'Từ chối hộ',
        'user_locked' => 'Khóa tài khoản',
        'user_unlocked' => 'Mở khóa tài khoản',
        'bid_submitted' => 'Gửi chào giá',
        'bid_withdrawn' => 'Rút chào giá',
        'bid_accepted' => 'Chấp nhận chào giá',
        'quote_status_changed' => 'Đổi trạng thái yêu cầu',
        'workshop_invited' => 'Mời thêm hộ',          // D26
        'forbidden_access' => 'Truy cập trái phép',
        'content_hidden' => 'Ẩn nội dung',            // D27
        'content_unhidden' => 'Hiện nội dung',
    ];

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
