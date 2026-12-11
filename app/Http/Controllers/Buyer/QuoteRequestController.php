<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\CancelQuoteRequest;
use App\Http\Requests\Buyer\StoreQuoteRequestRequest;
use App\Http\Requests\Buyer\UpdateQuoteRequestRequest;
use App\Models\Bid;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Services\BidDecisionService;
use App\Services\QuoteRequestService;
use App\Services\QuoteStateMachine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

// Yêu cầu báo giá của người mua (B03, B04, T03, T04) – docs/05 mục 9.4
class QuoteRequestController extends Controller
{
    public function index(Request $request): View
    {
        $quotes = $request->user()->quoteRequests()
            ->with(['category', 'targetWorkshop'])
            ->withCount('invitedWorkshops')
            ->latest()
            ->paginate(24);

        return view('buyer.quotes.index', compact('quotes'));
    }

    // ?ho={slug} → đặt thẳng (B04); hộ không active → 404 (D12)
    public function create(Request $request, QuoteRequestService $service): View
    {
        $target = $request->filled('ho') ? $service->findActiveWorkshop((string) $request->query('ho')) : null;

        return view('buyer.quotes.create', [
            'target' => $target,
            'categories' => $this->categories(),
        ]);
    }

    public function store(StoreQuoteRequestRequest $request, QuoteRequestService $service): RedirectResponse
    {
        $target = $request->filled('ho') ? $service->findActiveWorkshop($request->validated('ho')) : null;
        $quote = $service->createDraft($request->user(), $request->validated(), $target);

        return to_route('buyer.quotes.show', $quote)
            ->with('success', "Đã lưu nháp yêu cầu {$quote->code}. Kiểm tra lại rồi bấm \"Gửi yêu cầu\".");
    }

    public function show(Request $request, QuoteRequest $quote): View
    {
        $this->authorizeOwner($request, $quote);
        $quote->load([
            'category',
            'targetWorkshop',
            'statusLogs' => fn ($q) => $q->with('actor')->orderBy('created_at')->orderBy('id'),
            // B05: bảng so sánh vẽ sẵn lúc tải trang; chào giá đã rút không đưa vào
            'bids' => fn ($q) => $q->where('status', '!=', Bid::STATUS_WITHDRAWN)
                ->with(['workshop:id,name,slug', 'productionLot'])
                ->orderBy('unit_price')->orderBy('id'),
        ])->loadCount('invitedWorkshops');

        return view('buyer.quotes.show', compact('quote'));
    }

    public function edit(Request $request, QuoteRequest $quote): View|RedirectResponse
    {
        $this->authorizeOwner($request, $quote);

        // T04: giao diện chặn; server chặn lần nữa ở update()
        if ($quote->status !== QuoteRequest::STATUS_DRAFT) {
            return to_route('buyer.quotes.show', $quote)
                ->withErrors(['quote' => "Yêu cầu {$quote->code} đã gửi, không thể sửa."]);
        }

        return view('buyer.quotes.edit', [
            'quote' => $quote->load('targetWorkshop'),
            'categories' => $this->categories(),
        ]);
    }

    public function update(UpdateQuoteRequestRequest $request, QuoteRequest $quote, QuoteRequestService $service): RedirectResponse
    {
        $service->update($quote, $request->validated());

        return to_route('buyer.quotes.show', $quote)->with('success', 'Đã cập nhật yêu cầu.');
    }

    public function destroy(Request $request, QuoteRequest $quote, QuoteRequestService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $quote);
        $service->delete($quote);

        return to_route('buyer.quotes.index')->with('success', "Đã xóa yêu cầu nháp {$quote->code}.");
    }

    // PATCH /gui: draft → sent qua QuoteStateMachine (T03)
    public function send(Request $request, QuoteRequest $quote, QuoteRequestService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $quote);
        $quote = $service->send($quote, $request->user());

        return to_route('buyer.quotes.show', $quote)
            ->with('success', 'Đã gửi yêu cầu đến '.$quote->invitedWorkshops()->count().' hộ sản xuất.');
    }

    // PATCH /huy: draft/sent/bidding → cancelled qua QuoteStateMachine::cancel()
    public function cancel(CancelQuoteRequest $request, QuoteRequest $quote, QuoteStateMachine $stateMachine): RedirectResponse
    {
        $stateMachine->cancel($quote->id, $request->user(), $request->validated('reason'));

        return to_route('buyer.quotes.show', $quote)->with('success', "Đã hủy yêu cầu {$quote->code}.");
    }

    // PATCH /da-nhan: in_production → delivered qua QuoteStateMachine (T03); sai trạng thái → 409/302
    public function delivered(Request $request, QuoteRequest $quote, BidDecisionService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $quote);
        $service->markDelivered($quote, $request->user());

        return to_route('buyer.quotes.show', $quote)->with('success', "Đã xác nhận nhận hàng cho yêu cầu {$quote->code}.");
    }

    private function authorizeOwner(Request $request, QuoteRequest $quote): void
    {
        abort_unless($quote->buyer_id === $request->user()->id, 403);
    }

    private function categories(): Collection
    {
        return Category::query()->orderBy('sort_order')->orderBy('name')->get();
    }
}
