<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectArtisanRequest;
use App\Http\Requests\Auth\ArtisanApplicationRequest;
use App\Models\User;
use App\Services\ArtisanApprovalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// Trang duyệt hộ (C01). Duyệt/từ chối chỉ qua AJAX (D14), xem docs/05 mục 9.5–9.6
class ArtisanApprovalController extends Controller
{
    public function __construct(private ArtisanApprovalService $approvals) {}

    public function index(): View
    {
        $pending = User::query()
            ->where('role', User::ROLE_ARTISAN)
            ->where('status', User::STATUS_PENDING)
            ->with('workshop.categories')
            ->oldest()
            ->paginate(24);

        return view('admin.approvals.index', [
            'pending' => $pending,
            // Khung làng Bát Tràng, dùng chung với trang đăng ký hộ
            'villageBounds' => [
                [ArtisanApplicationRequest::LAT_MIN, ArtisanApplicationRequest::LNG_MIN],
                [ArtisanApplicationRequest::LAT_MAX, ArtisanApplicationRequest::LNG_MAX],
            ],
        ]);
    }

    // D09: ảnh giấy xác nhận ở disk local, chỉ Admin xem qua route này (GT 8.2.5)
    public function proof(User $user): StreamedResponse
    {
        $path = $user->workshop?->membership_proof_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function approve(Request $request, User $user): JsonResponse
    {
        try {
            $this->approvals->approve($user, $request->user());
        } catch (ConflictHttpException $e) {
            return $this->conflict($e);
        }

        return response()->json([
            'message' => "Đã duyệt hộ {$user->workshop->name}. Tài khoản đăng nhập được ngay.",
        ]);
    }

    public function reject(RejectArtisanRequest $request, User $user): JsonResponse
    {
        try {
            $this->approvals->reject($user, $request->user(), $request->validated('reject_reason'));
        } catch (ConflictHttpException $e) {
            return $this->conflict($e);
        }

        return response()->json([
            'message' => "Đã từ chối đơn của hộ {$user->workshop->name}.",
        ]);
    }

    // Khuôn lỗi JSON chung (docs/05 "Mẫu phản hồi lỗi chung")
    private function conflict(ConflictHttpException $e): JsonResponse
    {
        return response()->json(['message' => $e->getMessage(), 'code' => 'ARTISAN_NOT_PENDING'], 409);
    }
}
