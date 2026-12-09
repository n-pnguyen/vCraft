<?php

namespace App\Services;

use App\Exceptions\InvalidQuoteTransition;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Nghiệp vụ yêu cầu báo giá phía người mua (B03, B04, T03, T04)
// Đổi status CHỈ qua QuoteStateMachine; tạo nháp không phải chuyển trạng thái (D13)
class QuoteRequestService
{
    public function __construct(
        private QuoteStateMachine $stateMachine,
        private ActivityLogger $logger,
    ) {}

    // D12: hộ active = đã duyệt + user chủ hộ đang active
    public function activeWorkshops(): Builder
    {
        return Workshop::query()
            ->whereNotNull('approved_at')
            ->whereHas('user', fn (Builder $query) => $query->where('status', User::STATUS_ACTIVE));
    }

    // B04: ?ho={slug} chỉ nhận hộ active, còn lại 404
    public function findActiveWorkshop(string $slug): Workshop
    {
        return $this->activeWorkshops()->where('slug', $slug)->firstOrFail();
    }

    // D13: tạo nháp + log null → draft + activity_logs trong cùng giao tác (GT 7.3.7)
    public function createDraft(User $buyer, array $data, ?Workshop $target = null): QuoteRequest
    {
        return DB::transaction(function () use ($buyer, $data, $target): QuoteRequest {
            $quote = new QuoteRequest([
                ...$this->fields($data),
                'code' => $this->nextCode(),
                'buyer_id' => $buyer->id,
                'type' => $target ? QuoteRequest::TYPE_DIRECT : QuoteRequest::TYPE_OPEN,
                'target_workshop_id' => $target?->id,
            ]);
            // Giá trị đầu tiên, không phải chuyển trạng thái nên không gọi transition()
            $quote->status = QuoteRequest::STATUS_DRAFT;
            $quote->save();

            $quote->statusLogs()->create([
                'from_status' => null,
                'to_status' => QuoteRequest::STATUS_DRAFT,
                'actor_id' => $buyer->id,
            ]);
            $this->logger->log('quote_status_changed', $quote, ['from' => null, 'to' => QuoteRequest::STATUS_DRAFT], $buyer);

            return $quote;
        });
    }

    // T04: chỉ sửa khi draft; khóa dòng rồi mới kiểm tra (tránh vừa gửi vừa sửa)
    public function update(QuoteRequest $quote, array $data): QuoteRequest
    {
        return DB::transaction(function () use ($quote, $data): QuoteRequest {
            $locked = $this->lockDraft($quote->id, 'sửa');
            $locked->fill($this->fields($data))->save();

            return $locked;
        });
    }

    public function delete(QuoteRequest $quote): void
    {
        DB::transaction(function () use ($quote): void {
            // quote_status_logs xóa theo (cascade)
            $this->lockDraft($quote->id, 'xóa')->delete();
        });
    }

    // T03: draft → sent; tạo quote_invitations trong $work, cùng giao tác với đổi trạng thái
    public function send(QuoteRequest $quote, User $buyer): QuoteRequest
    {
        return $this->stateMachine->transition($quote->id, QuoteRequest::STATUS_SENT, $buyer,
            function (QuoteRequest $quote): void {
                if ($quote->bidding_deadline->lte(now())) {
                    throw ValidationException::withMessages([
                        'quote' => 'Hạn nhận chào giá đã qua. Hãy sửa hạn nhận chào giá rồi gửi lại.',
                    ]);
                }

                $workshopIds = $this->matchingWorkshopIds($quote);
                if ($workshopIds === []) {
                    // Ném lỗi → giao tác rollback, yêu cầu giữ draft
                    throw ValidationException::withMessages([
                        'quote' => $quote->type === QuoteRequest::TYPE_DIRECT
                            ? 'Hộ được chọn hiện không nhận đơn. Hãy chọn hộ khác hoặc gửi yêu cầu chung.'
                            : 'Chưa có hộ đang hoạt động nào sản xuất danh mục này. Hãy chọn danh mục khác.',
                    ]);
                }

                // invited_by = null: hệ thống tự mời (C05 dùng cột này cho Admin mời thêm)
                $quote->invitedWorkshops()->attach($workshopIds);
            },
        );
    }

    // B03: open = mọi hộ active cùng danh mục; B04: direct = chỉ hộ đích (vẫn phải active)
    private function matchingWorkshopIds(QuoteRequest $quote): array
    {
        $query = $this->activeWorkshops();

        if ($quote->type === QuoteRequest::TYPE_DIRECT) {
            $query->whereKey($quote->target_workshop_id);
        } else {
            $query->whereHas('categories', fn (Builder $q) => $q->whereKey($quote->category_id));
        }

        return $query->pluck('id')->all();
    }

    private function lockDraft(int $quoteId, string $action): QuoteRequest
    {
        // GT 7.2.6: SELECT … FOR UPDATE
        $quote = QuoteRequest::whereKey($quoteId)->lockForUpdate()->firstOrFail();

        if ($quote->status !== QuoteRequest::STATUS_DRAFT) {
            // Render 302 (form) hoặc 409 (JSON) giống lỗi chuyển trạng thái (D13)
            throw new InvalidQuoteTransition("Yêu cầu {$quote->code} đã gửi, không thể {$action}.");
        }

        return $quote;
    }

    // Chỉ lấy các cột người mua được nhập; type/target/status do server quyết định
    private function fields(array $data): array
    {
        return [
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'quantity' => $data['quantity'],
            'unit' => $data['unit'],
            'budget_per_unit' => $data['budget_per_unit'] ?? null,
            'needed_by' => $data['needed_by'],
            'bidding_deadline' => $data['bidding_deadline'],
            'delivery_address' => $data['delivery_address'],
            'contact_phone' => $data['contact_phone'],
        ];
    }

    // YC-2026-0001 (docs/03 mục 7.3), cách sinh giống mã lô BT-
    private function nextCode(): string
    {
        $year = now()->year;
        $last = QuoteRequest::query()
            ->where('code', 'like', "YC-{$year}-%")
            ->lockForUpdate()
            ->max('code');
        $number = $last ? ((int) substr($last, -4) + 1) : 1;

        return sprintf('YC-%d-%04d', $year, $number);
    }
}
