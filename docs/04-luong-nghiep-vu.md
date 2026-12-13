# 04 – Luồng nghiệp vụ

Phần khó nhất của đề là T03–T04. Quy tắc vàng: **mọi thay đổi trạng thái đi qua một hàm duy nhất** `QuoteStateMachine::transition()`, chạy trong giao tác và khóa dòng `quote_requests` bằng `lockForUpdate()`.

## Máy trạng thái báo giá (T03)

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> sent : Người mua gửi
    sent --> bidding : Chào giá đầu tiên
    bidding --> accepted : Người mua chốt
    accepted --> in_production : Mọi hộ được chọn xác nhận
    in_production --> delivered : Người mua xác nhận đã nhận
    delivered --> [*]
    draft --> cancelled : Hủy
    sent --> cancelled : Hủy
    bidding --> cancelled : Hủy
    cancelled --> [*]
```

| Mã trạng thái | Tên theo đề | Nhãn tiếng Việt |
| --- | --- | --- |
| draft | Draft Request | Nháp |
| sent | Sent to Artisans | Đã gửi |
| bidding | Artisans Bidding | Đang chào giá |
| accepted | Buyer Accepted | Đã chốt |
| in_production | In Production | Đang sản xuất |
| delivered | Delivered | Đã giao |
| cancelled | – | Đã hủy |

Chỉ được hủy khi chưa chốt (`draft`, `sent`, `bidding`). Từ `accepted` trở đi, yêu cầu và các chào giá bị khóa, không ai sửa được.

## 8.1. Bảng chuyển trạng thái hợp lệ

| Từ | Sang | Ai thực hiện | Điều kiện (sai thì báo lỗi) | Tác động phụ |
| --- | --- | --- | --- | --- |
| draft | sent | Người mua (chủ yêu cầu) | Đủ trường bắt buộc; `bidding_deadline` > bây giờ; với `open` phải tìm được ≥ 1 hộ phù hợp | Tạo `quote_invitations`: `open` = mọi hộ active (D12) có cùng `category_id`; `direct` = chỉ `target_workshop_id`. Ghi `sent_at` |
| sent | bidding | Hệ thống | Chào giá đầu tiên được lưu | – |
| sent, bidding | (giữ nguyên) | Admin | Yêu cầu chưa chốt | "Mời thêm hộ" (C05): thêm dòng `quote_invitations` có `invited_by` |
| bidding | accepted | Người mua | Chọn ≥ 1 chào giá `submitted`; nhập `allocated_quantity` cho từng cái (≤ `quantity_offered`); **tổng = `quantity`** của yêu cầu | Chào giá được chọn → `accepted`, còn lại → `rejected`; ghi `accepted_at` |
| accepted | in_production | Hệ thống | Mọi chào giá `accepted` đều có `confirmed_at` (hộ bấm "Nhận đơn, bắt đầu sản xuất" và chọn lô) | Ghi `production_started_at` |
| in_production | delivered | Người mua | – | Ghi `delivered_at`; hiện QR của các lô gắn với đơn |
| draft, sent, bidding | cancelled | Người mua hoặc Admin | Nhập lý do | Chào giá đang mở → `rejected`; ghi `cancelled_at`, `cancel_reason` |

- **Hộ active** (D12): `workshops.approved_at` khác null **và** `users.status = active` (user chủ hộ). Bảng `workshops` không có cột trạng thái riêng; hộ bị khóa (`locked`) hoặc chưa duyệt không được mời và không hiện trên bản đồ.
- **Tạo nháp** (D13): `buyer.quotes.store` tạo `quote_requests` với `status = draft` trong một `DB::transaction`, cùng giao tác ghi 1 dòng `quote_status_logs` (`from_status = null`, `to_status = draft`, `actor_id` = người mua) và 1 dòng `activity_logs` (action `quote_status_changed`). Đây không phải một lần chuyển trạng thái nên không gọi `transition()`.

- Mọi lần chuyển đều ghi một dòng `quote_status_logs` và một dòng `activity_logs` (action `quote_status_changed`).
- Chuyển không có trong bảng → ném `InvalidQuoteTransition` (D13):
    - gửi JSON (AJAX/`fetch`, `Accept: application/json`) → **HTTP 409**, JSON `{"message": "...", "code": "QUOTE_LOCKED"}`;
    - gửi form web → **302** quay lại trang (`back()->withErrors(...)`) kèm thông báo lỗi.

## 8.2. Quy tắc khóa bản ghi (T04)

| Hành động | Chỉ được khi | Cách khóa |
| --- | --- | --- |
| Người mua sửa/xóa yêu cầu | `status = draft` | Kiểm tra trong Form Request + Controller |
| Hộ gửi/sửa/rút chào giá | Hộ nằm trong `quote_invitations`; `status` ∈ {sent, bidding}; trước `bidding_deadline` | Giao tác, `lockForUpdate()` dòng yêu cầu rồi mới kiểm tra trạng thái |
| Người mua chốt chào giá | `status = bidding` | Giao tác, `lockForUpdate()`; nếu người mua bấm 2 lần thì lần 2 thấy `accepted` → 409 |
| Mọi thay đổi sau khi chốt | Không bao giờ (trừ xác nhận sản xuất, giao hàng) | Nút bị ẩn phía giao diện **và** chặn phía server |

Vì sao cần khóa: nếu nghệ nhân đang sửa giá đúng lúc người mua bấm chốt, không có khóa thì người mua chốt theo giá cũ nhưng lưu giá mới. `lockForUpdate()` sinh câu `SELECT … FOR UPDATE`, bắt giao tác thứ hai chờ giao tác thứ nhất xong (GT 7.2.6, 7.3.7).

### Mẫu code (AI viết đúng khuôn này)

```php
// app/Services/QuoteStateMachine.php  (GT 6.2.7 lớp, 7.3.7 giao tác)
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

    // Hủy (người mua S2-1, Admin S2-4 cùng gọi): chào giá đang mở → rejected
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
```

```php
// app/Exceptions/InvalidQuoteTransition.php  (GT 6.2.10 ngoại lệ)
// Laravel tự gọi render(), không cần khai báo trong bootstrap/app.php
class InvalidQuoteTransition extends RuntimeException
{
    public const CODE = 'QUOTE_LOCKED';

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $this->getMessage(), 'code' => self::CODE], 409);
        }

        return back()->withInput()->withErrors(['quote' => $this->getMessage()]);
    }
}
```

Ghi chú:

- Cột thời điểm (`sent_at`, `accepted_at`, `production_started_at`, `delivered_at`, `cancelled_at`) do `transition()` ghi qua `TIMESTAMP_COLUMNS`. Các tác động phụ còn lại ở bảng 8.1 (tạo `quote_invitations`, chốt/từ chối chào giá, `cancel_reason`) làm trong `$work`, cùng giao tác.
- Hủy luôn gọi `cancel()`, không gọi thẳng `transition(..., 'cancelled')`. Lý do hủy được lưu vào cả `cancel_reason` và `quote_status_logs.note`.

## 8.3. Luồng cấp tài khoản hộ (A08, C01)

1. Hộ vào `/dang-ky-ho-san-xuat`, điền thông tin hộ, tọa độ (click bản đồ), danh mục sản xuất, tải ảnh giấy xác nhận hội viên.
2. Hệ thống tạo `users` (role `artisan`, status `pending`) + `workshops` (chưa `approved_at`) trong một `DB::transaction`. Hộ chưa đăng nhập được, thấy thông báo "Đang chờ Ban quản lý duyệt".
3. Admin mở `/quan-tri/duyet-ho`, xem hồ sơ + ảnh giấy xác nhận + vị trí trên bản đồ nhỏ.
4. Duyệt → `status = active`, ghi `approved_by`/`approved_at`, ghi nhật ký `artisan_approved`. Từ chối → `status = rejected` + `reject_reason` (bắt buộc), ghi nhật ký `artisan_rejected`.
5. Cách thứ hai: Admin tạo thẳng tài khoản hộ tại `/quan-tri/nguoi-dung/tao` ("BQL cấp tài khoản"), mật khẩu tạm hiện 1 lần.
6. Admin khóa/mở khóa bất kỳ tài khoản nào (khóa ghi `user_locked`, mở khóa ghi `user_unlocked` – D20); tài khoản `locked` bị đăng xuất ở lần yêu cầu kế tiếp.

## 8.4. Luồng lô sản xuất và QR (A05, A06, T01, T02, C04)

1. Nghệ nhân tạo lô nguyên liệu (loại, nguồn, nhà cung cấp, ngày nhận, ảnh) → hệ thống sinh `code` `NL-2026-0001` + `qr_token`.
2. Tạo lô sản xuất: tên, câu chuyện, số lượng, ngày bắt đầu, chọn các lô nguyên liệu → sinh `code` `BT-2026-0001` + `qr_token` (`Str::random(10)`).
3. Thêm mốc theo thời gian (công đoạn, ngày, mô tả, nhiều ảnh). Thêm/sửa/xóa mốc bằng AJAX, không tải lại trang. `happened_on` không sớm hơn mốc trước, không sau hôm nay.
4. Bật "Công khai" chỉ được khi: ≥ 3 mốc, mỗi mốc ≥ 1 ảnh, có ≥ 1 lô nguyên liệu (C04). Thiếu thì hiện danh sách còn thiếu.
5. QR mã hóa URL ngắn `https://<tên-miền>/qr/{qr_token}`; Apache viết lại 301 thành `/truy-xuat/{qr_token}` (GT 9.2). URL ngắn → QR ít ô → dễ quét.
6. Gắn sản phẩm vào lô khi đăng sản phẩm (bắt buộc). Trang sản phẩm hiện QR của lô cha và link "Xem hành trình lô hàng".
7. Trang in nhãn mở bằng `window.open`, lưới 12 nhãn QR/trang A4, nút In gọi `window.print()` (GT 4.4.6–4.4.7, CSS `@media print`).

## Tiêu chí chấp nhận (Khi… thì…)

- Khi yêu cầu đã `accepted`, nghệ nhân gửi/sửa chào giá bằng form thì quay lại trang kèm lỗi "Yêu cầu đã chốt" (**302**); gửi bằng JSON thì nhận **409** (D13).
- Khi người mua tạo yêu cầu thì có 1 dòng `quote_status_logs` null → `draft` (D13).
- Khi người mua gọi PUT sửa yêu cầu không ở `draft` thì bị từ chối.
- Khi 2 tab cùng bấm Chốt (trang so sánh gửi bằng `fetch`, JSON) thì 1 tab thành công, tab kia nhận **409**; dữ liệu không bị ghi đôi.
- Khi tổng `allocated_quantity` ≠ `quantity` thì nút Chốt bị khóa; gửi JSON thẳng nhận **422**.
- Khi hộ không có trong `quote_invitations` gửi chào giá thì nhận **403**.
- Khi lô chưa đủ điều kiện C04 mà bật công khai thì bị chặn và hiện danh sách còn thiếu.
