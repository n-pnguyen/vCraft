<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// Ghi nhật ký hoạt động vào activity_logs (C06, GT 8.2.3)
// action: login_success, login_failed, logout, forbidden_access, ... (docs/03 mục 7.4)
class ActivityLogger
{
    public function log(string $action, ?Model $subject = null, array $meta = [], ?User $user = null): ActivityLog
    {
        $request = request();
        $user ??= Auth::user();

        return ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'ip' => (string) $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
            'meta' => $meta ?: null,
        ]);
    }
}
