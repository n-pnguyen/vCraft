<?php

namespace App\Services;

use App\Exceptions\InvalidQuoteTransition;
use App\Models\Bid;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Admin giám sát yêu cầu báo giá, mời thêm hộ, hủy yêu cầu vi phạm (C05, G06, D26)
// Đổi status CHỈ qua QuoteStateMachine; mời thêm hộ không đổi status (docs/04 mục 8.1)
class QuoteMonitorService
{
    // D26: Admin không thấy nháp (việc riêng của người mua)
    public const VISIBLE_STATUSES = [
        QuoteRequest::STATUS_SENT,
        QuoteRequest::STATUS_BIDDING,
        QuoteRequest::STATUS_ACCEPTED,
        QuoteRequest::STATUS_IN_PRODUCTION,
        QuoteRequest::STATUS_DELIVERED,
        QuoteRequest::STATUS_CANCELLED,
    ];

    // Trạng thái Admin được mời thêm hộ / hủy (D26)
    public const OPEN_STATUSES = [QuoteRequest::STATUS_SENT, QuoteRequest::STATUS_BIDDING];

    public function __construct(
        private QuoteStateMachine $stateMachine,
        private ActivityLogger $logger,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        $status = $filters['status'] ?? null;
        $type = $filters['type'] ?? null;
        $keyword = trim((string) ($filters['q'] ?? ''));

        // Eager loading tránh N+1; LIKE dùng tham số ràng buộc
        return QuoteRequest::query()
            ->with([
                'buyer:id,name,email',
                'category:id,name',
                'targetWorkshop:id,name,slug',
                'invitedWorkshops:workshops.id',   // ghi rõ bảng: pivot cũng có cột id
            ])
            ->withCount(['bids as open_bids_count' => fn ($q) => $q->where('status', '!=', Bid::STATUS_WITHDRAWN)])
            ->whereIn('status', in_array($status, self::VISIBLE_STATUSES, true) ? [$status] : self::VISIBLE_STATUSES)
            ->when(in_array($type, [QuoteRequest::TYPE_OPEN, QuoteRequest::TYPE_DIRECT], true), fn ($q) => $q->where('type', $type))
            ->when($keyword !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('code', 'like', "%{$keyword}%")
                ->orWhere('title', 'like', "%{$keyword}%")))
            ->latest('id')
            ->paginate(24)
            ->withQueryString();
    }

    // Hộ active (D12) kèm danh mục; trang lọc theo từng yêu cầu bằng JS (1 truy vấn cho cả trang)
    public function activeWorkshops(): Collection
    {
        return Workshop::query()->active()
            ->with('categories:id')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);
    }

    // Dùng cho giao diện ẩn/hiện nút; server kiểm tra lại dưới khóa trong invite()
    public static function canInvite(QuoteRequest $quote): bool
    {
        return $quote->type === QuoteRequest::TYPE_OPEN
            && in_array($quote->status, self::OPEN_STATUSES, true)
            && $quote->bidding_deadline?->isFuture();
    }

    public static function canCancel(QuoteRequest $quote): bool
    {
        return in_array($quote->status, self::OPEN_STATUSES, true);
    }

    /**
     * C05: mời thêm hộ. Trả về danh sách hộ vừa được mời.
     *
     * @param  array<int, int>  $workshopIds
     */
    public function invite(QuoteRequest $quote, array $workshopIds, User $admin): Collection
    {
        return DB::transaction(function () use ($quote, $workshopIds, $admin): Collection {
            // GT 7.2.6, 7.3.7: khóa dòng yêu cầu rồi mới kiểm tra (T04); 2 Admin mời cùng lúc sẽ chờ nhau
            $locked = QuoteRequest::whereKey($quote->id)->lockForUpdate()->firstOrFail();

            if ($locked->type !== QuoteRequest::TYPE_OPEN) {
                throw new InvalidQuoteTransition("Yêu cầu {$locked->code} là đặt hàng trực tiếp một hộ, không mời thêm hộ khác.");
            }
            if (! in_array($locked->status, self::OPEN_STATUSES, true)) {
                throw new InvalidQuoteTransition("Yêu cầu {$locked->code} không còn nhận chào giá, không thể mời thêm hộ.");
            }
            if ($locked->bidding_deadline->lte(now())) {
                throw new InvalidQuoteTransition("Yêu cầu {$locked->code} đã quá hạn nhận chào giá, không thể mời thêm hộ.");
            }

            // Loại hộ đã được mời trước khi attach (unique quote_request_id + workshop_id) → không lỗi 500
            $alreadyInvited = DB::table('quote_invitations')
                ->where('quote_request_id', $locked->id)
                ->pluck('workshop_id');

            // D12: chỉ mời hộ active (hộ vừa bị khóa sau khi trang tải thì bị loại)
            $workshops = Workshop::query()->active()
                ->whereKey($workshopIds)
                ->whereNotIn('id', $alreadyInvited)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);

            if ($workshops->isEmpty()) {
                throw ValidationException::withMessages([
                    'workshop_ids' => 'Các hộ đã chọn đều đã được mời hoặc không còn hoạt động.',
                ]);
            }

            $locked->invitedWorkshops()->attach(
                $workshops->pluck('id')->mapWithKeys(fn (int $id) => [$id => ['invited_by' => $admin->id]])->all(),
            );

            // C06 (D26): action mới workshop_invited
            $this->logger->log('workshop_invited', $locked, ['workshop_ids' => $workshops->pluck('id')->all()], $admin);

            return $workshops;
        });
    }

    // C05: hủy yêu cầu vi phạm. Admin chỉ hủy sent/bidding (D26); việc hủy do QuoteStateMachine::cancel()
    public function cancel(QuoteRequest $quote, User $admin, string $reason): QuoteRequest
    {
        return DB::transaction(function () use ($quote, $admin, $reason): QuoteRequest {
            // Khóa trước để kiểm tra trạng thái; cancel() khóa lại cùng giao tác (savepoint)
            $locked = QuoteRequest::whereKey($quote->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, self::OPEN_STATUSES, true)) {
                throw new InvalidQuoteTransition("Yêu cầu {$locked->code} không ở trạng thái Đã gửi hoặc Đang chào giá, Admin không thể hủy.");
            }

            return $this->stateMachine->cancel($locked->id, $admin, $reason);
        });
    }
}
