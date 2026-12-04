<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// Duyệt / từ chối đơn đăng ký hộ (C01, docs/04 mục 8.3 bước 4)
class ArtisanApprovalService
{
    public function __construct(private ActivityLogger $logger) {}

    // Duyệt: user → active, workshop ghi approved_by/approved_at, nhật ký artisan_approved
    public function approve(User $artisan, User $admin): User
    {
        return DB::transaction(function () use ($artisan, $admin) {
            $user = $this->lockPending($artisan);

            $user->status = User::STATUS_ACTIVE;
            $user->save();

            $user->workshop->forceFill([
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'reject_reason' => null,
            ])->save();

            $this->logger->log('artisan_approved', $user, ['workshop_id' => $user->workshop->id], $admin);

            return $user;
        });
    }

    // Từ chối: user → rejected, lưu lý do vào workshops.reject_reason, nhật ký artisan_rejected
    public function reject(User $artisan, User $admin, string $reason): User
    {
        return DB::transaction(function () use ($artisan, $admin, $reason) {
            $user = $this->lockPending($artisan);

            $user->status = User::STATUS_REJECTED;
            $user->save();

            $user->workshop->forceFill(['reject_reason' => $reason])->save();

            $this->logger->log('artisan_rejected', $user, [
                'workshop_id' => $user->workshop->id,
                'reason' => $reason,
            ], $admin);

            return $user;
        });
    }

    // GT 7.3.7: khóa dòng user rồi mới kiểm tra, 2 Admin bấm cùng lúc thì người sau nhận 409
    private function lockPending(User $artisan): User
    {
        $user = User::whereKey($artisan->id)->lockForUpdate()->firstOrFail();

        if ($user->role !== User::ROLE_ARTISAN || $user->status !== User::STATUS_PENDING || ! $user->workshop) {
            throw new ConflictHttpException('Đơn này không còn ở trạng thái chờ duyệt.');
        }

        return $user;
    }
}
