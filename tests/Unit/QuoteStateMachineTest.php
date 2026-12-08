<?php

namespace Tests\Unit;

use App\Exceptions\InvalidQuoteTransition;
use App\Models\ActivityLog;
use App\Models\Bid;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Models\QuoteStatusLog;
use App\Models\User;
use App\Models\Workshop;
use App\Services\QuoteStateMachine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

// S2-1 (T03, T04, D13): máy trạng thái báo giá – chuyển hợp lệ / không hợp lệ, log, *_at, hủy
class QuoteStateMachineTest extends TestCase
{
    use RefreshDatabase;

    private QuoteStateMachine $machine;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->machine = app(QuoteStateMachine::class);
        $this->buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);
    }

    public static function validTransitions(): array
    {
        return [
            'draft → sent' => ['draft', 'sent', 'sent_at'],
            'sent → bidding' => ['sent', 'bidding', null],
            'bidding → accepted' => ['bidding', 'accepted', 'accepted_at'],
            'accepted → in_production' => ['accepted', 'in_production', 'production_started_at'],
            'in_production → delivered' => ['in_production', 'delivered', 'delivered_at'],
            'draft → cancelled' => ['draft', 'cancelled', 'cancelled_at'],
            'sent → cancelled' => ['sent', 'cancelled', 'cancelled_at'],
            'bidding → cancelled' => ['bidding', 'cancelled', 'cancelled_at'],
        ];
    }

    #[DataProvider('validTransitions')]
    public function test_valid_transition_updates_status_timestamp_and_logs(string $from, string $to, ?string $column): void
    {
        $quote = $this->quote($from);

        $result = $this->machine->transition($quote->id, $to, $this->buyer);

        $this->assertSame($to, $result->status);
        $fresh = $quote->fresh();
        $this->assertSame($to, $fresh->status);
        if ($column) {
            $this->assertNotNull($fresh->{$column});
        }

        $this->assertDatabaseCount('quote_status_logs', 1);
        $this->assertDatabaseHas('quote_status_logs', [
            'quote_request_id' => $quote->id,
            'from_status' => $from,
            'to_status' => $to,
            'actor_id' => $this->buyer->id,
        ]);

        $log = ActivityLog::sole();
        $this->assertSame('quote_status_changed', $log->action);
        $this->assertSame($this->buyer->id, $log->user_id);
        $this->assertSame($quote->getMorphClass(), $log->subject_type);
        $this->assertSame($quote->id, (int) $log->subject_id);
        $this->assertSame(['from' => $from, 'to' => $to], $log->meta);
    }

    public static function invalidTransitions(): array
    {
        return [
            'draft → accepted' => ['draft', 'accepted'],
            'draft → bidding' => ['draft', 'bidding'],
            'sent → accepted' => ['sent', 'accepted'],
            'bidding → sent (lùi)' => ['bidding', 'sent'],
            'bidding → bidding (giữ nguyên)' => ['bidding', 'bidding'],
            'accepted → cancelled (đã chốt)' => ['accepted', 'cancelled'],
            'accepted → bidding' => ['accepted', 'bidding'],
            'in_production → cancelled' => ['in_production', 'cancelled'],
            'delivered → cancelled' => ['delivered', 'cancelled'],
            'delivered → draft' => ['delivered', 'draft'],
            'cancelled → draft' => ['cancelled', 'draft'],
            'cancelled → sent' => ['cancelled', 'sent'],
            'trạng thái lạ' => ['draft', 'khong_ton_tai'],
        ];
    }

    #[DataProvider('invalidTransitions')]
    public function test_invalid_transition_throws_and_changes_nothing(string $from, string $to): void
    {
        $quote = $this->quote($from);
        $workCalled = false;

        try {
            $this->machine->transition($quote->id, $to, $this->buyer, function () use (&$workCalled) {
                $workCalled = true;
            });
            $this->fail('Phải ném InvalidQuoteTransition');
        } catch (InvalidQuoteTransition $e) {
            $this->assertStringContainsString($from, $e->getMessage());
        }

        $this->assertFalse($workCalled, '$work không được chạy khi chuyển sai');
        $this->assertSame($from, $quote->fresh()->status);
        $this->assertDatabaseCount('quote_status_logs', 0);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_work_runs_inside_transaction_and_rolls_back_on_error(): void
    {
        $quote = $this->quote('draft');

        try {
            $this->machine->transition($quote->id, 'sent', $this->buyer, function (QuoteRequest $q) {
                $q->cancel_reason = 'ghi tạm';
                $q->save();
                throw new RuntimeException('lỗi giữa chừng');
            });
            $this->fail('Phải ném lại lỗi từ $work');
        } catch (RuntimeException $e) {
            $this->assertSame('lỗi giữa chừng', $e->getMessage());
        }

        $fresh = $quote->fresh();
        $this->assertSame('draft', $fresh->status);
        $this->assertNull($fresh->cancel_reason);
        $this->assertNull($fresh->sent_at);
        $this->assertDatabaseCount('quote_status_logs', 0);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_system_transition_logs_null_actor_and_note(): void
    {
        $quote = $this->quote('sent');

        $this->machine->transition($quote->id, 'bidding', null, null, 'Chào giá đầu tiên');

        $this->assertDatabaseHas('quote_status_logs', [
            'quote_request_id' => $quote->id,
            'to_status' => 'bidding',
            'actor_id' => null,
            'note' => 'Chào giá đầu tiên',
        ]);
        $this->assertNull(ActivityLog::sole()->user_id);
    }

    public function test_cancel_rejects_submitted_bids_and_keeps_withdrawn(): void
    {
        $quote = $this->quote('bidding');
        $submitted1 = $this->bid($quote, Bid::STATUS_SUBMITTED);
        $submitted2 = $this->bid($quote, Bid::STATUS_SUBMITTED);
        $withdrawn = $this->bid($quote, Bid::STATUS_WITHDRAWN);

        $this->machine->cancel($quote->id, $this->buyer, 'Đổi kế hoạch sự kiện');

        $this->assertSame(Bid::STATUS_REJECTED, $submitted1->fresh()->status);
        $this->assertSame(Bid::STATUS_REJECTED, $submitted2->fresh()->status);
        $this->assertSame(Bid::STATUS_WITHDRAWN, $withdrawn->fresh()->status);

        $fresh = $quote->fresh();
        $this->assertSame('cancelled', $fresh->status);
        $this->assertNotNull($fresh->cancelled_at);
        $this->assertSame('Đổi kế hoạch sự kiện', $fresh->cancel_reason);
        $this->assertSame('Đổi kế hoạch sự kiện', QuoteStatusLog::sole()->note);
    }

    public function test_cancel_after_accepted_throws_and_changes_no_bid(): void
    {
        $quote = $this->quote('accepted');
        $accepted = $this->bid($quote, Bid::STATUS_ACCEPTED);
        $rejected = $this->bid($quote, Bid::STATUS_REJECTED);

        $this->expectException(InvalidQuoteTransition::class);

        try {
            $this->machine->cancel($quote->id, $this->buyer, 'Muốn hủy');
        } finally {
            $this->assertSame(Bid::STATUS_ACCEPTED, $accepted->fresh()->status);
            $this->assertSame(Bid::STATUS_REJECTED, $rejected->fresh()->status);
            $fresh = $quote->fresh();
            $this->assertSame('accepted', $fresh->status);
            $this->assertNull($fresh->cancel_reason);
            $this->assertNull($fresh->cancelled_at);
        }
    }

    public function test_can_transition_matches_table(): void
    {
        $this->assertTrue(QuoteStateMachine::canTransition('draft', 'sent'));
        $this->assertTrue(QuoteStateMachine::canTransition('bidding', 'cancelled'));
        $this->assertFalse(QuoteStateMachine::canTransition('accepted', 'cancelled'));
        $this->assertFalse(QuoteStateMachine::canTransition('delivered', 'draft'));
        $this->assertFalse(QuoteStateMachine::canTransition('cancelled', 'sent'));
    }

    // D13: JSON → 409 QUOTE_LOCKED
    public function test_exception_renders_409_json(): void
    {
        $request = Request::create('/ajax/test', 'POST', server: ['HTTP_ACCEPT' => 'application/json']);

        $response = (new InvalidQuoteTransition('Yêu cầu đã chốt'))->render($request);

        $this->assertSame(409, $response->getStatusCode());
        $this->assertSame(
            ['message' => 'Yêu cầu đã chốt', 'code' => 'QUOTE_LOCKED'],
            $response->getData(true),
        );
    }

    // D13: form web → 302 quay lại kèm lỗi
    public function test_exception_renders_redirect_back_for_form(): void
    {
        $request = Request::create('/yeu-cau/1', 'POST', server: ['HTTP_REFERER' => 'http://vcraft.test/trang-truoc']);
        $this->app->instance('request', $request);

        $response = (new InvalidQuoteTransition('Yêu cầu đã chốt'))->render($request);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame('http://vcraft.test/trang-truoc', $response->getTargetUrl());
        $this->assertSame('Yêu cầu đã chốt', session('errors')->first('quote'));
    }

    // Dữ liệu mồi: gán trạng thái ban đầu trực tiếp (chỉ trong test)
    private function quote(string $status): QuoteRequest
    {
        $category = Category::firstOrCreate(['slug' => 'binh-lo'], ['name' => 'Bình lọ']);

        $quote = QuoteRequest::create([
            'code' => 'YC-2026-'.str_pad((string) (QuoteRequest::count() + 1), 4, '0', STR_PAD_LEFT),
            'buyer_id' => $this->buyer->id,
            'type' => QuoteRequest::TYPE_OPEN,
            'category_id' => $category->id,
            'title' => '500 bình hoa men lam',
            'description' => 'Bình cao 30cm, men lam.',
            'quantity' => 500,
            'unit' => 'chiếc',
            'needed_by' => now()->addMonth()->toDateString(),
            'bidding_deadline' => now()->addWeek(),
            'delivery_address' => '144 Xuân Thủy, Cầu Giấy, Hà Nội',
            'contact_phone' => '0912345678',
        ]);
        $quote->forceFill(['status' => $status])->save();

        return $quote;
    }

    private function bid(QuoteRequest $quote, string $status): Bid
    {
        $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_ACTIVE]);
        $workshop = Workshop::create([
            'user_id' => $user->id,
            'name' => 'Xưởng '.$user->id,
            'slug' => 'xuong-'.$user->id,
            'owner_name' => $user->name,
            'style' => 'traditional',
            'short_intro' => 'Xưởng kiểm thử báo giá.',
            'family_history' => 'Dữ liệu kiểm thử.',
            'address' => 'Bát Tràng, Hà Nội',
        ]);

        return Bid::create([
            'quote_request_id' => $quote->id,
            'workshop_id' => $workshop->id,
            'unit_price' => 50000,
            'quantity_offered' => 500,
            'total_price' => 25000000,
            'delivery_date' => now()->addWeeks(3)->toDateString(),
            'note' => 'Giao sớm.',
            'status' => $status,
        ]);
    }
}
