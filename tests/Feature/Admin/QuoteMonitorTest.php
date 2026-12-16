<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Bid;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// S2-4 (C05, G06, T04): giám sát báo giá, mời thêm hộ, hủy yêu cầu vi phạm (TC24, D26)
class QuoteMonitorTest extends TestCase
{
    use RefreshDatabase;

    private Category $logo;

    private User $admin;

    private User $buyer;

    private Workshop $ly;

    private Workshop $xoan;

    private Workshop $newcomer;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-12 10:00:00');
        $this->logo = Category::create(['name' => 'Quà tặng in logo', 'slug' => 'qua-tang-in-logo']);
        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->buyer = User::factory()->create(['role' => 'buyer', 'status' => 'active']);
        $this->ly = $this->workshop('xuong-gom-ong-ly');
        $this->xoan = $this->workshop('lo-gom-co-ba-xoan');
        $this->newcomer = $this->workshop('ho-phu-moi', withCategory: false);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ---- Danh sách ----

    public function test_index_hides_drafts_and_filters(): void
    {
        $this->quote(QuoteRequest::STATUS_DRAFT, ['code' => 'YC-2026-0001', 'title' => 'Yêu cầu nháp riêng']);
        $this->quote(QuoteRequest::STATUS_BIDDING, ['code' => 'YC-2026-0002', 'title' => 'Đơn 5.000 cốc logo']);
        $this->quote(QuoteRequest::STATUS_DELIVERED, ['code' => 'YC-2026-0003', 'title' => 'Đơn bát đã giao']);

        $this->actingAs($this->admin)->get(route('admin.quotes.index'))
            ->assertOk()
            ->assertSee('Đơn 5.000 cốc logo')
            ->assertSee('Đơn bát đã giao')
            ->assertDontSee('Yêu cầu nháp riêng');

        // ?trang-thai=draft bị bỏ qua, vẫn không lộ nháp
        $this->actingAs($this->admin)->get(route('admin.quotes.index', ['trang-thai' => 'draft']))
            ->assertDontSee('Yêu cầu nháp riêng');

        $this->actingAs($this->admin)->get(route('admin.quotes.index', ['trang-thai' => 'delivered']))
            ->assertSee('Đơn bát đã giao')
            ->assertDontSee('Đơn 5.000 cốc logo');
    }

    public function test_non_admin_gets_403(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_BIDDING);

