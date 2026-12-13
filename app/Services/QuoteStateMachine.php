<?php

namespace App\Services;

use App\Exceptions\InvalidQuoteTransition;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Máy trạng thái yêu cầu báo giá (T03, T04, docs/04 mục 8.1–8.2)
// Mọi thay đổi quote_requests.status CHỈ đi qua transition() – GT 6.2.7 lớp, 7.3.7 giao tác
class QuoteStateMachine
{
    public const TRANSITIONS = [
        QuoteRequest::STATUS_DRAFT => [QuoteRequest::STATUS_SENT, QuoteRequest::STATUS_CANCELLED],
        QuoteRequest::STATUS_SENT => [QuoteRequest::STATUS_BIDDING, QuoteRequest::STATUS_CANCELLED],
        QuoteRequest::STATUS_BIDDING => [QuoteRequest::STATUS_ACCEPTED, QuoteRequest::STATUS_CANCELLED],
        QuoteRequest::STATUS_ACCEPTED => [QuoteRequest::STATUS_IN_PRODUCTION],
        QuoteRequest::STATUS_IN_PRODUCTION => [QuoteRequest::STATUS_DELIVERED],
    ];

    // Cột thời điểm ghi khi chuyển sang trạng thái tương ứng (docs/03 mục 7.3)
    public const TIMESTAMP_COLUMNS = [
        QuoteRequest::STATUS_SENT => 'sent_at',
        QuoteRequest::STATUS_ACCEPTED => 'accepted_at',
        QuoteRequest::STATUS_IN_PRODUCTION => 'production_started_at',
        QuoteRequest::STATUS_DELIVERED => 'delivered_at',
        QuoteRequest::STATUS_CANCELLED => 'cancelled_at',
    ];

    public function __construct(private ActivityLogger $logger) {}

    // Dùng cho giao diện ẩn/hiện nút (T04); server vẫn kiểm tra lại trong transition()
    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    // Hàm chung: khóa dòng → kiểm tra bảng chuyển → $work (việc riêng từng bước) → lưu status, *_at → ghi log
    public function transition(int $quoteId, string $to, ?User $actor, ?callable $work = null, ?string $note = null): QuoteRequest
    {
        return DB::transaction(function () use ($quoteId, $to, $actor, $work, $note) {
            // GT 7.2.6, 7.3.7: SELECT … FOR UPDATE, giao tác thứ hai phải chờ
            $quote = QuoteRequest::whereKey($quoteId)->lockForUpdate()->firstOrFail();
            $from = $quote->status;

            if (! self::canTransition($from, $to)) {
                throw new InvalidQuoteTransition("Không thể chuyển yêu cầu {$quote->code} từ \"$from\" sang \"$to\".");
            }

            if ($work) {
                $work($quote);   // tạo lời mời, chốt chào giá, hủy chào giá...
            }

            $quote->status = $to;
            if (isset(self::TIMESTAMP_COLUMNS[$to])) {
                $quote->{self::TIMESTAMP_COLUMNS[$to]} = now();
            }
            $quote->save();

            $quote->statusLogs()->create([
                'from_status' => $from,
                'to_status' => $to,
                'actor_id' => $actor?->id,
                'note' => $note,
            ]);

            // C06 (D24): actor null = hệ thống chịu trách nhiệm → meta "by": "system";
            // activity_logs.user_id vẫn là người gửi request (ActivityLogger lấy Auth::user())
            $meta = ['from' => $from, 'to' => $to];
            if ($actor === null) {
                $meta['by'] = 'system';
            }
            $this->logger->log('quote_status_changed', $quote, $meta, $actor);

            return $quote;
        });
    }

    // Hủy (người mua S2-1, Admin S2-4 cùng gọi): chào giá đang mở → rejected (docs/04 mục 8.1)
    // cancelled_at do transition() ghi qua TIMESTAMP_COLUMNS
    public function cancel(int $quoteId, User $actor, string $reason): QuoteRequest
    {
        return $this->transition($quoteId, QuoteRequest::STATUS_CANCELLED, $actor,
            function (QuoteRequest $quote) use ($reason) {
                // Chỉ bid submitted là "đang mở"; withdrawn giữ nguyên
                $quote->bids()->where('status', Bid::STATUS_SUBMITTED)
                    ->update(['status' => Bid::STATUS_REJECTED]);
                $quote->cancel_reason = $reason;
            },
            $reason,
        );
    }
}
