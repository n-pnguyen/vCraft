<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\StoreBidRequest;
use App\Http\Requests\Artisan\UpdateBidRequest;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\Workshop;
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
