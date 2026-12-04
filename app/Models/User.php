<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Người dùng: admin, artisan, buyer (docs/03 mục 7.1)
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_ARTISAN = 'artisan';
    public const ROLE_BUYER = 'buyer';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_LOCKED = 'locked';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'failed_logins',
        'locked_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',     // GT 8.2.4
            'failed_logins' => 'integer',
            'locked_until' => 'datetime',
        ];
    }

    // Lý do tài khoản không dùng được; null khi đang active.
    // Dùng chung cho LoginController và middleware EnsureAccountActive (C01, TC04)
    public function inactiveMessage(): ?string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => null,
            self::STATUS_PENDING => 'Tài khoản đang chờ Ban quản lý duyệt.',
            self::STATUS_REJECTED => 'Đơn đăng ký của bạn đã bị từ chối'
                .($this->workshop?->reject_reason ? ': '.$this->workshop->reject_reason : '.'),
            self::STATUS_LOCKED => 'Tài khoản đã bị Ban quản lý khóa.',
            default => __('auth.failed'),
        };
    }

    // 1–1: tài khoản artisan có một hồ sơ xưởng
    public function workshop(): HasOne
    {
        return $this->hasOne(Workshop::class);
    }

    // 1–N: yêu cầu báo giá do buyer tạo (B03); ngược với QuoteRequest::buyer()
    public function quoteRequests(): HasMany
    {
        return $this->hasMany(QuoteRequest::class, 'buyer_id');
    }
}
