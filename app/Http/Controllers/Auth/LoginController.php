<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

// Đăng nhập / đăng xuất tự viết: Hash::check + Auth::login (B06, GT 8.2.2)
class LoginController extends Controller
{
    private const MAX_FAILED = 5;       // sai 5 lần thì khóa
    private const LOCK_MINUTES = 15;

    public function __construct(private ActivityLogger $logger) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $email = $request->validated('email');
        $remember = $request->boolean('remember');

        // B1. Tìm user; không có thì báo lỗi chung
        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->logger->log('login_failed', null, ['email' => $email]);

            return $this->fail(__('auth.failed'));
        }

        // Hết thời gian khóa thì xóa bộ đếm
        if ($user->locked_until?->isPast()) {
            $user->forceFill(['failed_logins' => 0, 'locked_until' => null])->save();
        }

        // B2. Đang tạm khóa: không so mật khẩu, không tăng bộ đếm (GT 8.2.3)
        if ($user->locked_until?->isFuture()) {
            return $this->fail($this->lockMessage($user));
        }

        // B3. Sai mật khẩu: tăng failed_logins, lần thứ 5 khóa 15 phút
        if (! Hash::check($request->validated('password'), $user->password)) {
            return $this->fail($this->recordFailure($user, $email));
        }

        // B4. Mật khẩu đúng mới báo lý do tài khoản chưa active
        if ($user->status !== User::STATUS_ACTIVE) {
            return $this->fail(match ($user->status) {
                User::STATUS_PENDING => 'Tài khoản đang chờ Ban quản lý duyệt.',
                User::STATUS_REJECTED => 'Đơn đăng ký của bạn đã bị từ chối'
                    .($user->workshop?->reject_reason ? ': '.$user->workshop->reject_reason : '.'),
                User::STATUS_LOCKED => 'Tài khoản đã bị Ban quản lý khóa.',
                default => __('auth.failed'),
            });
        }

        // B5. Không dùng Auth::attempt vì hàm này đăng nhập trước khi kịp xét status
        $user->forceFill(['failed_logins' => 0, 'locked_until' => null])->save();
        Auth::login($user, $remember);           // "Ghi nhớ" tạo cookie (GT 8.1.1)
        $request->session()->regenerate();      // chống cố định phiên (GT 8.1.2)
        $this->logger->log('login_success', null, ['remember' => $remember], $user);

        return redirect()->intended($this->homeFor($user));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->logger->log('logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // Sai mật khẩu: tăng failed_logins, lần thứ 5 đặt locked_until (status giữ active)
    private function recordFailure(User $user, string $email): string
    {
        $user->increment('failed_logins');
        $meta = ['email' => $email, 'failed_logins' => $user->failed_logins];

        if ($user->failed_logins >= self::MAX_FAILED) {
            $user->forceFill(['locked_until' => now()->addMinutes(self::LOCK_MINUTES)])->save();
            $meta['locked_until'] = $user->locked_until->toDateTimeString();
        }

        $this->logger->log('login_failed', null, $meta, $user);

        return $user->locked_until?->isFuture()
            ? $this->lockMessage($user)
            : __('auth.failed').' Còn '.(self::MAX_FAILED - $user->failed_logins).' lần thử.';
    }

    private function lockMessage(User $user): string
    {
        $minutes = max(1, (int) ceil(now()->diffInSeconds($user->locked_until) / 60));

        return "Bạn đã nhập sai quá nhiều lần. Thử lại sau {$minutes} phút.";
    }

    private function fail(string $message): RedirectResponse
    {
        return back()->withErrors(['email' => $message])->onlyInput('email', 'remember');
    }

    // Trang mặc định khi không có intended (docs/05 mục 9.2)
    private function homeFor(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN => route('admin.dashboard'),
            User::ROLE_ARTISAN => route('artisan.dashboard'),
            default => route('home'),
        };
    }
}
