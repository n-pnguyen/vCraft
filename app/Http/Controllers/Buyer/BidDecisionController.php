<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\AcceptBidsRequest;
use App\Models\QuoteRequest;
use App\Services\BidDecisionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// So sánh và chốt chào giá (B05, G06, T04) – docs/05 mục 9.4, 9.6
// Xung đột trạng thái: JSON → 409, form → 302 kèm lỗi (InvalidQuoteTransition::render, D13)
class BidDecisionController extends Controller
{
    // GET /ajax/yeu-cau/{quote}/chao-gia – bảng so sánh tự làm mới 15 giây
    public function index(Request $request, QuoteRequest $quote, BidDecisionService $service): JsonResponse
    {
        abort_unless($quote->buyer_id === $request->user()->id, 403);

        return response()->json($service->payload($quote));
    }

    // POST /tai-khoan/yeu-cau-bao-gia/{quote}/chot
    public function accept(AcceptBidsRequest $request, QuoteRequest $quote, BidDecisionService $service): JsonResponse|RedirectResponse
    {
        $quote = $service->accept($quote, $request->user(), $request->validated('allocations'));
        $message = "Đã chốt yêu cầu {$quote->code} với ".count($request->validated('allocations')).' hộ. Chờ các hộ xác nhận bắt đầu sản xuất.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $quote->status,
                'redirect' => route('buyer.quotes.show', $quote),
            ]);
        }

        // Post–Redirect–Get
        return to_route('buyer.quotes.show', $quote)->with('success', $message);
    }
}
