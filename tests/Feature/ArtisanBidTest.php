<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Bid;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// S2-2: hộp thư báo giá + gửi/sửa/rút chào giá (A03, T03, T04, D13)
class ArtisanBidTest extends TestCase
{
    use RefreshDatabase;

    private Category $logo;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-09 10:00:00');
        $this->logo = Category::create(['name' => 'Quà tặng in logo', 'slug' => 'qua-tang-in-logo']);
        $this->buyer = User::factory()->create(['role' => 'buyer', 'status' => 'active']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ---- Hộp thư ----

    public function test_inbox_lists_only_invited_quotes_and_marks_seen_on_open(): void
    {
        $ly = $this->workshop('ong-ly');
        $invited = $this->sentQuote([$ly], ['code' => 'YC-2026-0001', 'title' => 'Cốc in logo ĐH Công nghệ']);
        $this->sentQuote([], ['code' => 'YC-2026-0002', 'title' => 'Yêu cầu của hộ khác']);

        $this->actingAs($ly->user)->get(route('artisan.quotes.index'))
            ->assertOk()
            ->assertSee('Cốc in logo ĐH Công nghệ')
            ->assertSee('Mới')
            ->assertDontSee('Yêu cầu của hộ khác');

        $this->actingAs($ly->user)->get(route('artisan.quotes.show', $invited))
            ->assertOk()
            ->assertSee('Gửi chào giá')
            ->assertDontSee('144 Xuân Thủy');   // không lộ địa chỉ người mua
        $this->assertNotNull($invited->invitedWorkshops()->first()->pivot->seen_at);
    }

    public function test_uninvited_workshop_gets_403_everywhere(): void
    {
        $ly = $this->workshop('ong-ly');
        $other = $this->workshop('ho-khac');
        $quote = $this->sentQuote([$ly]);
        $user = $other->user;

        $this->actingAs($user)->get(route('artisan.quotes.show', $quote))->assertForbidden();
        $this->actingAs($user)->post(route('artisan.bids.store', $quote), $this->bidData())->assertForbidden();
        $this->actingAs($user)->put(route('artisan.bids.update', $quote), $this->bidData())->assertForbidden();
        $this->actingAs($user)->delete(route('artisan.bids.destroy', $quote))->assertForbidden();
        $this->assertSame(0, Bid::count());
    }

    public function test_buyer_cannot_open_artisan_inbox(): void
    {
        $this->actingAs($this->buyer)->get(route('artisan.quotes.index'))->assertForbidden();
    }

    // ---- Gửi chào giá ----

    public function test_first_bid_moves_sent_to_bidding_and_computes_total(): void
    {
        $ly = $this->workshop('ong-ly');
        $quote = $this->sentQuote([$ly]);

        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData())
            ->assertRedirect(route('artisan.quotes.show', $quote))
            ->assertSessionHasNoErrors();

        $bid = Bid::query()->sole();
        $this->assertSame(Bid::STATUS_SUBMITTED, $bid->status);
        $this->assertSame(25000 * 3000, $bid->total_price);
        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->refresh()->status);
        $this->assertDatabaseHas('quote_status_logs', [
            'quote_request_id' => $quote->id, 'from_status' => 'sent', 'to_status' => 'bidding', 'actor_id' => null,
        ]);
        $this->assertTrue(ActivityLog::where('action', 'bid_submitted')->where('subject_id', $bid->id)->exists());

