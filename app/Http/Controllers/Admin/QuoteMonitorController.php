<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CancelQuoteRequest;
use App\Http\Requests\Admin\InviteWorkshopsRequest;
use App\Models\QuoteRequest;
use App\Services\QuoteMonitorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Giám sát yêu cầu báo giá (C05). Lỗi trạng thái: InvalidQuoteTransition tự trả 409 JSON / 302 form (D13)
class QuoteMonitorController extends Controller
{
    // Nhãn theo docs/04 (bảng nhãn tiếng Việt)
    public const STATUS_LABELS = [
        QuoteRequest::STATUS_SENT => 'Đã gửi',
        QuoteRequest::STATUS_BIDDING => 'Đang chào giá',
        QuoteRequest::STATUS_ACCEPTED => 'Đã chốt',
        QuoteRequest::STATUS_IN_PRODUCTION => 'Đang sản xuất',
        QuoteRequest::STATUS_DELIVERED => 'Đã giao',
        QuoteRequest::STATUS_CANCELLED => 'Đã hủy',
    ];

    public const TYPE_LABELS = [
        QuoteRequest::TYPE_OPEN => 'Yêu cầu chung',
        QuoteRequest::TYPE_DIRECT => 'Đặt thẳng 1 hộ',
    ];

    public function __construct(private QuoteMonitorService $monitor) {}

    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->query('trang-thai'),
            'type' => $request->query('loai'),
            'q' => trim((string) $request->query('q')),
        ];

        return view('admin.quotes.index', [
            'quotes' => $this->monitor->paginate($filters),
            'workshops' => $this->monitor->activeWorkshops(),
            'filters' => $filters,
            'statusLabels' => self::STATUS_LABELS,
            'typeLabels' => self::TYPE_LABELS,
        ]);
    }

    public function invite(InviteWorkshopsRequest $request, QuoteRequest $quote): JsonResponse|RedirectResponse
    {
        $invited = $this->monitor->invite($quote, $request->validated('workshop_ids'), $request->user());
        $message = "Đã mời thêm {$invited->count()} hộ vào yêu cầu {$quote->code}: {$invited->pluck('name')->join(', ')}.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'invited' => $invited->map(fn ($w) => ['id' => $w->id, 'name' => $w->name])->values(),
            ]);
        }

        return back()->with('status', $message);
    }

    public function cancel(CancelQuoteRequest $request, QuoteRequest $quote): JsonResponse|RedirectResponse
    {
        $quote = $this->monitor->cancel($quote, $request->user(), $request->validated('reason'));
        $message = "Đã hủy yêu cầu {$quote->code}.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $quote->status,
                'status_label' => self::STATUS_LABELS[$quote->status],
            ]);
        }

        return back()->with('status', $message);
    }
}
