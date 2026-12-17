# 02 – Kiến trúc

Toàn bộ hệ thống là **một ứng dụng Laravel duy nhất** (monolith) chạy trên XAMPP. Không tách frontend/backend thành 2 dự án, không Docker, không token SPA.

## 1. Sơ đồ 3 tầng (HD Mục 3)

```text
┌──────────────────────── TẦNG TRÌNH BÀY (trình duyệt) ────────────────────────┐
│ Trang công khai, khu nghệ nhân, khu người mua: Blade + CSS thuần + JS thuần   │
│ Khu Admin /quan-tri: Bootstrap 5 + jQuery                                     │
│ Bản đồ: Leaflet  ── tải tile thẳng từ OpenStreetMap (không qua server) ──► OSM│
│ Widget linh thú: React (resources/js/mascot)                                  │
└───────────────┬───────────────────────────────────────────────▲──────────────┘
                │ HTTP: trang web / AJAX /ajax/... / API /api/v1  │ HTML hoặc JSON
┌───────────────▼──────────────── TẦNG ỨNG DỤNG (Laravel) ────────┴─────────────┐
│ Apache ── public/.htaccess viết lại ──► public/index.php                       │
│   │                                     (/qr/{token} → 301 /truy-xuat/{token}) │
│   ▼                                                                            │
│ Router: routes/web.php (require public, auth, artisan, buyer, admin, ajax)     │
│         routes/api.php (/api/v1, chỉ đọc)                                      │
│   ▼                                                                            │
│ Middleware: trustProxies, web (phiên, CSRF), auth, role:*, throttle            │
│   ▼                                                                            │
│ Controller (mỏng) + Form Request (kiểm tra hợp lệ, lỗi tiếng Việt)             │
│   ▼                                                                            │
│ Services (nghiệp vụ) · Models (Eloquent) · Repositories (PDO thuần)            │
│   ▼                                                                            │
│ View Blade (layouts/public, layouts/workspace, layouts/admin) hoặc JSON        │
└───────────────┬────────────────────────────────────────────────────────────────┘
                ▼
┌──────────────────────────────── TẦNG DỮ LIỆU ─────────────────────────────────┐
│ MySQL/MariaDB (XAMPP), CSDL vcraft, utf8mb4_unicode_ci – xem docs/03           │
│ storage/app/public/uploads (ảnh đã resize) ◄── public/storage (storage:link)   │
└────────────────────────────────────────────────────────────────────────────────┘
```

Luồng một yêu cầu: trình duyệt → Apache → `.htaccess` viết lại về `public/index.php` → Router → Middleware → Controller → Service/Model → trả trang Blade hoặc JSON.

## 2. Cây thư mục cần giữ đúng (HD 6.4)

```text
app/
  Http/Controllers/
    Public/   HomeController, MapController, WorkshopController, ProductController,
              TraceController, MaterialController, NewsController, PostController,
              SearchController
    Auth/     LoginController, BuyerRegisterController, ArtisanApplicationController
    Artisan/  DashboardController, ProfileController, GalleryController,
              CertificateController, ProductController, LotController,
              MilestoneController, MaterialBatchController, PostController,
              QuoteInboxController, BidController, QrPrintController,
              ImageUploadController
    Buyer/    QuoteRequestController, BidDecisionController
    Admin/    DashboardController, ArtisanApprovalController, UserController,
              NewsController, CategoryController, QuoteMonitorController,
              ModerationController, ActivityLogController, QuizQuestionController
    Api/V1/   WorkshopMapController, WorkshopApiController, ProductApiController, QuizController,
              LotApiController
  Http/Middleware/EnsureRole.php        (role:artisan, role:buyer, role:admin)
  Http/Requests/                        (mỗi form một lớp: StoreProductRequest...)
  Models/        User, Workshop, Category, Product, ProductionLot, LotMilestone,
                 MaterialBatch, Image, Certificate, Post, News, QuoteRequest,
                 Bid, QuoteStatusLog, ActivityLog, QuizQuestion
  Services/      ImageProcessor (interface), ImageService, QrService,
                 QuoteStateMachine, QuoteRequestService, ActivityLogger,
                 ArtisanApprovalService, UserAccountService, ProductService,
                 ProductionLotService, MaterialBatchService, MilestoneService,
                 WorkshopMapService, WorkshopDirectoryService
  Repositories/  StatsRepository (PDO thuần, prepared statement)
  Exceptions/    InvalidQuoteTransition
resources/
  css/   base.css (biến, reset) layout.css components.css print.css
         pages/home.css pages/showroom.css pages/trace.css ... admin.css
  js/    app.js api-client.js pages/home.js catalog.js search.js upload.js lot-form.js
         pages/quote-compare.js (D25) qr-print.js admin.js
         mascot/main.jsx Mascot.jsx QuestionCard.jsx HintBubble.jsx
  views/ layouts/ components/ partials/ public/ auth/ artisan/ buyer/
         admin/ errors/
routes/  web.php (chỉ require public.php, auth.php, artisan.php, buyer.php, admin.php, ajax.php)  api.php
database/ migrations/ seeders/ factories/
tools/   import_workshops.php (MySQLi)  data/workshops.csv  data/workshops-loi.csv (TC30)
docs/    01 → 09
```

