<?php

namespace App\Services;

use App\Exceptions\InvalidQuoteTransition;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// So sánh, chốt chào giá; hộ xác nhận sản xuất; người mua xác nhận đã nhận (B05, G06, T03, T04)
// Đổi status CHỈ qua QuoteStateMachine::transition() – docs/04 mục 8.1–8.2
class BidDecisionService
{
    public function __construct(
        private QuoteStateMachine $stateMachine,
        private ActivityLogger $logger,
    ) {}

    // JSON cho ajax.quotes.bids, đúng mẫu docs/05 mục 9.6; chào giá đã rút không đưa vào bảng so sánh
    public function payload(QuoteRequest $quote): array
    {
        $bids = $quote->bids()
            ->where('status', '!=', Bid::STATUS_WITHDRAWN)
            ->with('workshop:id,name,slug')
            ->orderBy('unit_price')
            ->orderBy('id')
            ->get();

        return [
            'status' => $quote->status,
            'quantity' => $quote->quantity,
            'needed_by' => $quote->needed_by->toDateString(),
            // GT 4.1.3 (phía PHP): map từng chào giá thành mảng JSON
            'data' => $bids->map(fn (Bid $bid): array => [
                'id' => $bid->id,
                'workshop' => [
                    'name' => $bid->workshop->name,
                    'url' => route('workshops.show', $bid->workshop, false),
                ],
                'unit_price' => $bid->unit_price,
                'quantity_offered' => $bid->quantity_offered,
                'total_price' => $bid->total_price,
                'delivery_date' => $bid->delivery_date->toDateString(),
                'on_time' => $bid->delivery_date->lte($quote->needed_by),
                'note' => $bid->note,
                'status' => $bid->status,
            ])->values()->all(),
        ];
    }

    /**
     * bidding → accepted (G06: chốt nhiều hộ, mỗi hộ một phần).
     * AcceptBidsRequest đã kiểm tra mảng, không trùng, thuộc yêu cầu, ≥ 1, tổng = quantity;
     * ở đây kiểm tra lại những gì có thể đổi giữa chừng, SAU khi đã khóa dòng (GT 7.2.6, 7.3.7).
     *
     * @param  array<int, array{bid_id: int|string, allocated_quantity: int|string}>  $allocations
     */
    public function accept(QuoteRequest $quote, User $buyer, array $allocations): QuoteRequest
    {
        return $this->stateMachine->transition($quote->id, QuoteRequest::STATUS_ACCEPTED, $buyer,
            function (QuoteRequest $locked) use ($allocations, $buyer): void {
                // SELECT … FOR UPDATE mọi chào giá của yêu cầu: hộ đang sửa/rút phải chờ giao tác này
                $bids = $locked->bids()->with('workshop:id,name')->lockForUpdate()->get()->keyBy('id');
                $chosen = [];

                foreach (array_values($allocations) as $i => $row) {
                    $bid = $bids->get((int) $row['bid_id']);
                    $quantity = (int) $row['allocated_quantity'];

                    if ($bid === null) {
                        throw ValidationException::withMessages([
                            "allocations.$i.bid_id" => 'Chào giá không thuộc yêu cầu này.',
                        ]);
                    }
                    // Hộ vừa rút chào giá → dữ liệu trên màn hình đã cũ: xung đột trạng thái (409/302)
                    if ($bid->status !== Bid::STATUS_SUBMITTED) {
                        throw new InvalidQuoteTransition(
                            "Chào giá của {$bid->workshop->name} đã thay đổi (".Bid::label($bid->status).'). Hãy tải lại trang.'
                        );
                    }
                    if ($quantity > $bid->quantity_offered) {
                        throw ValidationException::withMessages([
                            "allocations.$i.allocated_quantity" => "Số lượng giao cho {$bid->workshop->name} không được vượt quá số hộ chào ({$bid->quantity_offered}).",
                        ]);
                    }

                    $chosen[$bid->id] = $quantity;
                }

                foreach ($chosen as $bidId => $quantity) {
                    $bid = $bids->get($bidId);
                    $bid->status = Bid::STATUS_ACCEPTED;
                    $bid->allocated_quantity = $quantity;
                    $bid->save();

                    $this->logger->log('bid_accepted', $bid, [
                        'quote' => $locked->code,
                        'allocated_quantity' => $quantity,
                    ], $buyer);
                }

                // Chỉ chào giá submitted còn lại → rejected; withdrawn giữ nguyên (docs/04 bảng 8.1)
                $locked->bids()
                    ->where('status', Bid::STATUS_SUBMITTED)
                    ->whereNotIn('id', array_keys($chosen))
                    ->update(['status' => Bid::STATUS_REJECTED]);
            },
        );
    }

    /**
     * Hộ được chọn bấm "Nhận đơn, bắt đầu sản xuất" và chọn lô (T03).
     * Hộ cuối cùng xác nhận → hệ thống chuyển accepted → in_production.
     */
    public function confirm(Bid $bid, Workshop $workshop, int $lotId): Bid
    {
        return DB::transaction(function () use ($bid, $workshop, $lotId): Bid {
            // Khóa dòng yêu cầu trước (cùng thứ tự với transition()) rồi mới kiểm tra
            $quote = QuoteRequest::whereKey($bid->quote_request_id)->lockForUpdate()->firstOrFail();
            $locked = Bid::whereKey($bid->id)->lockForUpdate()->firstOrFail();

            // Hộ không được chọn hoặc chào giá của hộ khác → 403
            abort_unless($locked->workshop_id === $workshop->id && $locked->status === Bid::STATUS_ACCEPTED, 403);

            if ($quote->status !== QuoteRequest::STATUS_ACCEPTED || $locked->confirmed_at !== null) {
                throw new InvalidQuoteTransition("Bạn đã xác nhận nhận đơn {$quote->code}, không thể xác nhận lại.");
            }

            // Lô phải của xưởng mình và không bị Admin ẩn (kiểm tra lại dưới khóa)
            $lotOk = $workshop->productionLots()->whereKey($lotId)->where('hidden_by_admin', false)->exists();
            if (! $lotOk) {
                throw ValidationException::withMessages(['production_lot_id' => 'Lô sản xuất không hợp lệ.']);
            }

            $locked->production_lot_id = $lotId;
            $locked->confirmed_at = now();
            $locked->save();

            $pending = $quote->bids()
                ->where('status', Bid::STATUS_ACCEPTED)
                ->whereNull('confirmed_at')
                ->exists();

            // Mọi hộ được chọn đã xác nhận → hệ thống chuyển trạng thái (actor null, D24)
            if (! $pending) {
                $quote = $this->stateMachine->transition($quote->id, QuoteRequest::STATUS_IN_PRODUCTION, null);
            }

            return $locked->setRelation('quoteRequest', $quote);
        });
    }

    // in_production → delivered; sai trạng thái → InvalidQuoteTransition (409/302)
    public function markDelivered(QuoteRequest $quote, User $buyer): QuoteRequest
    {
        return $this->stateMachine->transition($quote->id, QuoteRequest::STATUS_DELIVERED, $buyer);
    }
}
