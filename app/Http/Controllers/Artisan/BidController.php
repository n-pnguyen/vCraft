<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\ConfirmBidRequest;
use App\Http\Requests\Artisan\StoreBidRequest;
use App\Http\Requests\Artisan\UpdateBidRequest;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\Workshop;
use App\Services\BidDecisionService;
use App\Services\BidService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// Gửi / sửa / rút chào giá (A03, T04) – docs/05 mục 9.3
// Xung đột trạng thái: form → 302 kèm lỗi, JSON → 409 (InvalidQuoteTransition::render, D13)
class BidController extends Controller
{
    public function store(StoreBidRequest $request, QuoteRequest $quote, BidService $service): JsonResponse|RedirectResponse
    {
        $bid = $service->submit($quote, $this->workshop($request), $request->validated());

        return $this->respond($request, $quote, $bid, 'Đã gửi chào giá.', 201);
    }

    public function update(UpdateBidRequest $request, QuoteRequest $quote, BidService $service): JsonResponse|RedirectResponse
    {
        $bid = $service->update($quote, $this->workshop($request), $request->validated());

        return $this->respond($request, $quote, $bid, 'Đã cập nhật chào giá.');
    }

    // Rút chào giá; hộ không được mời → 403 (kiểm tra trong BidService)
    public function destroy(Request $request, QuoteRequest $quote, BidService $service): JsonResponse|RedirectResponse
    {
        $bid = $service->withdraw($quote, $this->workshop($request));

        return $this->respond($request, $quote, $bid, 'Đã rút chào giá. Bạn có thể gửi lại khi yêu cầu còn hạn.');
    }

    // PATCH /xuong/chao-gia/{bid}/xac-nhan: hộ được chọn nhận đơn + chọn lô (T03)
    // Không được chọn → 403 (ConfirmBidRequest); xác nhận lần 2 → 409/302; lô không hợp lệ → 422
    public function confirm(ConfirmBidRequest $request, Bid $bid, BidDecisionService $service): JsonResponse|RedirectResponse
    {
        $bid = $service->confirm($bid, $this->workshop($request), (int) $request->validated('production_lot_id'));
        $quote = $bid->quoteRequest;
        $message = $quote->status === QuoteRequest::STATUS_IN_PRODUCTION
            ? 'Đã nhận đơn. Mọi hộ được chọn đã xác nhận, yêu cầu chuyển sang Đang sản xuất.'
            : 'Đã nhận đơn. Chờ các hộ được chọn khác xác nhận.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'data' => [
                'id' => $bid->id,
                'production_lot_id' => $bid->production_lot_id,
                'confirmed_at' => $bid->confirmed_at->toIso8601String(),
                'quote_status' => $quote->status,
            ]]);
        }

        return to_route('artisan.quotes.show', $quote)->with('success', $message);
    }

    private function respond(Request $request, QuoteRequest $quote, Bid $bid, string $message, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'data' => $bid->only([
                'id', 'unit_price', 'quantity_offered', 'total_price', 'note', 'status',
            ]) + ['delivery_date' => $bid->delivery_date->toDateString()]], $status);
        }

        // Post–Redirect–Get
        return to_route('artisan.quotes.show', $quote)->with('success', $message);
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }
}
