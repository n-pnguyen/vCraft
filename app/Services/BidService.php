<?php

namespace App\Services;

use App\Exceptions\InvalidQuoteTransition;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\Workshop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Hộp thư báo giá + chào giá phía nghệ nhân (A03, T03, T04 – docs/04 mục 8.1–8.2)
// Gửi/sửa/rút: giao tác, lockForUpdate() dòng quote_requests RỒI mới kiểm tra (GT 7.2.6, 7.3.7)
class BidService
{
    // Trạng thái còn nhận chào giá (docs/04 mục 8.2)
    public const OPEN_STATUSES = [QuoteRequest::STATUS_SENT, QuoteRequest::STATUS_BIDDING];

    public function __construct(
        private QuoteStateMachine $stateMachine,
        private ActivityLogger $logger,
    ) {}

    // A03: yêu cầu hộ được mời (kể cả Admin mời thêm – C05), mới mời lên đầu
    public function inbox(Workshop $workshop): LengthAwarePaginator
    {
        return $workshop->invitedQuoteRequests()
            ->with([
                'category',
                'bids' => fn ($query) => $query->where('workshop_id', $workshop->id),
            ])
            ->orderByDesc('quote_invitations.created_at')
            ->orderByDesc('quote_requests.id')
            ->paginate(24);
    }

    public function isInvited(QuoteRequest $quote, Workshop $workshop): bool
    {
        return $quote->invitedWorkshops()->whereKey($workshop->id)->exists();
    }

    // Dùng cho giao diện ẩn/hiện form (T04); server vẫn kiểm tra lại trong lockOpenQuote()
    public static function isOpen(QuoteRequest $quote): bool
    {
        return in_array($quote->status, self::OPEN_STATUSES, true)
            && $quote->bidding_deadline->isFuture();
    }

    // Ghi seen_at lần đầu hộ mở yêu cầu (nhãn "Mới" trong hộp thư)
    public function markSeen(QuoteRequest $quote, Workshop $workshop): void
    {
        DB::table('quote_invitations')
            ->where('quote_request_id', $quote->id)
            ->where('workshop_id', $workshop->id)
            ->whereNull('seen_at')
            ->update(['seen_at' => now(), 'updated_at' => now()]);
    }

    // Gửi chào giá mới, hoặc gửi lại sau khi đã rút (unique quote_request_id + workshop_id → dùng lại dòng cũ)
    public function submit(QuoteRequest $quote, Workshop $workshop, array $data): Bid
    {
        return DB::transaction(function () use ($quote, $workshop, $data): Bid {
            $locked = $this->lockOpenQuote($quote->id, $workshop);
            $bid = $this->findBid($locked, $workshop);

            if ($bid?->status === Bid::STATUS_SUBMITTED) {
                throw ValidationException::withMessages([
                    'quote' => 'Bạn đã gửi chào giá cho yêu cầu này. Hãy sửa chào giá hiện có.',
                ]);
            }

            $bid ??= new Bid(['quote_request_id' => $locked->id, 'workshop_id' => $workshop->id]);
            $bid->fill([...$this->fields($data), 'status' => Bid::STATUS_SUBMITTED])->save();

            $this->logger->log('bid_submitted', $bid, ['quote' => $locked->code, 'total_price' => $bid->total_price]);

            // T03: chào giá đầu tiên → sent chuyển sang bidding; actor null = hệ thống (docs/04 bảng 8.1)
            // transition() lồng giao tác (savepoint) và khóa lại dòng đã khóa của chính giao tác này
            if ($locked->status === QuoteRequest::STATUS_SENT) {
                $this->stateMachine->transition($locked->id, QuoteRequest::STATUS_BIDDING, null);
            }

            return $bid;
        });
    }

    public function update(QuoteRequest $quote, Workshop $workshop, array $data): Bid
    {
        return DB::transaction(function () use ($quote, $workshop, $data): Bid {
            $locked = $this->lockOpenQuote($quote->id, $workshop);
            $bid = $this->openBid($locked, $workshop);
            $bid->fill($this->fields($data))->save();

            $this->logger->log('bid_submitted', $bid, [
                'quote' => $locked->code, 'total_price' => $bid->total_price, 'updated' => true,
            ]);

            return $bid;
        });
    }

    // Rút chào giá: submitted → withdrawn; yêu cầu giữ nguyên trạng thái (bảng 8.1 không có chiều quay lại)
    public function withdraw(QuoteRequest $quote, Workshop $workshop): Bid
    {
        return DB::transaction(function () use ($quote, $workshop): Bid {
            $locked = $this->lockOpenQuote($quote->id, $workshop);
            $bid = $this->openBid($locked, $workshop);
            $bid->status = Bid::STATUS_WITHDRAWN;
            $bid->save();

            // C06 (D24): bằng chứng khi có tranh chấp "hộ rút sát giờ"
            $this->logger->log('bid_withdrawn', $bid, ['quote_request_id' => $locked->id]);

            return $bid;
        });
    }

    // docs/04 mục 8.2: hộ phải được mời (403); status ∈ {sent, bidding} và trước bidding_deadline (302/409)
    private function lockOpenQuote(int $quoteId, Workshop $workshop): QuoteRequest
    {
        // GT 7.2.6: SELECT … FOR UPDATE – người mua đang chốt thì giao tác này phải chờ
        $quote = QuoteRequest::whereKey($quoteId)->lockForUpdate()->firstOrFail();

        abort_unless($this->isInvited($quote, $workshop), 403);

        if (! in_array($quote->status, self::OPEN_STATUSES, true)) {
            $reason = $quote->status === QuoteRequest::STATUS_CANCELLED ? 'đã hủy' : 'đã chốt';
            throw new InvalidQuoteTransition("Yêu cầu {$quote->code} {$reason}, không thể thay đổi chào giá.");
        }

        if (! $quote->bidding_deadline->isFuture()) {
            throw new InvalidQuoteTransition("Yêu cầu {$quote->code} đã hết hạn nhận chào giá.");
        }

        return $quote;
    }

    private function findBid(QuoteRequest $quote, Workshop $workshop): ?Bid
    {
        return $quote->bids()->where('workshop_id', $workshop->id)->lockForUpdate()->first();
    }

    private function openBid(QuoteRequest $quote, Workshop $workshop): Bid
    {
        $bid = $this->findBid($quote, $workshop);

        if ($bid?->status !== Bid::STATUS_SUBMITTED) {
            throw ValidationException::withMessages([
                'quote' => 'Bạn chưa có chào giá đang mở cho yêu cầu này.',
            ]);
        }

        return $bid;
    }

    // GT 6.2.3: total_price = unit_price × quantity_offered, tính ở server (docs/03 mục 7.3)
    private function fields(array $data): array
    {
        $unitPrice = (int) $data['unit_price'];
        $quantity = (int) $data['quantity_offered'];

        return [
            'unit_price' => $unitPrice,
            'quantity_offered' => $quantity,
            'total_price' => $unitPrice * $quantity,
            'delivery_date' => $data['delivery_date'],
            'note' => $data['note'] ?? null,
        ];
    }
}