Tệp được nhắc thêm trong mô tả task (HD Mục 12), chưa có trong cây trên:

| Tệp | Task |
| --- | --- |
| `resources/js/api-client.js` (class `ApiError`, `ApiClient` get/post/patch tự gắn `X-CSRF-TOKEN`, `QuoteApi extends ApiClient` getBids/accept) – module dùng chung, không phải entry | S2-3 |
| `resources/js/pages/quote-compare.js` – entry trang so sánh chào giá (D19, D25) | S2-3 |
| `resources/js/mascot/MascotAvatar.jsx`, `ScoreBar.jsx`, `mascot.css` | S3-1 |
| `resources/views/partials/product-grid.blade.php` | S2-6 |

## 3. Service, Repository, Exception và chữ ký hàm

| Lớp | Chữ ký / nội dung | Ghi chú | Task |
| --- | --- | --- | --- |
| `App\Services\ModerationService` | `change(string $type, int $id, bool $hidden): void` | Ẩn/hiện sản phẩm (`san-pham`) hoặc lô (`lo`) trong giao tác, khóa bản ghi; ghi `content_hidden`/`content_unhidden` khi trạng thái thay đổi (C04, D27); loại hoặc ID không hợp lệ trả 404 | S2-9 |
| `App\Services\LotTraceService` | `findPublic(int $id): ProductionLot`; `products(ProductionLot $lot): LengthAwarePaginator` | Lô phải công khai, không bị ẩn và thuộc hộ active; sản phẩm công khai phân trang 24 | S2-7 |
| `App\Services\MaterialTraceService` | `findVisible(int $id): MaterialBatch`; `lots(MaterialBatch $material): LengthAwarePaginator` | Nguyên liệu thuộc hộ active; chỉ liệt kê lô sản xuất công khai, không bị ẩn; phân trang 24 | S2-7 |
| `App\Services\AccountService` | `update(User $user, array $data): void`; `updatePassword(User $user, string $password): void` | Cập nhật tên và số điện thoại qua `UpdateAccountRequest`; đổi mật khẩu sau khi `UpdatePasswordRequest` xác minh mật khẩu hiện tại và mật khẩu mới đã xác nhận | N5 |
| `App\Services\ProductCatalogService` | `paginate(array $filters): LengthAwarePaginator`; `findVisible(Product $product): Product`; `relatedByLot(Product $product): LengthAwarePaginator`; `categories()`; `workshops()` | Lọc danh sách và chi tiết sản phẩm công khai theo N3, nạp quan hệ và phân trang 24; cung cấp danh mục và hộ cho bộ lọc | S2-6 |
| `App\Services\SearchService` | `query(string $term, string $type): Builder`, `suggestions(string $term, ?string $type): array` | Tìm theo tên hộ đang hoạt động hoặc sản phẩm công khai theo N3. Gợi ý tối đa 8 kết quả, xen kẽ hai loại khi chưa chọn loại, kèm liên kết và ảnh thu nhỏ nếu có. | S2-6 (B08) |
| `App\Services\ImageProcessor` (interface) | `store(UploadedFile $file, Model $owner, string $folder): Image`; `delete(Image $image): void` | GT 6.2.8; bind interface → `ImageService` trong `AppServiceProvider` | S1-5, S1-8 |
| `App\Services\ImageService` implements `ImageProcessor` | `store(...)`, `delete(...)` như trên | Intervention Image v3, driver GD: xoay theo EXIF, `scaleDown` cạnh dài 1600/800/400px, JPEG quality 80; lưu `storage/app/public/uploads/{folder}/{id}/{uuid}_{size}.jpg`; **không lưu ảnh gốc**; tạo bản ghi `images` (morph); `delete()` xóa đủ thumb/medium/large và bản ghi; `try/catch`, lỗi thì ném exception thân thiện | S1-5, S1-8 |
| | `storeDocumentImage(UploadedFile $file, string $folder, int $ownerId): string` | Ảnh chứng nhận (A01) vẫn đi qua `ImageService`: xoay theo EXIF, `scaleDown` cạnh dài tối đa 1600px, encode JPEG quality 80, không lưu ảnh gốc; trả đường dẫn để ghi vào `certificates.file_path`. PDF không phải ảnh nên lưu trực tiếp trên disk `public` | S1-6 |
| `App\Services\QrService` | `svgForLot(ProductionLot $lot, int $size = 200): string` | Nội dung QR = `rtrim(config('app.url'), '/') . '/qr/' . $lot->qr_token`; sinh lúc hiển thị nên đổi tên miền không cần sinh lại | S2-8 |
| | `svgForMaterial(...)` | "Tương tự `svgForLot`" (HD chưa ghi tham số) cho `material_batches` | S2-8 |
| `App\Services\QuoteStateMachine` | `const TRANSITIONS` (bên dưới); `const TIMESTAMP_COLUMNS`; `__construct(ActivityLogger $logger)` | Cách **duy nhất** để đổi `quote_requests.status`. `TIMESTAMP_COLUMNS` ánh xạ trạng thái đích → cột thời điểm: `sent` → `sent_at`, `accepted` → `accepted_at`, `in_production` → `production_started_at`, `delivered` → `delivered_at`, `cancelled` → `cancelled_at` | S2-1 |
| | `static canTransition(string $from, string $to): bool` | Tra `TRANSITIONS`; dùng để ẩn/hiện nút ở giao diện (T04), server vẫn kiểm tra lại trong `transition()` | S2-1 |
| | `transition(int $quoteId, string $to, ?User $actor, ?callable $work = null, ?string $note = null): QuoteRequest` | Trong `DB::transaction`, `lockForUpdate()` dòng yêu cầu; sai bảng → ném `InvalidQuoteTransition`; chạy `$work($quote)`; lưu status và cột `*_at` theo `TIMESTAMP_COLUMNS`; ghi `quote_status_logs` (`from_status`, `to_status`, `actor_id`, `note`) + `activity_logs` (action `quote_status_changed`, meta `{from, to}`). `$actor = null` nghĩa là hệ thống chịu trách nhiệm (C06, D24): `quote_status_logs.actor_id = null`; `activity_logs.user_id` vẫn là người gửi request, meta thêm `"by": "system"` | S2-1, S2-3 |
| | `cancel(int $quoteId, User $actor, string $reason): QuoteRequest` | Gọi `transition(..., 'cancelled', ...)`; trong `$work`: chào giá `submitted` → `rejected` (`withdrawn` giữ nguyên), ghi `cancel_reason`; `$reason` cũng là `note` của dòng `quote_status_logs`. Người mua (S2-1) và Admin (S2-4) dùng chung | S2-1, S2-4 |
| `App\Services\QuoteRequestService` | `__construct(QuoteStateMachine $stateMachine, ActivityLogger $logger)`; `activeWorkshops(): Builder`; `findActiveWorkshop(string $slug): Workshop` | Nghiệp vụ yêu cầu báo giá phía người mua; status chỉ đổi qua `QuoteStateMachine`. Hộ active = `approved_at` khác null và user chủ hộ `active` (D12). `findActiveWorkshop` dùng cho `?ho={slug}` (B04), hộ không active → 404 | S2-1 |
| | `createDraft(User $buyer, array $data, ?Workshop $target = null): QuoteRequest` | Trong `DB::transaction`: sinh mã `YC-YYYY-NNNN` (`lockForUpdate()` mã lớn nhất trong năm); `type = direct` khi có `$target` (ghi `target_workshop_id`), ngược lại `open`; `status = draft` gán trực tiếp (giá trị đầu, không qua `transition()`); ghi `quote_status_logs` (`null` → `draft`) + `activity_logs` (`quote_status_changed`). Chỉ nhận các cột người mua nhập, `type`/`target_workshop_id`/`status` do server quyết định (D13) | S2-1 |
| | `update(QuoteRequest $quote, array $data): QuoteRequest`; `delete(QuoteRequest $quote): void` | Trong `DB::transaction`, `lockForUpdate()` dòng yêu cầu; chỉ khi `draft`, sai thì ném `InvalidQuoteTransition` (`Yêu cầu {code} đã gửi, không thể sửa/xóa.`). Xóa thì `quote_status_logs` xóa theo cascade (T04) | S2-1 |
| | `send(QuoteRequest $quote, User $buyer): QuoteRequest` | Gọi `transition(..., 'sent', $buyer, $work)`; trong `$work`: `bidding_deadline` đã qua hoặc không có hộ phù hợp → `ValidationException` (rollback, giữ `draft`); `open` mời mọi hộ active cùng danh mục (B03), `direct` chỉ hộ đích nếu còn active (B04); ghi `quote_invitations` với `invited_by = null` (hệ thống mời) (T03) | S2-1 |
| `App\Services\BidService` | `__construct(QuoteStateMachine $stateMachine, ActivityLogger $logger)`; `inbox(Workshop $workshop): LengthAwarePaginator`; `isInvited(QuoteRequest $quote, Workshop $workshop): bool`; `static isOpen(QuoteRequest $quote): bool`; `markSeen(QuoteRequest $quote, Workshop $workshop): void` | Hộp thư báo giá của nghệ nhân (A03): yêu cầu hộ có trong `quote_invitations` (kể cả Admin mời thêm – C05), `paginate(24)`; mở yêu cầu lần đầu ghi `quote_invitations.seen_at`. `isOpen` = `status` ∈ {sent, bidding} và trước `bidding_deadline`, dùng để ẩn/hiện form (T04) | S2-2 |
| | `submit(QuoteRequest $quote, Workshop $workshop, array $data): Bid`; `update(...)`; `withdraw(QuoteRequest $quote, Workshop $workshop): Bid` | Trong `DB::transaction`, `lockForUpdate()` dòng yêu cầu rồi mới kiểm tra: hộ không được mời → 403; không ở `sent`/`bidding` hoặc quá `bidding_deadline` → `InvalidQuoteTransition` (form 302, JSON 409 – D13). `total_price = unit_price × quantity_offered` tính ở server; ghi `activity_logs` `bid_submitted` (sửa: meta `updated`). Chào giá đầu tiên khi `sent` → gọi `transition(..., 'bidding', null)` (hệ thống). Gửi lại sau khi rút dùng lại dòng cũ (unique cặp yêu cầu–hộ); POST khi đã có chào giá `submitted`, hoặc PUT/DELETE khi không có → `ValidationException` (`quote`). Rút: `submitted` → `withdrawn`, yêu cầu giữ trạng thái, ghi `activity_logs` `bid_withdrawn` (meta `quote_request_id`, D24) | S2-2 |
| `App\Services\BidDecisionService` | `__construct(QuoteStateMachine $stateMachine, ActivityLogger $logger)`; `payload(QuoteRequest $quote): array` | JSON cho `ajax.quotes.bids` đúng mẫu docs/05 mục 9.6 (`status`, `quantity`, `needed_by`, `data[]`); không đưa chào giá `withdrawn` | S2-3 |
| | `accept(QuoteRequest $quote, User $buyer, array $allocations): QuoteRequest` | Gọi `transition(..., 'accepted', $buyer, $work)`. Trong `$work`, sau `lockForUpdate()` mọi bid của yêu cầu: bid không còn `submitted` → `InvalidQuoteTransition` (409/302); `allocated_quantity > quantity_offered` → `ValidationException` (422). Bid được chọn → `accepted` + `allocated_quantity`, ghi `activity_logs` `bid_accepted` (meta `quote`, `allocated_quantity`); chỉ bid `submitted` còn lại → `rejected`, `withdrawn` giữ nguyên. Mảng, không trùng, thuộc yêu cầu, ≥ 1, tổng = `quantity` kiểm tra trước ở `AcceptBidsRequest` (B05, G06, T04) | S2-3 |
| | `confirm(Bid $bid, Workshop $workshop, int $lotId): Bid` | Trong `DB::transaction`: `lockForUpdate()` dòng yêu cầu rồi dòng bid; không phải bid của hộ hoặc không `accepted` → 403; yêu cầu không ở `accepted` hoặc đã có `confirmed_at` → `InvalidQuoteTransition` (409/302); lô không thuộc xưởng hoặc `hidden_by_admin` → 422. Ghi `production_lot_id`, `confirmed_at`; mọi bid `accepted` đã xác nhận → `transition(..., 'in_production', null)` (hệ thống, D24). Trả bid kèm quan hệ `quoteRequest` mới nhất (T03) | S2-3 |
| | `markDelivered(QuoteRequest $quote, User $buyer): QuoteRequest` | `transition(..., 'delivered', $buyer)`; sai trạng thái → 409/302 (T03) | S2-3 |
| `App\Services\NewsService` | `__construct(ImageProcessor $images)`; `create(User $author, array $data): News`; `update(News $news, array $data): News`; `delete(News $news): void` | CRUD tin tức của Admin (C02, C03); `$data` là `validated()` của `Admin\StoreNewsRequest` / `UpdateNewsRequest`. `slug` duy nhất từ `Str::slug(title)` (trùng thêm `-2`, `-3`…; rỗng thì `tin-tuc`), chỉ sinh lại khi đổi tiêu đề. `is_published` bật lần đầu ghi `published_at = now()`, đã công bố giữ ngày cũ, tắt → null. `is_featured` chỉ giữ khi `category = xuc_tien`, chuyên mục khác luôn false (D26). Ảnh bìa: `ImageService::store($file, $news, 'news')` trong giao tác, alt = tiêu đề, lỗi ảnh → `ValidationException` (`cover`); thay ảnh thì xóa ảnh cũ sau khi commit; xóa tin thì xóa cả ảnh | S2-4 |
| `App\Services\QuoteMonitorService` | `__construct(QuoteStateMachine $stateMachine, ActivityLogger $logger)`; `paginate(array $filters): LengthAwarePaginator`; `activeWorkshops(): Collection`; `static canInvite(QuoteRequest $quote): bool`; `static canCancel(QuoteRequest $quote): bool` | Trang giám sát Admin (C05): mọi yêu cầu trừ `draft`, lọc trạng thái/loại/mã-tiêu đề, `->with()` + đếm chào giá không `withdrawn`, `paginate(24)`. `activeWorkshops()` = hộ active (D12) kèm danh mục, JS lọc hộ chưa mời và xếp hộ cùng danh mục lên đầu. `canInvite`/`canCancel` dùng để ẩn/hiện nút (T04) | S2-4 |
| | `invite(QuoteRequest $quote, array $workshopIds, User $admin): Collection` | Không đổi trạng thái nên không gọi `transition()`. Trong `DB::transaction`, `lockForUpdate()` dòng yêu cầu rồi kiểm tra: không phải `open`, không ở `sent`/`bidding` hoặc quá `bidding_deadline` → `InvalidQuoteTransition` (409/302). Loại hộ đã có trong `quote_invitations` và hộ không active trước khi `attach` với `invited_by = admin` (không lỗi unique); không còn hộ nào → `ValidationException` (`workshop_ids`, 422). Ghi `activity_logs` `workshop_invited` (meta `workshop_ids`) (D26) | S2-4 |
| | `cancel(QuoteRequest $quote, User $admin, string $reason): QuoteRequest` | Trong `DB::transaction`, `lockForUpdate()` và chỉ cho `sent`/`bidding` (Admin không hủy nháp, D26), sai → `InvalidQuoteTransition`; rồi gọi `QuoteStateMachine::cancel()` | S2-4 |
| `App\Services\ActivityLogger` | `log(string $action, ?Model $subject = null, array $meta = [], ?User $user = null): ActivityLog`; `$user` mặc định là người đang đăng nhập, tự ghi `ip`, `user_agent` | Ghi `activity_logs` với các action trong docs/03 (`login_success`, `login_failed`, `logout`, `forbidden_access`, ...) | S1-1 |
| `App\Services\ArtisanApprovalService` | `approve(User $artisan, User $admin): User`; `reject(User $artisan, User $admin, string $reason): User` | Trong `DB::transaction`, `lockForUpdate()` dòng user; chỉ xử lý artisan đang `pending` có hồ sơ xưởng, sai thì ném `ConflictHttpException` (controller trả **409** JSON `code: ARTISAN_NOT_PENDING`). Duyệt: `status = active`, ghi `workshops.approved_by/approved_at`, log `artisan_approved`. Từ chối: `status = rejected`, ghi `workshops.reject_reason`, log `artisan_rejected` (C01, docs/04 mục 8.3) | S1-2 |
| `App\Services\UserAccountService` | `createArtisan(array $data, User $admin): array` (`['user' => User, 'password' => string]`); `lock(User $target, User $admin): User`; `unlock(User $target, User $admin): User` | Tạo hộ: user `active` + workshop có `approved_by/approved_at` trong `DB::transaction`, mật khẩu tạm `Str::password(12)`. Khóa/mở: `lockForUpdate()` dòng user; khóa chỉ khi `active` và không phải chính mình, mở chỉ khi `locked`; sai thì `ConflictHttpException` (409 `code: USER_STATUS_CONFLICT`). Log `user_locked` / `user_unlocked` (D20) | S1-2 |
| `App\Services\ProductService` | `create(Workshop $workshop, array $data): Product`; `update(Product $product, array $data): Product`; `delete(Product $product): void` | CRUD sản phẩm của nghệ nhân (A02); `$data` là `validated()` của `StoreProductRequest` / `UpdateProductRequest`. Tạo: gán `workshop_id`, `hidden_by_admin = false`, `view_count = 0`, `slug` duy nhất từ `Str::slug(name)` (trùng thì thêm `-2`, `-3`…; rỗng thì `san-pham`). Sửa: chỉ sinh lại `slug` khi đổi tên. Xóa: xóa bản ghi `images` và sản phẩm trong `DB::transaction`, sau đó xóa tệp thumb/medium/large trên disk `public`. Kiểm tra chủ sở hữu (sản phẩm của hộ khác → 403) nằm ở `Artisan\ProductController`, không ở service | S1-7 |
| `App\Services\PostService` | `create(Workshop $workshop, array $data): Post`; `update(Post $post, array $data): Post`; `delete(Post $post): void`; `findPublished(Post $post): Post` | CRUD bài kể chuyện A04; sinh slug duy nhất, quản lý `published_at`, xóa ảnh qua `ImageProcessor`; trang công khai chỉ lấy bài đã công khai của hộ đã duyệt có tài khoản active | S2-9 |
| `App\Services\PublicNewsService` | `published(): Builder`, `LABELS` | Chỉ lấy tin đã đến giờ đăng, nạp tối đa một ảnh mỗi tin. Ưu tiên tin nổi bật, sau đó sắp xếp theo thời điểm đăng và ID giảm dần. Dùng chung cho trang chủ và mục tin tức. | S2-7 (C02, D18) |
| `App\Services\ProductionLotService` | `create`, `update`, `publish`, `delete` | Sinh mã `BT-YYYY-NNNN` + `qr_token`; đồng bộ lô nguyên liệu N–N; kiểm tra đủ C04 trước khi công khai; xóa ảnh lô/mốc qua `ImageProcessor` | S1-8 |
| `App\Services\MaterialBatchService` | `create`, `update`, `delete` | Sinh mã `NL-YYYY-NNNN` + `qr_token`; xóa liên kết N–N và ảnh qua `ImageProcessor` | S1-8 |
| `App\Services\MilestoneService` | `create`, `update`, `delete` | Gán `sort_order`; CRUD mốc AJAX; xóa ảnh chứng minh qua `ImageProcessor` | S1-8 |
| `App\Services\WorkshopMapService` | `workshops(bool $openOnly = false): Collection` | Dữ liệu ghim cho `GET /api/v1/workshops/map` (`Api\V1\WorkshopMapController`, `?open=1` → `$openOnly`), trả `{"data": [...]}`. Chỉ lấy hộ đã duyệt (`approved_at` khác null), có `latitude`/`longitude`, user `active` (D12); `$openOnly` lọc `is_open_for_visit`; sắp theo `name`; `->with('images')` lấy 1 ảnh đầu. Mỗi phần tử: `slug`, `name`, `lat`, `lng`, `is_open`, `opening_hours`, `style`, `thumb` (URL ảnh thumb hoặc null), `short_intro`, `url` (showroom, null khi chưa có route `workshops.show`) | S1-3 |
| `App\Services\WorkshopDirectoryService` | `paginate(): LengthAwarePaginator`; `findVisible(int $id): Workshop` | Danh sách và showroom hộ công khai (`Public\WorkshopController`: `workshops.index` `/ho-san-xuat`, `workshops.show` `/ho-san-xuat/{workshop:slug}`). Chỉ lấy hộ đã duyệt (`approved_at` khác null) và user `active` (D12); `->with('images')` lấy 1 ảnh đầu theo `sort_order`. `paginate()` sắp theo `name`, `id`, `->paginate(24)`; `findVisible()` hộ không hiển thị → 404 | S1-4 |
| `App\Services\WorkshopDirectoryService` | `showroom(int $id): array` | Hộ active, ảnh và chứng nhận. Sản phẩm theo N3, bài đã đến ngày đăng và lô công khai chưa bị ẩn, phân trang riêng từng mục. | S2-5 |
| `App\Repositories\StatsRepository` | `incrementView(int $id): void` | PDO: `UPDATE products SET view_count = view_count + 1 WHERE id = ?` (GT 7.3.4); ID sản phẩm công khai. `ProductCatalogService::recentlyViewed` dùng cookie `vc_recent` (6 ID, 30 ngày) | S2-6 |
| | `workshopsByStatus(): array`; `quotesByStatus(): array`; `productsByCategory(): array`; `failedLoginsLast24h(): int`; `const FAILED_LOGIN_ALERT = 20` | `$pdo = DB::connection()->getPdo()`, `prepare` + `execute([...])` + `fetch(PDO::FETCH_ASSOC)`, không dùng Eloquent trong lớp này (GT 7.3). `workshopsByStatus`: `workshops` INNER JOIN `users`, `role = artisan`, đếm theo `users.status` (D28), trả đủ pending/active/locked/rejected; `quotesByStatus`: đủ 7 trạng thái; trạng thái chưa có = 0. `productsByCategory`: LEFT JOIN `categories` (danh mục chưa có sản phẩm = 0), mảng `{name, slug, total}` theo `sort_order`. `failedLoginsLast24h`: `action = 'login_failed'` và `created_at >= ?` với mốc `now()->subDay()` tính ở PHP (múi giờ app), không dùng `NOW()` của MySQL. `Admin\DashboardController` hiện cảnh báo đỏ khi số lần sai > `FAILED_LOGIN_ALERT` (GT 8.2.3) | S3-3 |
| `App\Exceptions\InvalidQuoteTransition` extends `RuntimeException` | `const CODE = 'QUOTE_LOCKED'`; `render(Request $request): JsonResponse\|RedirectResponse`. Thông điệp do `transition()` tạo: `Không thể chuyển yêu cầu {code} từ "{from}" sang "{to}".` | Laravel tự gọi `render()` của lớp ngoại lệ, không khai báo trong `bootstrap/app.php`. `expectsJson()` → **409** JSON `{"message": ..., "code": "QUOTE_LOCKED"}`; còn lại → `back()->withInput()->withErrors(['quote' => ...])` (D13) | S2-1 |