        // D24: user_id = hộ gửi request, meta đánh dấu hệ thống chịu trách nhiệm
        $log = ActivityLog::where('action', 'quote_status_changed')->where('subject_id', $quote->id)->sole();
        $this->assertSame($ly->user_id, $log->user_id);
        $this->assertSame(['from' => 'sent', 'to' => 'bidding', 'by' => 'system'], $log->meta);
    }

    public function test_second_workshop_bid_keeps_bidding_without_new_log(): void
    {
        $ly = $this->workshop('ong-ly');
        $xoan = $this->workshop('ba-xoan');
        $quote = $this->sentQuote([$ly, $xoan]);

        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData());
        $this->actingAs($xoan->user)->post(route('artisan.bids.store', $quote), $this->bidData(['quantity_offered' => 2000]))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, Bid::where('status', 'submitted')->count());
        $this->assertSame(1, $quote->statusLogs()->where('to_status', 'bidding')->count());
    }

    public function test_bid_validation_rejects_quantity_above_request(): void
    {
        $ly = $this->workshop('ong-ly');
        $quote = $this->sentQuote([$ly]);

        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData(['quantity_offered' => 5001, 'unit_price' => 0]))
            ->assertSessionHasErrors(['quantity_offered', 'unit_price']);
        $this->assertSame(0, Bid::count());
    }

    public function test_posting_twice_asks_to_edit_instead(): void
    {
        $ly = $this->workshop('ong-ly');
        $quote = $this->sentQuote([$ly]);
        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData());

        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData())
            ->assertSessionHasErrors('quote');
        $this->assertSame(1, Bid::count());
    }

    // ---- Sửa, rút, gửi lại ----

    public function test_update_withdraw_and_resubmit_reuse_same_row(): void
    {
        $ly = $this->workshop('ong-ly');
        $quote = $this->sentQuote([$ly]);
        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData());

        $this->actingAs($ly->user)->put(route('artisan.bids.update', $quote), $this->bidData(['unit_price' => 24000]))
            ->assertSessionHasNoErrors();
        $this->assertSame(24000 * 3000, Bid::query()->sole()->total_price);

        $this->actingAs($ly->user)->delete(route('artisan.bids.destroy', $quote))->assertSessionHasNoErrors();
        $bid = Bid::query()->sole();
        $this->assertSame(Bid::STATUS_WITHDRAWN, $bid->status);
        $withdrawn = ActivityLog::where('action', 'bid_withdrawn')->where('subject_id', $bid->id)->sole();
        $this->assertSame($ly->user_id, $withdrawn->user_id);
        $this->assertSame(['quote_request_id' => $quote->id], $withdrawn->meta);
        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->refresh()->status);

        // Đã rút thì không sửa được, chỉ gửi lại
        $this->actingAs($ly->user)->put(route('artisan.bids.update', $quote), $this->bidData())
            ->assertSessionHasErrors('quote');

        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData(['unit_price' => 23000]))
            ->assertSessionHasNoErrors();
        $bid = Bid::query()->sole();
        $this->assertSame(Bid::STATUS_SUBMITTED, $bid->status);
        $this->assertSame(23000, $bid->unit_price);
    }

    // ---- Khóa (T04, TC21, D13) ----

    public function test_bid_on_accepted_quote_returns_302_for_form_and_409_for_json(): void
    {
        $ly = $this->workshop('ong-ly');
        $quote = $this->sentQuote([$ly]);
        $this->actingAs($ly->user)->post(route('artisan.bids.store', $quote), $this->bidData());
        $this->forceStatus($quote, QuoteRequest::STATUS_ACCEPTED);

        $this->actingAs($ly->user)
            ->from(route('artisan.quotes.show', $quote))
            ->put(route('artisan.bids.update', $quote), $this->bidData(['unit_price' => 1000]))
            ->assertRedirect(route('artisan.quotes.show', $quote))
            ->assertSessionHasErrors('quote');

        $this->actingAs($ly->user)
            ->putJson(route('artisan.bids.update', $quote), $this->bidData(['unit_price' => 1000]))
            ->assertStatus(409)
            ->assertJson(['code' => 'QUOTE_LOCKED']);

        $this->actingAs($ly->user)->deleteJson(route('artisan.bids.destroy', $quote))->assertStatus(409);
        $this->assertSame(25000, Bid::query()->sole()->unit_price);
    }

    public function test_bid_after_deadline_or_on_cancelled_quote_returns_409(): void
    {
        $ly = $this->workshop('ong-ly');
        $late = $this->sentQuote([$ly], ['code' => 'YC-2026-0001', 'bidding_deadline' => '2026-12-09 09:00:00']);
        $cancelled = $this->sentQuote([$ly], ['code' => 'YC-2026-0002']);
        $this->forceStatus($cancelled, QuoteRequest::STATUS_CANCELLED);

        $this->actingAs($ly->user)->postJson(route('artisan.bids.store', $late), $this->bidData())
            ->assertStatus(409)->assertJsonFragment(['code' => 'QUOTE_LOCKED']);
        $this->actingAs($ly->user)->postJson(route('artisan.bids.store', $cancelled), $this->bidData())
            ->assertStatus(409);
        $this->assertSame(0, Bid::count());
        $this->assertSame(QuoteRequest::STATUS_SENT, $late->refresh()->status);

        // Giao diện ẩn form (T04)
        $this->actingAs($ly->user)->get(route('artisan.quotes.show', $late))
            ->assertOk()->assertDontSee('name="unit_price"', false);
    }

    // ---- Hỗ trợ ----

    private function workshop(string $slug): Workshop
    {
        $user = User::factory()->create(['role' => 'artisan', 'status' => 'active']);
        $workshop = Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng {$slug}",
            'slug' => $slug,
            'owner_name' => "Nghệ nhân {$slug}",
            'style' => 'modern',
            'short_intro' => 'Giới thiệu.',
            'family_history' => 'Lịch sử.',
            'address' => 'Bát Tràng, Hà Nội',
            'approved_at' => now(),
        ]);
        $workshop->categories()->attach($this->logo->id);

        return $workshop;
    }

    /**
     * Yêu cầu đã gửi (sent) cho các hộ; dựng thẳng dữ liệu, không qua luồng gửi của S2-1
     *
     * @param  array<int, Workshop>  $workshops
     * @param  array<string, mixed>  $overrides
     */
    private function sentQuote(array $workshops, array $overrides = []): QuoteRequest
    {
        $quote = new QuoteRequest([
            'code' => 'YC-2026-0001',
            'buyer_id' => $this->buyer->id,
            'type' => 'open',
            'category_id' => $this->logo->id,
            'title' => 'Đặt 5.000 cốc in logo',
            'description' => 'Cốc sứ trắng 300ml',
            'quantity' => 5000,
            'unit' => 'chiếc',
            'budget_per_unit' => 25000,
            'needed_by' => '2026-12-31',
            'bidding_deadline' => '2026-12-15 17:00:00',
            'delivery_address' => '144 Xuân Thủy, Cầu Giấy, Hà Nội',
            'contact_phone' => '0912345678',
            ...$overrides,
        ]);
        $quote->status = QuoteRequest::STATUS_SENT;
        $quote->sent_at = now();
        $quote->save();
        $quote->invitedWorkshops()->attach(collect($workshops)->pluck('id'));

        return $quote;
    }

    private function forceStatus(QuoteRequest $quote, string $status): void
    {
        // Chỉ dùng trong test để dựng tình huống; code thật đổi status qua QuoteStateMachine
        $quote->refresh();
        $quote->status = $status;
        $quote->save();
    }

    /** @param array<string, mixed> $overrides @return array<string, mixed> */
    private function bidData(array $overrides = []): array
    {
        return [
            'unit_price' => 25000,
            'quantity_offered' => 3000,
            'delivery_date' => '2026-12-20',
            'note' => 'Giao sớm 1 tuần, miễn phí in logo',
            ...$overrides,
        ];
    }
}
