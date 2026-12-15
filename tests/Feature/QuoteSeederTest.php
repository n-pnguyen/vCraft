<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Bid;
use App\Models\ProductionLot;
use App\Models\QuoteRequest;
use App\Models\QuoteStatusLog;
use App\Models\User;
use App\Models\Workshop;
use Database\Seeders\CategorySeeder;
use Database\Seeders\QuoteSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WorkshopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

// QuoteSeeder (docs/03 mục 7.6): 4 yêu cầu, mọi bước qua QuoteStateMachine (T03, D13, D24)
class QuoteSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed([UserSeeder::class, CategorySeeder::class, WorkshopSeeder::class]);
    }

    // Lô factory thay cho LotSeeder (chậm do resize ảnh); seeder chỉ cần lô không bị ẩn
    private function makeLots(): void
    {
        foreach (['lo-gom-co-ba-xoan', 'xuong-gom-ong-ly'] as $slug) {
            ProductionLot::factory()->for(Workshop::where('slug', $slug)->first())->create();
        }
    }

    public function test_seeds_four_quotes_through_state_machine(): void
    {
        $this->makeLots();
        $this->seed(QuoteSeeder::class);

        $quotes = QuoteRequest::with(['bids.workshop', 'invitedWorkshops', 'statusLogs'])->orderBy('id')->get();
        $buyer = User::where('email', 'buyer@vcraft.test')->first();

        $this->assertSame(
            [QuoteRequest::STATUS_DELIVERED, QuoteRequest::STATUS_IN_PRODUCTION, QuoteRequest::STATUS_BIDDING, QuoteRequest::STATUS_DRAFT],
            $quotes->pluck('status')->all()
        );
        $this->assertTrue($quotes->every(fn ($q) => $q->buyer_id === $buyer->id));
        $this->assertSame(4, $quotes->pluck('code')->unique()->count());
        $this->assertTrue($quotes->every(fn ($q) => preg_match('/^YC-\d{4}-\d{4}$/', $q->code) === 1));
        // Seeder trả lại giờ thật
        $this->assertFalse(Carbon::hasTestNow());

        [$delivered, $production, $bidding, $draft] = $quotes->all();

        // Dòng thời gian trạng thái đúng bảng 8.1
        $this->assertSame(
            [null, 'draft', 'sent', 'bidding', 'accepted', 'in_production'],
            $delivered->statusLogs->sortBy('id')->pluck('from_status')->all()
        );
        $this->assertSame(
            ['draft', 'sent', 'bidding', 'accepted', 'in_production', 'delivered'],
            $delivered->statusLogs->sortBy('id')->pluck('to_status')->all()
        );
        $this->assertSame(
            ['draft', 'sent', 'bidding', 'accepted', 'in_production'],
            $production->statusLogs->sortBy('id')->pluck('to_status')->all()
        );
        $this->assertSame(['draft', 'sent', 'bidding'], $bidding->statusLogs->sortBy('id')->pluck('to_status')->all());
        $this->assertSame(['draft'], $draft->statusLogs->pluck('to_status')->all());

        // Bước hệ thống: actor null (sent → bidding, accepted → in_production)
        $systemSteps = QuoteStatusLog::whereNull('actor_id')->pluck('to_status')->countBy()->all();
        $this->assertSame(['bidding' => 3, 'in_production' => 2], $systemSteps);

        // Mỗi lần chuyển (kể cả null → draft) có 1 activity_logs quote_status_changed
        $this->assertSame(QuoteStatusLog::count(), ActivityLog::where('action', 'quote_status_changed')->count());
        $this->assertSame(7, ActivityLog::where('action', 'bid_submitted')->count()); // 1 + 3 + 3 chào giá
        // D24: chào giá ghi đúng user nghệ nhân gửi
        ActivityLog::where('action', 'bid_submitted')->get()->each(function (ActivityLog $log) {
            $this->assertSame(Bid::find($log->subject_id)->workshop->user_id, $log->user_id);
        });

        // Cột *_at theo thứ tự thời gian
        $this->assertTrue($delivered->sent_at->lt($delivered->accepted_at));
        $this->assertTrue($delivered->accepted_at->lt($delivered->production_started_at));
        $this->assertTrue($delivered->production_started_at->lt($delivered->delivered_at));
        $this->assertTrue($delivered->delivered_at->isPast());
        $this->assertNull($draft->sent_at);

        // YC 1: đặt thẳng Bà Xoan, gắn lô
        $this->assertSame(QuoteRequest::TYPE_DIRECT, $delivered->type);
        $this->assertSame(['lo-gom-co-ba-xoan'], $delivered->invitedWorkshops->pluck('slug')->all());
        $this->assertNotNull($delivered->bids->first()->production_lot_id);
        $this->assertNotNull($delivered->bids->first()->confirmed_at);

        // YC 2: mời đúng 3 hộ quà tặng in logo (D12), chốt Ông Lý, 2 hộ còn lại bị từ chối
        $this->assertEqualsCanonicalizing(
            ['xuong-gom-ong-ly', 'gom-lam-viet', 'nha-gom-binh-minh'],
            $production->invitedWorkshops->pluck('slug')->all()
        );
        $accepted = $production->bids->where('status', Bid::STATUS_ACCEPTED);
        $this->assertSame(['xuong-gom-ong-ly'], $accepted->pluck('workshop.slug')->values()->all());
        $this->assertSame(5000, $accepted->first()->allocated_quantity);
        $this->assertNotNull($accepted->first()->production_lot_id);
        $this->assertSame(2, $production->bids->where('status', Bid::STATUS_REJECTED)->count());

        // YC 3: đang chào giá, 3 chào giá mở, còn hạn; 1 hộ nhận một phần, 1 hộ trễ hạn
        $this->assertSame(3, $bidding->bids->where('status', Bid::STATUS_SUBMITTED)->count());
        $this->assertTrue($bidding->bidding_deadline->isFuture());
        $this->assertTrue($bidding->bids->contains(fn ($b) => $b->quantity_offered < $bidding->quantity));
        $this->assertTrue($bidding->bids->contains(fn ($b) => $b->delivery_date->gt($bidding->needed_by)));
        $this->assertCount(4, $bidding->invitedWorkshops); // mọi hộ active có danh mục ấm chén

        // YC 4: nháp chưa có lời mời
        $this->assertCount(0, $draft->invitedWorkshops);
    }

    public function test_throws_when_main_workshop_has_no_lot(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('chưa có lô sản xuất');

        $this->seed(QuoteSeeder::class);
    }
}
