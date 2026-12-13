<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// S2-1: tạo / sửa / gửi / hủy yêu cầu báo giá (B03, B04, T03, T04, D12, D13)
class BuyerQuoteRequestTest extends TestCase
{
    use RefreshDatabase;

    private Category $logo;
    private Category $vase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-08 10:00:00');
        $this->logo = Category::create(['name' => 'Quà tặng in logo', 'slug' => 'qua-tang-in-logo']);
        $this->vase = Category::create(['name' => 'Bình lọ', 'slug' => 'binh-lo']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ---- Tạo nháp (D13) ----

    public function test_store_creates_draft_with_code_and_initial_log(): void
    {
        $buyer = $this->buyer();

        $this->actingAs($buyer)->post(route('buyer.quotes.store'), $this->quoteData())
            ->assertRedirect();

        $quote = QuoteRequest::query()->sole();
        $this->assertSame('YC-2026-0001', $quote->code);
        $this->assertSame(QuoteRequest::STATUS_DRAFT, $quote->status);
        $this->assertSame(QuoteRequest::TYPE_OPEN, $quote->type);
        $this->assertNull($quote->target_workshop_id);
        $this->assertSame('0912345678', $quote->contact_phone);
        $this->assertDatabaseHas('quote_status_logs', [
            'quote_request_id' => $quote->id, 'from_status' => null, 'to_status' => 'draft', 'actor_id' => $buyer->id,
        ]);
        $this->assertTrue(ActivityLog::where('action', 'quote_status_changed')->where('subject_id', $quote->id)->exists());
    }

    public function test_store_rejects_deadline_after_needed_by(): void
    {
        $this->actingAs($this->buyer())->post(route('buyer.quotes.store'), [
            ...$this->quoteData(),
            'bidding_deadline' => '2026-12-31T10:00',
            'needed_by' => '2026-12-20',
        ])->assertSessionHasErrors('bidding_deadline');

        $this->assertSame(0, QuoteRequest::count());
    }

    // ---- B04: ?ho={slug} ----

    public function test_create_with_ho_shows_direct_form_and_store_saves_target(): void
    {
        $buyer = $this->buyer();
        $xoan = $this->workshop('ba-xoan', [$this->vase]);

        $this->actingAs($buyer)->get(route('buyer.quotes.create', ['ho' => 'ba-xoan']))
            ->assertOk()
            ->assertSee('Đặt hàng trực tiếp với', false)
            ->assertSee('name="ho" value="ba-xoan"', false);

        $this->actingAs($buyer)->post(route('buyer.quotes.store'), [...$this->quoteData(), 'ho' => 'ba-xoan'])
            ->assertRedirect();

        $quote = QuoteRequest::query()->sole();
        $this->assertSame(QuoteRequest::TYPE_DIRECT, $quote->type);
        $this->assertSame($xoan->id, $quote->target_workshop_id);
    }

    public function test_create_with_inactive_or_unknown_workshop_returns_404(): void
    {
        $buyer = $this->buyer();
        $this->workshop('chua-duyet', [$this->vase], approved: false);
        $this->workshop('bi-khoa', [$this->vase], userStatus: User::STATUS_LOCKED);

        foreach (['chua-duyet', 'bi-khoa', 'khong-ton-tai'] as $slug) {
            $this->actingAs($buyer)->get(route('buyer.quotes.create', ['ho' => $slug]))->assertNotFound();
            $this->actingAs($buyer)->post(route('buyer.quotes.store'), [...$this->quoteData(), 'ho' => $slug])
                ->assertNotFound();
        }
        $this->assertSame(0, QuoteRequest::count());
    }

    public function test_guest_is_sent_to_login_and_back_with_ho_kept(): void
    {
        $this->buyer('buyer@vcraft.test');
        $this->workshop('ba-xoan', [$this->vase]);
        $url = route('buyer.quotes.create', ['ho' => 'ba-xoan']);

        $this->get($url)->assertRedirect(route('login'));
        $this->post(route('login.store'), ['email' => 'buyer@vcraft.test', 'password' => 'password'])
            ->assertRedirect($url);
    }

    public function test_artisan_cannot_open_buyer_quote_area(): void
    {
        $artisan = User::factory()->create(['role' => 'artisan', 'status' => 'active']);

        $this->actingAs($artisan)->get(route('buyer.quotes.create'))->assertForbidden();
    }

    // ---- Gửi draft → sent (B03, B04, T03) ----

    public function test_send_open_invites_only_active_workshops_with_same_category(): void
    {
        $buyer = $this->buyer();
        $match = $this->workshop('hop-1', [$this->logo, $this->vase]);
        $match2 = $this->workshop('hop-2', [$this->logo]);
        $this->workshop('khac-danh-muc', [$this->vase]);
        $this->workshop('chua-duyet', [$this->logo], approved: false);
        $this->workshop('bi-khoa', [$this->logo], userStatus: User::STATUS_LOCKED);
        $quote = $this->draft($buyer);

        $this->actingAs($buyer)->patch(route('buyer.quotes.send', $quote))
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHasNoErrors();

        $quote->refresh();
        $this->assertSame(QuoteRequest::STATUS_SENT, $quote->status);
        $this->assertNotNull($quote->sent_at);
        $this->assertEqualsCanonicalizing([$match->id, $match2->id], $quote->invitedWorkshops()->pluck('workshops.id')->all());
        $this->assertDatabaseHas('quote_invitations', ['quote_request_id' => $quote->id, 'invited_by' => null]);
        $this->assertDatabaseHas('quote_status_logs', ['quote_request_id' => $quote->id, 'from_status' => 'draft', 'to_status' => 'sent']);
    }

    public function test_send_direct_invites_only_target(): void
    {
        $buyer = $this->buyer();
        $xoan = $this->workshop('ba-xoan', [$this->vase]);
        $this->workshop('hop-1', [$this->logo]);
        $quote = $this->draft($buyer, ['type' => 'direct', 'target_workshop_id' => $xoan->id]);

        $this->actingAs($buyer)->patch(route('buyer.quotes.send', $quote))->assertSessionHasNoErrors();

        $this->assertSame([$xoan->id], $quote->invitedWorkshops()->pluck('workshops.id')->all());
    }

    public function test_send_without_matching_workshop_keeps_draft(): void
    {
        $buyer = $this->buyer();
        $this->workshop('khac-danh-muc', [$this->vase]);
        $quote = $this->draft($buyer);

        $this->actingAs($buyer)->from(route('buyer.quotes.show', $quote))
            ->patch(route('buyer.quotes.send', $quote))
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHasErrors('quote');

        $this->assertSame(QuoteRequest::STATUS_DRAFT, $quote->fresh()->status);
        $this->assertSame(0, $quote->invitedWorkshops()->count());
        $this->assertSame(1, $quote->statusLogs()->count());
    }

    public function test_send_after_bidding_deadline_keeps_draft(): void
    {
        $buyer = $this->buyer();
        $this->workshop('hop-1', [$this->logo]);
        $quote = $this->draft($buyer);
        Carbon::setTestNow('2026-12-16 10:00:00');

        $this->actingAs($buyer)->patch(route('buyer.quotes.send', $quote))->assertSessionHasErrors('quote');

        $this->assertSame(QuoteRequest::STATUS_DRAFT, $quote->fresh()->status);
    }

    public function test_after_send_edit_is_hidden_and_blocked_on_server(): void
    {
        $buyer = $this->buyer();
        $this->workshop('hop-1', [$this->logo]);
        $quote = $this->draft($buyer);
        $this->actingAs($buyer)->patch(route('buyer.quotes.send', $quote));

        // Giao diện: không còn nút Sửa / Gửi
        $this->actingAs($buyer)->get(route('buyer.quotes.show', $quote))
            ->assertOk()
            ->assertDontSee(route('buyer.quotes.edit', $quote))
            ->assertDontSee(route('buyer.quotes.send', $quote));

        // Server: form → 302 kèm lỗi, JSON → 409 (D13)
        $this->actingAs($buyer)->from(route('buyer.quotes.show', $quote))
            ->put(route('buyer.quotes.update', $quote), [...$this->quoteData(), 'title' => 'Sửa lén'])
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHasErrors('quote');
        $this->actingAs($buyer)->putJson(route('buyer.quotes.update', $quote), [...$this->quoteData(), 'title' => 'Sửa lén'])
            ->assertStatus(409)
            ->assertJsonPath('code', 'QUOTE_LOCKED');
        $this->actingAs($buyer)->deleteJson(route('buyer.quotes.destroy', $quote))->assertStatus(409);
        $this->actingAs($buyer)->patchJson(route('buyer.quotes.send', $quote))->assertStatus(409);

        $this->assertSame('Đặt 5.000 cốc in logo', $quote->fresh()->title);
        $this->assertSame(1, $quote->statusLogs()->where('to_status', 'sent')->count());
    }

    public function test_draft_can_be_updated_and_deleted(): void
    {
        $buyer = $this->buyer();
        $quote = $this->draft($buyer);

        $this->actingAs($buyer)->put(route('buyer.quotes.update', $quote), [...$this->quoteData(), 'title' => 'Tiêu đề mới'])
            ->assertRedirect(route('buyer.quotes.show', $quote));
        $this->assertSame('Tiêu đề mới', $quote->fresh()->title);

        $this->actingAs($buyer)->delete(route('buyer.quotes.destroy', $quote))->assertRedirect(route('buyer.quotes.index'));
        $this->assertDatabaseMissing('quote_requests', ['id' => $quote->id]);
        $this->assertDatabaseMissing('quote_status_logs', ['quote_request_id' => $quote->id]);
    }

    // ---- Hủy (T03) ----

    public function test_cancel_from_draft_and_sent_records_reason_in_timeline(): void
    {
        $buyer = $this->buyer();
        $this->workshop('hop-1', [$this->logo]);
        $draft = $this->draft($buyer);
        $sent = $this->draft($buyer, ['code' => 'YC-2026-0002']);
        $this->actingAs($buyer)->patch(route('buyer.quotes.send', $sent));

        foreach ([$draft, $sent] as $quote) {
            $this->actingAs($buyer)->patch(route('buyer.quotes.cancel', $quote), ['reason' => 'Đổi kế hoạch'])
                ->assertRedirect(route('buyer.quotes.show', $quote));

            $quote->refresh();
            $this->assertSame(QuoteRequest::STATUS_CANCELLED, $quote->status);
            $this->assertSame('Đổi kế hoạch', $quote->cancel_reason);
            $this->assertNotNull($quote->cancelled_at);
            $this->assertDatabaseHas('quote_status_logs', [
                'quote_request_id' => $quote->id, 'to_status' => 'cancelled', 'note' => 'Đổi kế hoạch', 'actor_id' => $buyer->id,
            ]);
        }

        $this->actingAs($buyer)->get(route('buyer.quotes.show', $sent))
            ->assertSee('Đổi kế hoạch')
            ->assertDontSee(route('buyer.quotes.cancel', $sent));
    }

    public function test_cancel_twice_returns_302_for_form_and_409_for_json(): void
    {
        $buyer = $this->buyer();
        $quote = $this->draft($buyer);
        $this->actingAs($buyer)->patch(route('buyer.quotes.cancel', $quote), ['reason' => 'Lần 1']);

        $this->actingAs($buyer)->from(route('buyer.quotes.show', $quote))
            ->patch(route('buyer.quotes.cancel', $quote), ['reason' => 'Lần 2'])
            ->assertRedirect(route('buyer.quotes.show', $quote))
            ->assertSessionHasErrors('quote');
        $this->actingAs($buyer)->patchJson(route('buyer.quotes.cancel', $quote), ['reason' => 'Lần 3'])
            ->assertStatus(409)
            ->assertJsonPath('code', 'QUOTE_LOCKED');

        $this->assertSame(1, $quote->statusLogs()->where('to_status', 'cancelled')->count());
        $this->assertSame('Lần 1', $quote->fresh()->cancel_reason);
    }

    public function test_cancel_requires_reason(): void
    {
        $buyer = $this->buyer();
        $quote = $this->draft($buyer);

        $this->actingAs($buyer)->patch(route('buyer.quotes.cancel', $quote), ['reason' => ''])
            ->assertSessionHasErrors('reason');
        $this->assertSame(QuoteRequest::STATUS_DRAFT, $quote->fresh()->status);
    }

    // ---- Quyền sở hữu ----

    public function test_other_buyer_gets_403(): void
    {
        $quote = $this->draft($this->buyer());
        $other = $this->buyer('khac@vcraft.test');

        $this->actingAs($other)->get(route('buyer.quotes.show', $quote))->assertForbidden();
        $this->actingAs($other)->get(route('buyer.quotes.edit', $quote))->assertForbidden();
        $this->actingAs($other)->put(route('buyer.quotes.update', $quote), $this->quoteData())->assertForbidden();
        $this->actingAs($other)->delete(route('buyer.quotes.destroy', $quote))->assertForbidden();
        $this->actingAs($other)->patch(route('buyer.quotes.send', $quote))->assertForbidden();
        $this->actingAs($other)->patch(route('buyer.quotes.cancel', $quote), ['reason' => 'Phá'])->assertForbidden();

        $this->assertSame(QuoteRequest::STATUS_DRAFT, $quote->fresh()->status);
    }

    // ---- Hỗ trợ ----

    private function buyer(string $email = 'buyer@vcraft.test'): User
    {
        return User::factory()->create(['email' => $email, 'role' => 'buyer', 'status' => 'active']);
    }

    /** @param array<int, Category> $categories */
    private function workshop(string $slug, array $categories, bool $approved = true, string $userStatus = User::STATUS_ACTIVE): Workshop
    {
        $user = User::factory()->create(['role' => 'artisan', 'status' => $userStatus]);
        $workshop = Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng {$slug}",
            'slug' => $slug,
            'owner_name' => "Nghệ nhân {$slug}",
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu.',
            'family_history' => 'Lịch sử.',
            'address' => 'Bát Tràng, Hà Nội',
            'approved_at' => $approved ? now() : null,
        ]);
        $workshop->categories()->attach(collect($categories)->pluck('id'));

        return $workshop;
    }

    /** @return array<string, mixed> */
    private function quoteData(): array
    {
        return [
            'category_id' => $this->logo->id,
            'title' => 'Đặt 5.000 cốc in logo',
            'description' => "Cốc sứ trắng 300ml\nIn logo xanh lam",
            'quantity' => 5000,
            'unit' => 'chiếc',
            'budget_per_unit' => 25000,
            'needed_by' => '2026-12-31',
            'bidding_deadline' => '2026-12-15T17:00',
            'delivery_address' => '144 Xuân Thủy, Cầu Giấy, Hà Nội',
            'contact_phone' => '0912345678',
        ];
    }

    /** @param array<string, mixed> $overrides */
    private function draft(User $buyer, array $overrides = []): QuoteRequest
    {
        $quote = new QuoteRequest([
            ...$this->quoteData(),
            'code' => 'YC-2026-0001',
            'buyer_id' => $buyer->id,
            'type' => 'open',
            ...$overrides,
        ]);
        $quote->status = QuoteRequest::STATUS_DRAFT;
        $quote->save();
        $quote->statusLogs()->create(['from_status' => null, 'to_status' => 'draft', 'actor_id' => $buyer->id]);

        return $quote;
    }
}