Bảng chuyển trạng thái của `QuoteStateMachine` (chi tiết ở docs/04). Trong code, khóa và giá trị dùng hằng `QuoteRequest::STATUS_*` (`STATUS_DRAFT = 'draft'`…), giá trị giống hệt bảng dưới:

```php
public const TRANSITIONS = [
    'draft'         => ['sent', 'cancelled'],
    'sent'          => ['bidding', 'cancelled'],
    'bidding'       => ['accepted', 'cancelled'],
    'accepted'      => ['in_production'],
    'in_production' => ['delivered'],
];
```

### Query scope dùng chung (Model)

| Lớp | Chữ ký / nội dung | Ghi chú | Task |
| --- | --- | --- | --- |
| `App\Models\Workshop` | `scopeActive(Builder $query): Builder`, gọi `Workshop::active()` hoặc `->active()` trong `whereHas('workshop', ...)` | **Hộ active** (D12): `approved_at` khác null **và** user chủ hộ có `status = active` (`whereHas('user', ...)`). Mọi chỗ cần "hộ active" phải dùng scope này, không viết lại điều kiện. Đang dùng ở `WorkshopDirectoryService`, `WorkshopMapService`, `QuoteRequestService::activeWorkshops()` (mời hộ B03/B04) và `ProductCatalogService` (sản phẩm công khai + bộ lọc hộ, N3) | S2-1 |

