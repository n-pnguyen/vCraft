<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\Workshop;
use App\Services\BidService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Hộp thư báo giá của nghệ nhân (A03) – docs/05 mục 9.3
class QuoteInboxController extends Controller
{
    public function index(Request $request, BidService $service): View
    {
        $workshop = $this->workshop($request);

        return view('artisan.quotes.index', [
            'quotes' => $service->inbox($workshop),
            'workshop' => $workshop,
        ]);
    }

    // Hộ không được mời → 403 (A03)
    public function show(Request $request, QuoteRequest $quote, BidService $service): View
    {
        $workshop = $this->workshop($request);
        abort_unless($service->isInvited($quote, $workshop), 403);

        $service->markSeen($quote, $workshop);
        $quote->load('category');
        $bid = $quote->bids()->where('workshop_id', $workshop->id)->with('productionLot')->first();

        // T03: hộ được chọn mà chưa xác nhận thì chọn lô (không lấy lô bị Admin ẩn)
        $needsConfirm = $bid?->status === Bid::STATUS_ACCEPTED
            && $bid->confirmed_at === null
            && $quote->status === QuoteRequest::STATUS_ACCEPTED;
        $lots = $needsConfirm
            ? $workshop->productionLots()->where('hidden_by_admin', false)->latest('started_on')->get(['id', 'code', 'name'])
            : collect();

        return view('artisan.quotes.show', [
            'quote' => $quote,
            'bid' => $bid,
            'isOpen' => BidService::isOpen($quote),
            'needsConfirm' => $needsConfirm,
            'lots' => $lots,
        ]);
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }
}
