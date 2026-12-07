<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArtisanAccountRequest;
use App\Http\Requests\Auth\ArtisanApplicationRequest;
use App\Models\Category;
use App\Models\User;
use App\Services\UserAccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// Quản lý người dùng (C01): danh sách, BQL cấp tài khoản hộ, khóa/mở khóa.
// Resource chỉ gồm index, create, store (docs/05 mục 9.5)
class UserController extends Controller
{
    public const ROLE_LABELS = [
        User::ROLE_ADMIN => 'Quản trị',
        User::ROLE_ARTISAN => 'Nghệ nhân',
        User::ROLE_BUYER => 'Người mua',
    ];

    public const STATUS_LABELS = [
        User::STATUS_PENDING => 'Chờ duyệt',
        User::STATUS_ACTIVE => 'Hoạt động',
        User::STATUS_LOCKED => 'Đã khóa',
        User::STATUS_REJECTED => 'Bị từ chối',
    ];

    public function __construct(private UserAccountService $accounts) {}

    public function index(Request $request): View
    {
        $role = $request->query('vai-tro');
        $status = $request->query('trang-thai');
        $keyword = trim((string) $request->query('q'));

        // Lọc bằng query string, giá trị lạ thì bỏ qua; LIKE dùng tham số ràng buộc
        $users = User::query()
            ->with('workshop:id,user_id,name,slug')
            ->when(isset(self::ROLE_LABELS[$role]), fn ($q) => $q->where('role', $role))
            ->when(isset(self::STATUS_LABELS[$status]), fn ($q) => $q->where('status', $status))
            ->when($keyword !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%")))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => ['role' => $role, 'status' => $status, 'q' => $keyword],
            'roleLabels' => self::ROLE_LABELS,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'categories' => Category::orderBy('sort_order')->get(['id', 'name']),
            'villageBounds' => [
                [ArtisanApplicationRequest::LAT_MIN, ArtisanApplicationRequest::LNG_MIN],
                [ArtisanApplicationRequest::LAT_MAX, ArtisanApplicationRequest::LNG_MAX],
            ],
            'openingTimes' => ArtisanApplicationRequest::openingTimes(),
            'openingDays' => ArtisanApplicationRequest::OPENING_DAYS,
        ]);
    }

    // Post–Redirect–Get; mật khẩu tạm flash vào phiên nên chỉ hiện 1 lần (docs/04 mục 8.3 bước 5)
    public function store(StoreArtisanAccountRequest $request): RedirectResponse
    {
        $result = $this->accounts->createArtisan($request->validated(), $request->user());

        return redirect()->route('admin.users.index')
            ->with('status', "Đã tạo tài khoản hộ {$result['user']->workshop->name}.")
            ->with('temp_account', [
                'email' => $result['user']->email,
                'password' => $result['password'],
            ]);
    }

    public function lock(Request $request, User $user): JsonResponse|RedirectResponse
    {
        return $this->changeStatus($request, fn () => $this->accounts->lock($user, $request->user()),
            "Đã khóa tài khoản {$user->email}.");
    }

    public function unlock(Request $request, User $user): JsonResponse|RedirectResponse
    {
        return $this->changeStatus($request, fn () => $this->accounts->unlock($user, $request->user()),
            "Đã mở khóa tài khoản {$user->email}.");
    }

    // JSON ($.ajax) → 200 / 409 như trang duyệt hộ; form web → quay lại trang (302)
    private function changeStatus(Request $request, callable $action, string $message): JsonResponse|RedirectResponse
    {
        try {
            $user = $action();
        } catch (ConflictHttpException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage(), 'code' => 'USER_STATUS_CONFLICT'], 409);
            }

            return back()->withErrors(['user' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $user->status,
                'status_label' => self::STATUS_LABELS[$user->status],
            ]);
        }

        return back()->with('status', $message);
    }
}
