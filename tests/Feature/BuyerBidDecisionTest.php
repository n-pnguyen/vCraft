<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Bid;
use App\Models\Category;
use App\Models\ProductionLot;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// S2-3: so sánh, chốt chào giá nhiều hộ, hộ xác nhận + chọn lô, người mua xác nhận đã nhận
// (B05, G06, T03, T04 – TC17–TC22)
class BuyerBidDecisionTest extends TestCase
{
    use RefreshDatabase;

    private Category $logo;

    private User $buyer;

    private Workshop $ly;

    private Workshop $xoan;

    private Workshop $other;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-09 10:00:00');
        $this->logo = Category::create(['name' => 'Quà tặng in logo', 'slug' => 'qua-tang-in-logo']);
        $this->buyer = User::factory()->create(['role' => 'buyer', 'status' => 'active']);
        $this->ly = $this->workshop('xuong-gom-ong-ly');
        $this->xoan = $this->workshop('lo-gom-co-ba-xoan');
        $this->other = $this->workshop('ho-phu-1');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ---- Bảng so sánh (B05, TC17) ----

    public function test_bids_json_matches_docs_format_and_hides_withdrawn(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly, ['note' => 'Giao sớm 1 tuần, miễn phí in logo']);
        $this->bid($quote, $this->xoan, ['unit_price' => 30000, 'quantity_offered' => 2000, 'delivery_date' => '2027-01-05']);
        $this->bid($quote, $this->other, ['status' => Bid::STATUS_WITHDRAWN]);