        $this->actingAs($this->buyer)->get(route('admin.quotes.index'))->assertForbidden();
        $this->actingAs($this->buyer)->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->newcomer->id]])
            ->assertForbidden();
        $this->actingAs($this->ly->user)->patchJson(route('admin.quotes.cancel', $quote), ['reason' => 'x'])
            ->assertForbidden();
        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->fresh()->status);
    }

    // ---- Mời thêm hộ (C05, TC24) ----

    public function test_invited_workshop_sees_quote_and_can_bid(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_BIDDING);

        $this->actingAs($this->admin)
            ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->newcomer->id]])
            ->assertOk()
            ->assertJsonPath('invited.0.id', $this->newcomer->id);

        $this->assertDatabaseHas('quote_invitations', [
            'quote_request_id' => $quote->id, 'workshop_id' => $this->newcomer->id, 'invited_by' => $this->admin->id,
        ]);
        $this->assertSame(QuoteRequest::STATUS_BIDDING, $quote->fresh()->status);   // không đổi trạng thái
        $log = ActivityLog::where('action', 'workshop_invited')->sole();
        $this->assertSame([$this->newcomer->id], $log->meta['workshop_ids']);

        // Hộ mới thấy yêu cầu và gửi chào giá được
        $this->actingAs($this->newcomer->user)->get(route('artisan.quotes.show', $quote))->assertOk();
        $this->actingAs($this->newcomer->user)->post(route('artisan.bids.store', $quote), [
            'unit_price' => 24000, 'quantity_offered' => 2000, 'delivery_date' => '2026-12-20', 'note' => 'Nhận làm 2.000',
        ])->assertSessionHasNoErrors();
        $this->assertSame(1, Bid::where('workshop_id', $this->newcomer->id)->count());
    }

    public function test_already_invited_workshops_are_skipped_without_error(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_SENT);

        // ly đã được mời sẵn: bỏ qua, chỉ mời newcomer
        $this->actingAs($this->admin)
            ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->ly->id, $this->newcomer->id]])
            ->assertOk()
            ->assertJsonCount(1, 'invited');

        // Chỉ chọn hộ đã mời → 422, không lỗi 500 do unique
        $this->actingAs($this->admin)
            ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->ly->id]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('workshop_ids');

        $this->assertSame(3, $quote->invitedWorkshops()->count());
    }

    public function test_inactive_workshop_is_not_invited(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_BIDDING);
        $this->newcomer->user->update(['status' => User::STATUS_LOCKED]);

        $this->actingAs($this->admin)
            ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->newcomer->id]])
            ->assertUnprocessable();

        $this->assertDatabaseMissing('quote_invitations', ['workshop_id' => $this->newcomer->id]);
    }

    public function test_direct_quote_cannot_invite_409_json_and_302_form(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_SENT, ['type' => 'direct', 'target_workshop_id' => $this->ly->id]);

        $this->actingAs($this->admin)
            ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->newcomer->id]])
            ->assertStatus(409)
            ->assertJsonPath('code', 'QUOTE_LOCKED');

        $this->actingAs($this->admin)
            ->from(route('admin.quotes.index'))
            ->post(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->newcomer->id]])
            ->assertRedirect(route('admin.quotes.index'))
            ->assertSessionHasErrors('quote');

        $this->assertDatabaseMissing('quote_invitations', ['workshop_id' => $this->newcomer->id]);
    }

    public function test_cannot_invite_after_accepted_or_after_deadline(): void
    {
        $accepted = $this->quote(QuoteRequest::STATUS_ACCEPTED, ['code' => 'YC-2026-0001']);
        $late = $this->quote(QuoteRequest::STATUS_BIDDING, ['code' => 'YC-2026-0002', 'bidding_deadline' => '2026-12-11 17:00:00']);

        foreach ([$accepted, $late] as $quote) {
            $this->actingAs($this->admin)
                ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => [$this->newcomer->id]])
                ->assertStatus(409);
        }

        $this->assertDatabaseMissing('quote_invitations', ['workshop_id' => $this->newcomer->id]);
    }

    public function test_invite_requires_workshop_ids(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_BIDDING);

        $this->actingAs($this->admin)
            ->postJson(route('admin.quotes.invite', $quote), ['workshop_ids' => []])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['workshop_ids' => 'Vui lòng chọn ít nhất một hộ.']);
    }

    // ---- Hủy (C05, qua QuoteStateMachine::cancel) ----

    public function test_admin_cancels_bidding_quote_and_open_bids_are_rejected(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_BIDDING);
        $open = $this->bid($quote, $this->ly);
        $withdrawn = $this->bid($quote, $this->xoan, Bid::STATUS_WITHDRAWN);

        $this->actingAs($this->admin)
            ->patchJson(route('admin.quotes.cancel', $quote), ['reason' => 'Nội dung vi phạm quy định làng nghề'])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled')
            ->assertJsonPath('status_label', 'Đã hủy');

        $quote->refresh();
        $this->assertSame(QuoteRequest::STATUS_CANCELLED, $quote->status);
        $this->assertNotNull($quote->cancelled_at);
        $this->assertSame('Nội dung vi phạm quy định làng nghề', $quote->cancel_reason);
        $this->assertSame(Bid::STATUS_REJECTED, $open->fresh()->status);
        $this->assertSame(Bid::STATUS_WITHDRAWN, $withdrawn->fresh()->status);
        $this->assertDatabaseHas('quote_status_logs', [
            'quote_request_id' => $quote->id, 'from_status' => 'bidding', 'to_status' => 'cancelled',
            'actor_id' => $this->admin->id, 'note' => 'Nội dung vi phạm quy định làng nghề',
        ]);
        $this->assertSame(1, ActivityLog::where('action', 'quote_status_changed')->count());
    }

    public function test_admin_cannot_cancel_draft_or_accepted(): void
    {
        $draft = $this->quote(QuoteRequest::STATUS_DRAFT, ['code' => 'YC-2026-0001']);
        $accepted = $this->quote(QuoteRequest::STATUS_ACCEPTED, ['code' => 'YC-2026-0002']);

        foreach ([$draft, $accepted] as $quote) {
            $this->actingAs($this->admin)
                ->patchJson(route('admin.quotes.cancel', $quote), ['reason' => 'Thử hủy'])
                ->assertStatus(409)
                ->assertJsonPath('code', 'QUOTE_LOCKED');
        }

        $this->assertSame(QuoteRequest::STATUS_DRAFT, $draft->fresh()->status);
        $this->assertSame(QuoteRequest::STATUS_ACCEPTED, $accepted->fresh()->status);
    }

    public function test_cancel_requires_reason(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_SENT);

        $this->actingAs($this->admin)
            ->patchJson(route('admin.quotes.cancel', $quote), ['reason' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['reason' => 'Vui lòng nhập lý do hủy.']);

        $this->assertSame(QuoteRequest::STATUS_SENT, $quote->fresh()->status);
    }

    public function test_cancel_by_form_redirects_back(): void
    {
        $quote = $this->quote(QuoteRequest::STATUS_SENT);

        $this->actingAs($this->admin)
            ->from(route('admin.quotes.index'))
            ->patch(route('admin.quotes.cancel', $quote), ['reason' => 'Trùng yêu cầu khác'])
            ->assertRedirect(route('admin.quotes.index'))
            ->assertSessionHas('status');

        $this->assertSame(QuoteRequest::STATUS_CANCELLED, $quote->fresh()->status);
    }

    // ---- Dữ liệu mẫu ----

    private function workshop(string $slug, bool $withCategory = true): Workshop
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
        if ($withCategory) {
            $workshop->categories()->attach($this->logo->id);
        }

        return $workshop;
    }

    /** Dựng thẳng yêu cầu ở trạng thái cần thử; mời sẵn ly + xoan (trừ nháp) */
    private function quote(string $status, array $overrides = []): QuoteRequest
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
        $quote->status = $status;
        $quote->save();

        if ($status !== QuoteRequest::STATUS_DRAFT) {
            $quote->invitedWorkshops()->attach([$this->ly->id, $this->xoan->id]);
        }

        return $quote;
    }

    private function bid(QuoteRequest $quote, Workshop $workshop, string $status = Bid::STATUS_SUBMITTED): Bid
    {
        return Bid::create([
            'quote_request_id' => $quote->id,
            'workshop_id' => $workshop->id,
            'unit_price' => 25000,
            'quantity_offered' => 3000,
            'total_price' => 75000000,
            'delivery_date' => '2026-12-20',
            'note' => 'Chào giá mẫu',
            'status' => $status,
        ]);
    }
}