## 4. Middleware

| Middleware | Khai báo ở | Dùng cho | Hành vi |
| --- | --- | --- | --- |
| `trustProxies(at: '*')` | `bootstrap/app.php` (đã có) | Toàn bộ | Chạy đúng sau proxy HTTPS khi demo qua tunnel (GT 1.12) |
| `web` (mặc định Laravel) | tự động cho `routes/web.php` | Trang web + `/ajax` | Phiên (`SESSION_DRIVER=database`, hết hạn 60 phút), CSRF |
| `auth` | Laravel | `/xuong`, `/tai-khoan`, `/quan-tri`, AJAX cần đăng nhập | Chưa đăng nhập → chuyển về `/dang-nhap` |
| `role:artisan`, `role:buyer`, `role:admin` | `App\Http\Middleware\EnsureRole`, alias `role` đăng ký trong `bootstrap/app.php` | Nhóm route `artisan.*`, `buyer.*`, `admin.*` | Sai vai trò → **403** và ghi `activity_logs` (`forbidden_access`) |
| `throttle:5,1` | Laravel | `POST /dang-nhap` | Tối đa 5 lần/phút; kèm khóa tài khoản 15 phút qua `failed_logins`/`locked_until` |
| `App\Http\Middleware\EnsureAccountActive` | `bootstrap/app.php`: `$middleware->web(append: [...])` | Mọi route nhóm `web` (trang web + `/ajax`) | User đang đăng nhập mà `status ≠ active` → `Auth::guard('web')->logout()` (xóa cả cookie "Ghi nhớ") + `session()->invalidate()` + `regenerateToken()`. `expectsJson()` → **401** JSON `code: ACCOUNT_INACTIVE`; còn lại → 302 về `/dang-nhap` kèm lỗi. Thông báo lấy từ `User::inactiveMessage()`, dùng chung với `LoginController` (C01, TC04) |

Quy tắc phân quyền khác (GT 8.2.2):

- Tài khoản `status ≠ active` không đăng nhập được (báo "đang chờ duyệt" hoặc "bị khóa").
- Tài khoản bị Admin khóa sẽ bị đăng xuất ở lần yêu cầu kế tiếp (HD 8.3), do `EnsureAccountActive` thực hiện.
- Ngoài vai trò còn kiểm tra quyền sở hữu: nghệ nhân chỉ sửa dữ liệu của workshop mình, sai → 403.