        $this->actingAs($this->buyer)->getJson(route('ajax.quotes.bids', $quote))
            ->assertOk()
            ->assertExactJson([
                'status' => 'bidding',
                'quantity' => 5000,
                'needed_by' => '2026-12-31',
                'data' => [
                    [
                        'id' => $ly->id,
                        'workshop' => ['name' => 'Xưởng xuong-gom-ong-ly', 'url' => '/ho-san-xuat/xuong-gom-ong-ly'],
                        'unit_price' => 25000,
                        'quantity_offered' => 3000,
                        'total_price' => 75000000,
                        'delivery_date' => '2026-12-20',
                        'on_time' => true,
                        'note' => 'Giao sớm 1 tuần, miễn phí in logo',
                        'status' => 'submitted',
                    ],
                    [
                        'id' => $ly->id + 1,
                        'workshop' => ['name' => 'Xưởng lo-gom-co-ba-xoan', 'url' => '/ho-san-xuat/lo-gom-co-ba-xoan'],
                        'unit_price' => 30000,
                        'quantity_offered' => 2000,
                        'total_price' => 60000000,
                        'delivery_date' => '2027-01-05',
                        'on_time' => false,
                        'note' => 'Chào giá mẫu',
                        'status' => 'submitted',
                    ],
                ],
            ]);
    }

    public function test_compare_page_and_json_are_owner_only(): void
    {
        $quote = $this->biddingQuote();
        $this->bid($quote, $this->ly);
        $stranger = User::factory()->create(['role' => 'buyer', 'status' => 'active']);

        $this->actingAs($this->buyer)->get(route('buyer.quotes.show', $quote))
            ->assertOk()
            ->assertSee('So sánh chào giá')
            ->assertSee('data-bids-url', false)
            ->assertSee('Xưởng xuong-gom-ong-ly');

        $this->actingAs($stranger)->getJson(route('ajax.quotes.bids', $quote))->assertForbidden();
        $this->actingAs($stranger)->postJson(route('buyer.quotes.accept', $quote), ['allocations' => []])->assertForbidden();
        $this->actingAs($this->ly->user)->getJson(route('ajax.quotes.bids', $quote))->assertForbidden();
    }

    // ---- Chốt (TC18–TC20) ----

    public function test_accept_two_bids_rejects_other_submitted_and_keeps_withdrawn(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly);
        $xoan = $this->bid($quote, $this->xoan, ['quantity_offered' => 2000]);
        $other = $this->bid($quote, $this->other, ['quantity_offered' => 2000]);
        $withdrawn = $this->bid($quote, $this->workshop('ho-phu-2'), ['status' => Bid::STATUS_WITHDRAWN]);

        $this->actingAs($this->buyer)
            ->postJson(route('buyer.quotes.accept', $quote), ['allocations' => [
                ['bid_id' => $ly->id, 'allocated_quantity' => 3000],
                ['bid_id' => $xoan->id, 'allocated_quantity' => '2000'],
            ]])
            ->assertOk()
            ->assertJson(['status' => 'accepted', 'redirect' => route('buyer.quotes.show', $quote)]);

        $quote->refresh();
        $this->assertSame(QuoteRequest::STATUS_ACCEPTED, $quote->status);
        $this->assertNotNull($quote->accepted_at);
        $this->assertSame([Bid::STATUS_ACCEPTED, 3000], [$ly->fresh()->status, $ly->fresh()->allocated_quantity]);
        $this->assertSame([Bid::STATUS_ACCEPTED, 2000], [$xoan->fresh()->status, $xoan->fresh()->allocated_quantity]);
        $this->assertSame(Bid::STATUS_REJECTED, $other->fresh()->status);
        $this->assertNull($other->fresh()->allocated_quantity);
        $this->assertSame(Bid::STATUS_WITHDRAWN, $withdrawn->fresh()->status);

        $this->assertSame(2, ActivityLog::where('action', 'bid_accepted')->count());
        $this->assertDatabaseHas('quote_status_logs', [
            'quote_request_id' => $quote->id, 'from_status' => 'bidding', 'to_status' => 'accepted', 'actor_id' => $this->buyer->id,
        ]);
    }

    public function test_accept_form_skips_empty_rows_and_redirects(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly, ['quantity_offered' => 5000]);
        $xoan = $this->bid($quote, $this->xoan);

        $this->actingAs($this->buyer)
            ->post(route('buyer.quotes.accept', $quote), ['allocations' => [
                ['bid_id' => $ly->id, 'allocated_quantity' => '5000'],
                ['bid_id' => $xoan->id, 'allocated_quantity' => ''],
            ]])
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHas('success');

        $this->assertSame(Bid::STATUS_REJECTED, $xoan->fresh()->status);
    }

    public function test_total_not_equal_quantity_returns_422_and_changes_nothing(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly);

        $this->actingAs($this->buyer)
            ->postJson(route('buyer.quotes.accept', $quote), ['allocations' => [
                ['bid_id' => $ly->id, 'allocated_quantity' => 3000],
                ['bid_id' => $this->bid($quote, $this->xoan)->id, 'allocated_quantity' => 1000],
            ]])
            ->assertStatus(422)
            ->assertJsonValidationErrors('allocations');

        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->fresh()->status);
        $this->assertSame(Bid::STATUS_SUBMITTED, $ly->fresh()->status);
    }

    public function test_bid_of_another_quote_or_duplicate_returns_422(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly, ['quantity_offered' => 2500]);
        $foreign = $this->bid($this->biddingQuote(['code' => 'YC-2026-0002']), $this->xoan, ['quantity_offered' => 2500]);

        $this->actingAs($this->buyer)
            ->postJson(route('buyer.quotes.accept', $quote), ['allocations' => [
                ['bid_id' => $ly->id, 'allocated_quantity' => 2500],
                ['bid_id' => $foreign->id, 'allocated_quantity' => 2500],
            ]])
            ->assertStatus(422)
            ->assertJsonValidationErrors('allocations.1.bid_id');

        $this->actingAs($this->buyer)
            ->postJson(route('buyer.quotes.accept', $quote), ['allocations' => [
                ['bid_id' => $ly->id, 'allocated_quantity' => 2500],
                ['bid_id' => $ly->id, 'allocated_quantity' => 2500],
            ]])
            ->assertStatus(422)
            ->assertJsonValidationErrors('allocations.0.bid_id');
    }

    public function test_allocation_above_quantity_offered_returns_422(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly);   // chào 3.000
        $xoan = $this->bid($quote, $this->xoan);

        $this->actingAs($this->buyer)
            ->postJson(route('buyer.quotes.accept', $quote), ['allocations' => [
                ['bid_id' => $ly->id, 'allocated_quantity' => 4000],
                ['bid_id' => $xoan->id, 'allocated_quantity' => 1000],
            ]])
            ->assertStatus(422)
            ->assertJsonValidationErrors('allocations.0.allocated_quantity');

        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->fresh()->status);
        $this->assertSame(1, $quote->statusLogs()->count());
    }

    public function test_withdrawn_bid_returns_409_for_json_and_302_for_form(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly, ['quantity_offered' => 5000]);
        // Hộ rút sau khi người mua mở trang so sánh
        $this->actingAs($this->ly->user)->delete(route('artisan.bids.destroy', $quote));
        $payload = ['allocations' => [['bid_id' => $ly->id, 'allocated_quantity' => 5000]]];

        $this->actingAs($this->buyer)->postJson(route('buyer.quotes.accept', $quote), $payload)
            ->assertStatus(409)
            ->assertJson(['code' => 'QUOTE_LOCKED']);

        $this->actingAs($this->buyer)
            ->from(route('buyer.quotes.show', $quote))
            ->post(route('buyer.quotes.accept', $quote), $payload)
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHasErrors('quote');

        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->fresh()->status);
        $this->assertSame(Bid::STATUS_WITHDRAWN, $ly->fresh()->status);
    }

    public function test_accept_twice_returns_409_without_double_write(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly);
        $xoan = $this->bid($quote, $this->xoan, ['quantity_offered' => 2000]);
        $payload = ['allocations' => [
            ['bid_id' => $ly->id, 'allocated_quantity' => 3000],
            ['bid_id' => $xoan->id, 'allocated_quantity' => 2000],
        ]];

        $this->actingAs($this->buyer)->postJson(route('buyer.quotes.accept', $quote), $payload)->assertOk();
        $this->actingAs($this->buyer)->postJson(route('buyer.quotes.accept', $quote), $payload)
            ->assertStatus(409)
            ->assertJson(['code' => 'QUOTE_LOCKED']);

        $this->assertSame(1, $quote->statusLogs()->where('to_status', 'accepted')->count());
        $this->assertSame(2, ActivityLog::where('action', 'bid_accepted')->count());
    }

    public function test_artisan_cannot_change_bid_after_accept(): void
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly, ['quantity_offered' => 5000]);
        $this->accept($quote, [$ly->id => 5000]);

        $this->actingAs($this->ly->user)
            ->from(route('artisan.quotes.show', $quote))
            ->put(route('artisan.bids.update', $quote), ['unit_price' => 1000, 'quantity_offered' => 5000, 'delivery_date' => '2026-12-20', 'note' => 'Sửa'])
            ->assertRedirect(route('artisan.quotes.show', $quote))
            ->assertSessionHasErrors(['quote' => "Yêu cầu {$quote->code} đã chốt, không thể thay đổi chào giá."]);

        $this->actingAs($this->ly->user)
            ->putJson(route('artisan.bids.update', $quote), ['unit_price' => 1000, 'quantity_offered' => 5000, 'delivery_date' => '2026-12-20', 'note' => 'Sửa'])
            ->assertStatus(409);

        $this->assertSame(25000, $ly->fresh()->unit_price);
    }

    // ---- Hộ xác nhận + người mua xác nhận đã nhận (TC22) ----

    public function test_full_flow_draft_to_delivered_has_six_timeline_entries(): void
    {
        $this->actingAs($this->buyer)->post(route('buyer.quotes.store'), [
            'category_id' => $this->logo->id,
            'title' => 'Đặt 5.000 cốc in logo',
            'description' => 'Cốc sứ trắng 300ml',
            'quantity' => 5000,
            'unit' => 'chiếc',
            'needed_by' => '2026-12-31',
            'bidding_deadline' => '2026-12-15T17:00',
            'delivery_address' => '144 Xuân Thủy, Cầu Giấy, Hà Nội',
            'contact_phone' => '0912345678',
        ]);
        $quote = QuoteRequest::query()->sole();
        $this->actingAs($this->buyer)->patch(route('buyer.quotes.send', $quote));

        foreach ([$this->ly, $this->xoan] as $workshop) {
            $this->actingAs($workshop->user)->post(route('artisan.bids.store', $quote), [
                'unit_price' => 25000, 'quantity_offered' => 3000, 'delivery_date' => '2026-12-20', 'note' => 'Nhận làm',
            ])->assertRedirect();
        }
        [$lyBid, $xoanBid] = [$this->ly->bids()->sole(), $this->xoan->bids()->sole()];
        $this->accept($quote, [$lyBid->id => 3000, $xoanBid->id => 2000]);

        $lyLot = ProductionLot::factory()->for($this->ly)->create(['is_public' => true]);
        $xoanLot = ProductionLot::factory()->for($this->xoan)->create(['is_public' => false]);

        $this->actingAs($this->ly->user)->get(route('artisan.quotes.show', $quote))
            ->assertOk()
            ->assertSee('Nhận đơn, bắt đầu sản xuất')
            ->assertSee($lyLot->code);

        $this->actingAs($this->ly->user)
            ->patch(route('artisan.bids.confirm', $lyBid), ['production_lot_id' => $lyLot->id])
            ->assertRedirect(route('artisan.quotes.show', $quote));
        $this->assertSame(QuoteRequest::STATUS_ACCEPTED, $quote->fresh()->status);

        $this->actingAs($this->xoan->user)
            ->patchJson(route('artisan.bids.confirm', $xoanBid), ['production_lot_id' => $xoanLot->id])
            ->assertOk()
            ->assertJsonPath('data.quote_status', 'in_production');
        $quote->refresh();
        $this->assertSame(QuoteRequest::STATUS_IN_PRODUCTION, $quote->status);
        $this->assertNotNull($quote->production_started_at);
        $this->assertDatabaseHas('quote_status_logs', ['to_status' => 'in_production', 'actor_id' => null]);

        $this->actingAs($this->buyer)->get(route('buyer.quotes.show', $quote))->assertSee('Đã nhận hàng');
        $this->actingAs($this->buyer)->patch(route('buyer.quotes.delivered', $quote))
            ->assertRedirect(route('buyer.quotes.show', $quote));
        $quote->refresh();
        $this->assertSame(QuoteRequest::STATUS_DELIVERED, $quote->status);
        $this->assertNotNull($quote->delivered_at);

        $this->assertSame(
            [null, 'draft', 'sent', 'bidding', 'accepted', 'in_production'],
            $quote->statusLogs()->orderBy('id')->pluck('from_status')->all(),
        );
        $this->assertSame(6, $quote->statusLogs()->count());

        // Chỉ lô công khai hiện QR; lô khác ghi "đang được cập nhật"
        $this->actingAs($this->buyer)->get(route('buyer.quotes.show', $quote))
            ->assertOk()
            ->assertSee("Mã QR truy xuất lô {$lyLot->code}")
            ->assertDontSee("Mã QR truy xuất lô {$xoanLot->code}")
            ->assertSee('Hành trình lô đang được cập nhật');
    }

    public function test_confirm_twice_returns_409_for_json_and_302_for_form(): void
    {
        [$quote, $lyBid] = $this->acceptedWithTwoBids();
        $lot = ProductionLot::factory()->for($this->ly)->create();

        $this->actingAs($this->ly->user)->patchJson(route('artisan.bids.confirm', $lyBid), ['production_lot_id' => $lot->id])->assertOk();
        $confirmedAt = $lyBid->fresh()->confirmed_at;
        Carbon::setTestNow('2026-12-09 11:00:00');

        $this->actingAs($this->ly->user)->patchJson(route('artisan.bids.confirm', $lyBid), ['production_lot_id' => $lot->id])
            ->assertStatus(409)
            ->assertJson(['code' => 'QUOTE_LOCKED']);
        $this->actingAs($this->ly->user)
            ->from(route('artisan.quotes.show', $quote))
            ->patch(route('artisan.bids.confirm', $lyBid), ['production_lot_id' => $lot->id])
            ->assertRedirect(route('artisan.quotes.show', $quote))
            ->assertSessionHasErrors('quote');

        $this->assertEquals($confirmedAt, $lyBid->fresh()->confirmed_at);
        $this->assertSame(QuoteRequest::STATUS_ACCEPTED, $quote->fresh()->status);
    }

    public function test_confirm_with_lot_of_other_workshop_or_hidden_lot_returns_422(): void
    {
        [, $lyBid] = $this->acceptedWithTwoBids();
        $foreignLot = ProductionLot::factory()->for($this->xoan)->create();
        $hiddenLot = ProductionLot::factory()->for($this->ly)->create(['hidden_by_admin' => true]);

        foreach ([$foreignLot, $hiddenLot] as $lot) {
            $this->actingAs($this->ly->user)
                ->patchJson(route('artisan.bids.confirm', $lyBid), ['production_lot_id' => $lot->id])
                ->assertStatus(422)
                ->assertJsonValidationErrors('production_lot_id');
        }

        $this->assertNull($lyBid->fresh()->confirmed_at);
    }

    public function test_not_selected_or_other_workshop_gets_403_on_confirm(): void
    {
        [$quote, $lyBid] = $this->acceptedWithTwoBids();
        $rejected = $quote->bids()->where('workshop_id', $this->other->id)->sole();
        $otherLot = ProductionLot::factory()->for($this->other)->create();
        $xoanLot = ProductionLot::factory()->for($this->xoan)->create();

        // Hộ không được chọn
        $this->actingAs($this->other->user)
            ->patchJson(route('artisan.bids.confirm', $rejected), ['production_lot_id' => $otherLot->id])
            ->assertForbidden();
        // Hộ được chọn nhưng xác nhận hộ chào giá của hộ khác
        $this->actingAs($this->xoan->user)
            ->patchJson(route('artisan.bids.confirm', $lyBid), ['production_lot_id' => $xoanLot->id])
            ->assertForbidden();

        $this->assertNull($lyBid->fresh()->confirmed_at);
    }

    public function test_delivered_in_wrong_status_returns_409(): void
    {
        [$quote] = $this->acceptedWithTwoBids();

        $this->actingAs($this->buyer)->patchJson(route('buyer.quotes.delivered', $quote))
            ->assertStatus(409)
            ->assertJson(['code' => 'QUOTE_LOCKED']);
        $this->actingAs($this->buyer)
            ->from(route('buyer.quotes.show', $quote))
            ->patch(route('buyer.quotes.delivered', $quote))
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHasErrors('quote');

        $this->assertSame(QuoteRequest::STATUS_ACCEPTED, $quote->fresh()->status);
        $this->assertNull($quote->fresh()->delivered_at);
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
     * Yêu cầu đang chào giá, mời cả 3 hộ; dựng thẳng dữ liệu (luồng đầy đủ ở test full_flow)
     *
     * @param  array<string, mixed>  $overrides
     */
    private function biddingQuote(array $overrides = []): QuoteRequest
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
            'needed_by' => '2026-12-31',
            'bidding_deadline' => '2026-12-15 17:00:00',
            'delivery_address' => '144 Xuân Thủy, Cầu Giấy, Hà Nội',
            'contact_phone' => '0912345678',
            ...$overrides,
        ]);
        // Chỉ dùng trong test để dựng tình huống; code thật đổi status qua QuoteStateMachine
        $quote->status = QuoteRequest::STATUS_BIDDING;
        $quote->sent_at = now();
        $quote->save();
        $quote->statusLogs()->create(['from_status' => 'sent', 'to_status' => 'bidding']);
        $quote->invitedWorkshops()->attach([$this->ly->id, $this->xoan->id, $this->other->id]);

        return $quote;
    }

    /** @param array<string, mixed> $overrides */
    private function bid(QuoteRequest $quote, Workshop $workshop, array $overrides = []): Bid
    {
        $data = [
            'unit_price' => 25000,
            'quantity_offered' => 3000,
            'delivery_date' => '2026-12-20',
            'note' => 'Chào giá mẫu',
            'status' => Bid::STATUS_SUBMITTED,
            ...$overrides,
        ];
        $data['total_price'] = $data['unit_price'] * $data['quantity_offered'];

        return Bid::create(['quote_request_id' => $quote->id, 'workshop_id' => $workshop->id, ...$data]);
    }

    /** @param array<int, int> $allocations bid_id → số lượng */
    private function accept(QuoteRequest $quote, array $allocations): void
    {
        $rows = collect($allocations)->map(fn ($qty, $id) => ['bid_id' => $id, 'allocated_quantity' => $qty])->values()->all();
        $this->actingAs($this->buyer)->postJson(route('buyer.quotes.accept', $quote), ['allocations' => $rows])->assertOk();
    }

    /** Ông Lý 3.000 + Bà Xoan 2.000 được chọn, hộ phụ bị từ chối @return array{QuoteRequest, Bid, Bid} */
    private function acceptedWithTwoBids(): array
    {
        $quote = $this->biddingQuote();
        $ly = $this->bid($quote, $this->ly);
        $xoan = $this->bid($quote, $this->xoan, ['quantity_offered' => 2000]);
        $this->bid($quote, $this->other);
        $this->accept($quote, [$ly->id => 3000, $xoan->id => 2000]);

        return [$quote, $ly, $xoan];
    }
}
