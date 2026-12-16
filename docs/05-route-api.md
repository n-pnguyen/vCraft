# 05 – Route web và REST API

Có 3 loại đường dẫn:

| Loại | Tiền tố | Trả về | Xác thực | Tệp route |
| --- | --- | --- | --- | --- |
| Trang web | `/...` (tiếng Việt không dấu) | HTML | Phiên + CSRF | `routes/public.php`, `auth.php`, `artisan.php`, `buyer.php`, `admin.php` (được `require` trong `web.php`) |
| AJAX nội bộ | `/ajax/...` | JSON hoặc mẩu HTML | Phiên + header `X-CSRF-TOKEN` | `routes/ajax.php` |
| API công khai | `/api/v1/...` (tiếng Anh) | JSON, **chỉ đọc** | Không cần đăng nhập | `routes/api.php` |

Quy ước chung:
- Mọi route có tên (`->name()`); dùng route model binding theo `slug` hoặc `qr_token`.
- Form PUT/PATCH/DELETE dùng `@method`; mọi form có `@csrf`.
- Sau POST form thành công: redirect (Post–Redirect–Get, 302).

### Resource tiếng Việt

- `AppServiceProvider::boot()` đã có `Route::resourceVerbs(['create' => 'tao', 'edit' => 'sua'])`, nên resource sinh `/tao` và `/{id}/sua`, không sinh `/create` và `/edit`.
- Mỗi `Route::resource(...)` tiếng Việt **phải** gắn `->parameters([...])`. Nếu không, Laravel đặt tên tham số theo URL (ví dụ `{lo_san_xuat}`), làm binding và tên biến controller lệch nhau.
- Tên biến trong controller phải trùng tên tham số, ví dụ `QuizQuestion $question` cho `{question}`.

| Resource | Tham số | Ví dụ khai báo |
| --- | --- | --- |
| `/xuong/chung-nhan` | `{certificate}` | `->parameters(['chung-nhan' => 'certificate'])` |
| `/xuong/san-pham` | `{product}` | `->parameters(['san-pham' => 'product'])` |
| `/xuong/lo-san-xuat` | `{lot}` | `->parameters(['lo-san-xuat' => 'lot'])` |
| `/xuong/nguyen-lieu` | `{material}` | `->parameters(['nguyen-lieu' => 'material'])` |
| `/xuong/bai-viet` | `{post}` | `->parameters(['bai-viet' => 'post'])` |
| `/tai-khoan/yeu-cau-bao-gia` | `{quote}` | `->parameters(['yeu-cau-bao-gia' => 'quote'])` |
| `/quan-tri/nguoi-dung` | `{user}` | `->parameters(['nguoi-dung' => 'user'])` |
| `/quan-tri/tin-tuc` | `{news}` | `->parameters(['tin-tuc' => 'news'])` |
| `/quan-tri/danh-muc` | `{category}` | `->parameters(['danh-muc' => 'category'])` |
| `/quan-tri/cau-hoi-linh-thu` | `{question}` | `->parameters(['cau-hoi-linh-thu' => 'question'])` |

## 9.1. Trang công khai (không cần đăng nhập – B06)

Tệp: `routes/public.php`

| Phương thức + URL | Tên route | Controller@hàm | ID |
| --- | --- | --- | --- |
| GET `/` | home | Public\HomeController@index | B09, B13 |
| GET `/ban-do` | map | Public\MapController@index | B02 |
| GET `/ho-san-xuat` | workshops.index | Public\WorkshopController@index | B01 |
| GET `/ho-san-xuat/{workshop:slug}` | workshops.show | Public\WorkshopController@show | G05, A01 |
| GET `/san-pham?danh-muc=&ho=&gia-tu=&gia-den=&sap-xep=&page=` | products.index | Public\ProductController@index | B01, T09 |
| GET `/danh-muc/{category:slug}` | categories.show | Public\ProductController@byCategory | B01 |
| GET `/san-pham/{product:slug}` | products.show | Public\ProductController@show | A02, T02 |
| GET `/truy-xuat/{lot:qr_token}` | trace.lot | Public\TraceController@lot | B07 |
| GET `/nguyen-lieu/{material:qr_token}` | trace.material | Public\MaterialController@show | A06 |
| GET `/qr/{token}` | (không cần) | Apache viết lại 301 → `/truy-xuat/{token}` | T02, GT 9.2 |
| GET `/tin-tuc` | news.index | Public\NewsController@index | C02 |
| GET `/tin-tuc/{news:slug}` | news.show | Public\NewsController@show | C02 |
| GET `/cau-chuyen/{post:slug}` | posts.show | Public\PostController@show | A04 |
| GET `/tim-kiem?q=&loai=san-pham\|ho` | search | Public\SearchController@index | B08 |
| GET `/kham-pha` | explore | `Route::view('/kham-pha', 'public.explore')` – trang toàn màn hình của widget linh thú | B11 |

Tham số query string của `/san-pham` (GT 1.8):

| Tham số | Ý nghĩa | Ví dụ |
| --- | --- | --- |
| `danh-muc` | slug danh mục | `binh-lo` |
| `ho` | slug hộ | `lo-gom-co-ba-xoan` |
| `gia-tu`, `gia-den` | khoảng giá (VNĐ) | `100000`, `500000` |
| `doc-ban` | chỉ sản phẩm độc bản | `1` |
| `sap-xep` | thứ tự | `moi-nhat`, `gia-tang`, `gia-giam` |
| `page` | trang (24 sản phẩm/trang) | `2` |

Lô chưa công khai (`is_public = false`) hoặc bị Admin ẩn → `/truy-xuat/{token}` trả **404**.

## 9.2. Xác thực

Tệp: `routes/auth.php`

| Phương thức + URL | Tên route | Controller@hàm | Middleware | Ghi chú | ID |
| --- | --- | --- | --- | --- | --- |
| GET/POST `/dang-nhap` | GET: login; POST: login.store | Auth\LoginController@create / @store | GET: `guest`; POST `login.store`: `guest`, `throttle:5,1` | sai 5 lần khóa 15 phút; "Ghi nhớ" tạo cookie | B06 |
| POST `/dang-xuat` | logout | Auth\LoginController@destroy | `auth` | hủy phiên: `session()->invalidate()` + `regenerateToken()` | – |
| GET/PUT `/tai-khoan/thong-tin` | GET: account.edit; PUT: account.update | AccountController@edit / @update | `auth` | Xem email, cập nhật tên và số điện thoại của tài khoản hiện tại | N5 |
| PUT `/tai-khoan/mat-khau` | account.password.update | AccountController@updatePassword | `auth` | Xác minh mật khẩu hiện tại, lưu mật khẩu mới đã xác nhận; Form Request trả lỗi tiếng Việt | N5 |
| GET/POST `/dang-ky` | GET: register.buyer; POST: register.buyer.store | Auth\BuyerRegisterController@create / @store | `guest` | buyer tự kích hoạt (`status = active`) | B06 |
| GET/POST `/dang-ky-ho-san-xuat` | GET: register.artisan; POST: register.artisan.store | Auth\ArtisanApplicationController@create / @store | `guest` | tạo tài khoản `pending` (A08) | A08 |

- Route POST mang tên `login.store`, `register.buyer.store`, `register.artisan.store` (một tên chỉ gắn được cho một route). Tên `login` giữ cho GET vì middleware `auth` mặc định chuyển khách về `route('login')`.
- Đăng nhập không dùng `Auth::attempt()` (hàm này đăng nhập trước khi kịp xét `status`): tìm user → `locked_until` → `Hash::check` → `status` → `Auth::login($user, $remember)`.
- Sau khi đăng nhập: `redirect()->intended(...)` với trang mặc định admin → `admin.dashboard`, artisan → `artisan.dashboard`. Buyer đăng nhập xong về intended hoặc `home` (khu người mua không có dashboard).

## 9.3. Khu nghệ nhân `/xuong` (middleware `auth`, `role:artisan`)

Tệp: `routes/artisan.php`. Mọi route kiểm tra **quyền sở hữu**: dữ liệu không thuộc xưởng của mình → 403.

Controller nằm trong `App\Http\Controllers\Artisan\` (docs/02 mục 2).

| Phương thức + URL | Tên route | Controller@hàm | ID |
| --- | --- | --- | --- |
| GET `/xuong` | artisan.dashboard | DashboardController@index | – |
| GET/PUT `/xuong/ho-so` | artisan.profile.edit / artisan.profile.update | ProfileController@edit / @update | A01, A07 |
| POST `/xuong/anh-xuong` | artisan.gallery.store | GalleryController@store | A01, T07 |
| DELETE `/xuong/anh-xuong/{image}` | artisan.gallery.destroy | GalleryController@destroy | A01 |
| resource `/xuong/chung-nhan` | artisan.certificates.* | CertificateController (resource) | A01 |
| resource `/xuong/san-pham` | artisan.products.* (index, create, store, edit, update, destroy) | ProductController (resource) | A02 |
| resource `/xuong/lo-san-xuat` | artisan.lots.* | LotController (resource) | A05 |
| PATCH `/xuong/lo-san-xuat/{lot}/cong-khai` | artisan.lots.publish | LotController@publish | C04 |
| GET `/xuong/lo-san-xuat/{lot}/in-qr` | artisan.lots.print | QrPrintController@show | T02 |
| resource `/xuong/nguyen-lieu` | artisan.materials.* | MaterialBatchController (resource) | A06 |
| resource `/xuong/bai-viet` | artisan.posts.* | PostController (resource) | A04 |
| GET `/xuong/bao-gia` | artisan.quotes.index | QuoteInboxController@index | A03 |
| GET `/xuong/bao-gia/{quote}` | artisan.quotes.show | QuoteInboxController@show | A03 |
| POST `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.store | BidController@store | A03, T04 |
| PUT `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.update | BidController@update | A03, T04 |
| DELETE `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.destroy (rút chào giá) | BidController@destroy | A03, T04 |
| PATCH `/xuong/chao-gia/{bid}/xac-nhan` | artisan.bids.confirm (chọn lô, bắt đầu sản xuất) | BidController@confirm | T03 |

Chào giá: hộ không có trong `quote_invitations` → 403; yêu cầu không ở `sent`/`bidding` hoặc quá `bidding_deadline` → gửi form thì quay lại trang kèm lỗi (302), gửi JSON thì 409 (D13, xem docs/04 mục 8.2).

## 9.4. Khu người mua `/tai-khoan` (middleware `auth`, `role:buyer`)

Tệp: `routes/buyer.php`

Controller nằm trong `App\Http\Controllers\Buyer\` (docs/02 mục 2).

| Phương thức + URL | Tên route | Controller@hàm | ID |
| --- | --- | --- | --- |
| resource `/tai-khoan/yeu-cau-bao-gia` | buyer.quotes.* (sửa/xóa chỉ khi `draft`; `store` tạo nháp và ghi log, D13) | QuoteRequestController (resource) | B03 |
| GET `/tai-khoan/yeu-cau-bao-gia/tao?ho={slug}` | buyer.quotes.create (có `?ho=` → đặt thẳng, type `direct`) | QuoteRequestController@create | B04 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/gui` | buyer.quotes.send | QuoteRequestController@send | T03 |
| POST `/tai-khoan/yeu-cau-bao-gia/{quote}/chot` | buyer.quotes.accept (danh sách bid + `allocated_quantity`). Trang so sánh gửi bằng `fetch` kèm `Accept: application/json`, nên xung đột nhận **409** JSON (docs/06 "bắt lỗi 409", TC20) | BidDecisionController@accept | B05, T04 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/da-nhan` | buyer.quotes.delivered | QuoteRequestController@delivered | T03 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/huy` | buyer.quotes.cancel | QuoteRequestController@cancel | T03 |

Mẫu body `POST .../chot` (JSON hoặc form):

```json
{
  "allocations": [
    { "bid_id": 12, "allocated_quantity": 3000 },
    { "bid_id": 15, "allocated_quantity": 2000 }
  ]
}
```

Tổng `allocated_quantity` ≠ `quantity` → 422; yêu cầu không còn ở `bidding` → 409 (gửi JSON; nếu gửi form thì quay lại trang kèm lỗi, 302 – D13).

Chi tiết `buyer.quotes.accept` (S2-3, D25):

- `AcceptBidsRequest` (422): `allocations` là mảng ≥ 1 phần tử; `bid_id` số nguyên, không trùng, thuộc yêu cầu; `allocated_quantity` số nguyên ≥ 1; tổng = `quantity` (lỗi ở khóa `allocations`). Gửi form thì dòng để trống hoặc 0 bị bỏ trước khi kiểm tra.
- Trong `$work` của `transition()`, sau `lockForUpdate()`: bid không còn `submitted` (hộ vừa rút) → **409** JSON `QUOTE_LOCKED` / form 302; `allocated_quantity > quantity_offered` → **422** (lỗi ở `allocations.{i}.allocated_quantity`).
- Thành công: JSON 200 `{"message": "...", "status": "accepted", "redirect": "<url trang chi tiết>"}`; form → 302 về `buyer.quotes.show`. Chỉ bid `submitted` còn lại thành `rejected`, `withdrawn` giữ nguyên.
- Không phải chủ yêu cầu → 403 (cả `ajax.quotes.bids`).

`buyer.quotes.delivered`: chỉ khi `in_production`; sai trạng thái → 409 JSON / 302 form. Sau khi giao, trang chi tiết hiện QR của lô gắn với đơn nếu lô `is_public` (và không bị Admin ẩn); lô khác ghi "Hành trình lô đang được cập nhật".

`artisan.bids.confirm` (mục 9.3): body `{"production_lot_id": 7}`. Không phải bid của hộ hoặc bid không `accepted` → 403; lô không thuộc xưởng hoặc `hidden_by_admin` → 422; xác nhận lần 2 → 409 JSON / 302 form. JSON thành công: `{"message", "data": {"id", "production_lot_id", "confirmed_at", "quote_status"}}`. Hộ cuối cùng xác nhận → yêu cầu chuyển `in_production` (hệ thống).

## 9.5. Khu quản trị `/quan-tri` (middleware `auth`, `role:admin`)

Tệp: `routes/admin.php`. Giao diện Bootstrap 5 + jQuery.

Controller nằm trong `App\Http\Controllers\Admin\` (docs/02 mục 2). Duyệt và từ chối hộ không có route web, chỉ qua AJAX ở mục 9.6 (D14).

| Phương thức + URL | Tên route | Controller@hàm | ID |
| --- | --- | --- | --- |
| GET `/quan-tri` | admin.dashboard (số liệu từ StatsRepository – PDO) | DashboardController@index | C06 |
| GET `/quan-tri/duyet-ho` | admin.approvals.index (nút Duyệt/Từ chối gọi AJAX `ajax.admin.approvals.approve` / `.reject`, mục 9.6) | ArtisanApprovalController@index | C01 |
| GET `/quan-tri/duyet-ho/{user}/giay-xac-nhan` | admin.approvals.proof (trả ảnh từ disk `local` bằng `Storage::disk('local')->response()`, D09) | ArtisanApprovalController@proof | C01 |
| resource `/quan-tri/nguoi-dung` `->only(['index','create','store'])` | admin.users.index, admin.users.create, admin.users.store (Admin tạo thẳng tài khoản hộ, mật khẩu tạm hiện 1 lần). Không có show/edit/update/destroy: `workshops.user_id` chặn xóa user, khóa tài khoản thay cho xóa | UserController (resource) | C01 |
| PATCH `/quan-tri/nguoi-dung/{user}/khoa` | admin.users.lock (chỉ khóa tài khoản `active`, không tự khóa mình; xung đột → JSON 409 `code: USER_STATUS_CONFLICT`, form → 302 kèm lỗi) | UserController@lock | C01 |
| PATCH `/quan-tri/nguoi-dung/{user}/mo-khoa` | admin.users.unlock (chỉ khi `locked`; xung đột như trên) | UserController@unlock | C01 |
| resource `/quan-tri/tin-tuc` `->except(['show'])` | admin.news.index, create, store, edit, update, destroy (không có show: xem tin ở `news.show` công khai – D26). Ảnh bìa upload qua form này, `NewsService` gọi `ImageService` trực tiếp, không dùng `ajax.images.store`. Lọc `?chuyen-muc=&trang-thai=da-cong-bo\|nhap&q=` | NewsController (resource) | C02, C03 |
| resource `/quan-tri/danh-muc` | admin.categories.* | CategoryController (resource) | B01 |
| GET `/quan-tri/bao-gia?trang-thai=&loai=&q=` | admin.quotes.index (không hiện yêu cầu `draft` – D26) | QuoteMonitorController@index | C05 |
| POST `/quan-tri/bao-gia/{quote}/moi-them` | admin.quotes.invite (body `{"workshop_ids": [3, 7]}`; chỉ yêu cầu `open`, `sent`/`bidding`, chưa quá `bidding_deadline`, sai → 409 JSON / 302 form; hộ đã mời bị bỏ qua, không còn hộ nào để mời → 422 – D26) | QuoteMonitorController@invite | C05 |
| PATCH `/quan-tri/bao-gia/{quote}/huy` | admin.quotes.cancel (body `{"reason": "..."}` bắt buộc; chỉ `sent`/`bidding`, sai → 409 JSON / 302 form; gọi `QuoteStateMachine::cancel()` – D26) | QuoteMonitorController@cancel | C05 |
| GET `/quan-tri/kiem-duyet` | admin.moderation.index | ModerationController@index | C04 |
| PATCH `/quan-tri/kiem-duyet/{type}/{id}/an` | admin.moderation.hide (`type` = `san-pham` \| `lo`) | ModerationController@hide | C04 |
| PATCH `/quan-tri/kiem-duyet/{type}/{id}/hien` | admin.moderation.unhide | ModerationController@unhide | C04 |
| GET `/quan-tri/nhat-ky` | admin.logs.index | ActivityLogController@index | C06 |
| resource `/quan-tri/cau-hoi-linh-thu` | admin.quiz.* | QuizQuestionController (resource) | B11 |

## 9.6. AJAX nội bộ (phiên + header `X-CSRF-TOKEN`)

Tệp: `routes/ajax.php`. Gửi kèm `Accept: application/json` để lỗi validation trả 422 JSON thay vì redirect.

| Phương thức + URL | Tên route | Controller@hàm | Middleware | Trả về | Dùng ở | ID |
| --- | --- | --- | --- | --- | --- | --- |
| GET `/ajax/san-pham?page=2&...` | ajax.products.index | Public\ProductController@loadMore | – | **mẩu HTML** `partials/product-grid` (GT 6.5) | Nút "Xem thêm" trang danh mục | T09 |
| GET `/ajax/goi-y?q=men+lam` | ajax.suggest | Public\SearchController@suggest | – | JSON 8 gợi ý (sản phẩm + hộ) | Ô tìm kiếm | B08 |
| POST `/ajax/anh` (multipart, nhiều tệp) | ajax.images.store | Artisan\ImageUploadController@store | `auth`, `role:artisan` | 201 + JSON danh sách ảnh đã resize | Upload nhiều ảnh, thanh tiến trình (S1-5) | T07, T08 |
| POST `/ajax/lo/{lot}/moc` | ajax.milestones.store | Artisan\MilestoneController@store | `auth`, `role:artisan` | 201 + JSON mốc | Thêm mốc không tải lại trang | T01 |
| PUT `/ajax/moc/{milestone}` | ajax.milestones.update | Artisan\MilestoneController@update | `auth`, `role:artisan` | 200 + JSON mốc | Sửa mốc | T01 |
| DELETE `/ajax/moc/{milestone}` | ajax.milestones.destroy | Artisan\MilestoneController@destroy | `auth`, `role:artisan` | 204 | Xóa mốc | T01 |
| GET `/ajax/yeu-cau/{quote}/chao-gia` | ajax.quotes.bids | Buyer\BidDecisionController@index | `auth`, `role:buyer` | JSON danh sách chào giá | Bảng so sánh tự làm mới 15 giây | B05 |
| PATCH `/ajax/quan-tri/duyet-ho/{user}` | ajax.admin.approvals.approve | Admin\ArtisanApprovalController@approve | `auth`, `role:admin` | JSON | Admin duyệt bằng jQuery `$.ajax`, không tải lại trang (S1-2) | C01 |
| PATCH `/ajax/quan-tri/duyet-ho/{user}/tu-choi` | ajax.admin.approvals.reject | Admin\ArtisanApprovalController@reject | `auth`, `role:admin` | JSON; thiếu `reject_reason` → 422 | Admin từ chối bằng jQuery `$.ajax`, bắt buộc lý do (S1-2) | C01 |

- Cột Middleware ghi trạng thái đích; `role:*` chỉ gắn được sau khi có `EnsureRole` (S1-1, D05). Mọi route trong bảng vẫn có `web` (phiên + CSRF).
- Duyệt/từ chối hộ chỉ có 2 route AJAX trên, không có bản web (D14).
- Route của nghệ nhân, người mua, Admin còn kiểm tra quyền sở hữu: dữ liệu không thuộc mình → 403.

`ajax.images.store` (S1-5, TV3):

- Kiểm tra bằng `StoreImagesRequest`: `images.*` = `image|mimes:jpeg,png,webp|max:10240`; `owner_type` bắt buộc, thuộc `product`, `production_lot`, `lot_milestone`, `material_batch`, `post`, `workshop`; `owner_id` bắt buộc. Controller đổi `owner_type` sang model tương ứng để ghi `images.imageable_type` / `imageable_id` (docs/03).
- Controller nạp đối tượng theo `owner_type` + `owner_id` và kiểm tra nó thuộc xưởng của người đang đăng nhập; không thuộc → 403. Sau đó mới gọi `ImageService`.
- Chỉ dành cho nghệ nhân. Ảnh tin tức của Admin (S2-4) **không** đi qua route này: upload qua form `admin.news.*`, `Admin\NewsController` gọi `ImageService` trực tiếp.

B08 nhận thêm tham số tùy chọn `loai=ho` hoặc `loai=san-pham`. Nếu bỏ qua, gợi ý xen kẽ hai loại, tối đa 8 mục.

Mẫu phản hồi `GET /ajax/goi-y?q=men+lam`:

```json
{
  "data": [
    { "type": "product", "name": "Bình men lam vẽ sen", "url": "/san-pham/binh-men-lam-ve-sen", "thumb": "/storage/uploads/products/5/x_thumb.jpg" },
    { "type": "workshop", "name": "Lò gốm cổ Bà Xoan", "url": "/ho-san-xuat/lo-gom-co-ba-xoan", "thumb": "/storage/uploads/workshops/1/abc_thumb.jpg" }
  ]
}
```

Mẫu phản hồi `GET /ajax/yeu-cau/{quote}/chao-gia`:

```json
{
  "status": "bidding",
  "quantity": 5000,
  "needed_by": "2026-12-20",
  "data": [
    {
      "id": 12,
      "workshop": { "name": "Xưởng gốm Ông Lý", "url": "/ho-san-xuat/xuong-gom-ong-ly" },
      "unit_price": 25000,
      "quantity_offered": 3000,
      "total_price": 75000000,
      "delivery_date": "2026-12-15",
      "on_time": true,
      "note": "Giao sớm 1 tuần, miễn phí in logo",
      "status": "submitted"
    }
  ]
}
```

## 9.7. API công khai `/api/v1` (GT 6.6, 9.4)

Tệp: `routes/api.php`. Chỉ đọc (trừ kiểm tra đáp án quiz), không cần đăng nhập, chỉ trả dữ liệu đã công khai.

Khai báo (tiền tố `/api` đã có sẵn trong `bootstrap/app.php`):

```php
Route::prefix('v1')->name('api.v1.')->group(function () {
    // workshops/map PHẢI khai báo trước workshops/{slug}, nếu không "map" bị hiểu là một slug
    Route::get('workshops/map', ...)->name('workshops.map');
    Route::get('workshops/{slug}', ...)->name('workshops.show');
    // ...
});
```

| Phương thức + URL | Tên route | Controller | Mô tả | Mã trạng thái | ID |
| --- | --- | --- | --- | --- | --- |
| GET `/api/v1/workshops/map?open=1` | api.v1.workshops.map | Api\V1\WorkshopMapController | Ghim bản đồ (chỉ hộ active: `workshops.approved_at` khác null và `users.status = active`, D12) | 200 | T05, B02 |
| GET `/api/v1/workshops/{slug}` | api.v1.workshops.show | Api\V1\WorkshopApiController | Thông tin vắn tắt 1 hộ | 200, 404 | B10 |
| GET `/api/v1/products?category=&workshop=&q=&page=` | api.v1.products.index | Api\V1\ProductApiController | Danh sách sản phẩm phân trang | 200 | B01 |
| GET `/api/v1/lots/{qr_token}` | api.v1.lots.show | Api\V1\LotApiController | Toàn bộ hành trình lô (mốc, ảnh, nguyên liệu) | 200, 404 | B07 |
| GET `/api/v1/quiz?limit=10` | api.v1.quiz.index | Api\V1\QuizController | Câu hỏi linh thú (không kèm đáp án) | 200 | B11 |
| POST `/api/v1/quiz/{question}/answer` | api.v1.quiz.answer | Api\V1\QuizController (`QuizQuestion $question`, binding tự trả 404) | Kiểm tra đáp án, trả giải thích | 200, 404, 422 | B11 |

Mẫu phản hồi `GET /api/v1/workshops/map`:

```json
{
  "data": [
    {
      "slug": "lo-gom-co-ba-xoan",
      "name": "Lò gốm cổ Bà Xoan",
      "lat": 20.9752,
      "lng": 105.9135,
      "is_open": true,
      "opening_hours": "08:00–17:00, T2–CN",
      "style": "traditional",
      "thumb": "/storage/uploads/workshops/1/abc_thumb.jpg",
      "short_intro": "Bốn đời giữ nghề men lam vẽ tay",
      "url": "/ho-san-xuat/lo-gom-co-ba-xoan"
    }
  ]
}
```

(Tọa độ trên chỉ là ví dụ; tọa độ thật lấy từ docs/08.)

Mẫu `GET /api/v1/quiz?limit=10`:

```json
{
  "data": [
    {
      "id": 1,
      "question": "Gốm Bát Tràng thuộc địa phương nào?",
      "options": ["Hà Nội", "Bắc Ninh", "Hải Dương", "Hưng Yên"],
      "hints": ["Gợi ý 1", "Gợi ý 2", "Gợi ý 3", "Gợi ý 4"]
    }
  ]
}
```

Mẫu `POST /api/v1/quiz/{question}/answer`:

```json
// Request
{ "answer_index": 0 }
// Response 200
{ "correct": true, "correct_index": 0, "explanation": "...", "source_url": "https://..." }
```

`answer_index: null` đánh dấu hết giờ, trả `correct: false` cùng đáp án và lời giải. `answer_index` ngoài 0–3 → 422.

### Mẫu phản hồi lỗi chung

Mọi JSON lỗi theo khuôn này:

```json
{ "message": "Yêu cầu đã chốt, không thể gửi chào giá.", "code": "QUOTE_LOCKED" }
```

Lỗi 422 dùng khuôn mặc định của Laravel (kèm `errors` theo từng trường, thông báo tiếng Việt):

```json
{
  "message": "Dữ liệu không hợp lệ.",
  "errors": { "happened_on": ["Ngày của mốc không được sớm hơn mốc trước."] }
}
```

## 9.8. Quy ước mã trạng thái HTTP (GT 1.9.5)

| Mã | Khi nào |
| --- | --- |
| 200 / 201 / 204 | Đọc thành công / tạo mới / xóa xong |
| 301 | `/qr/{token}` → `/truy-xuat/{token}` |
| 302 | Sau khi POST form thành công (mẫu Post–Redirect–Get), hoặc chưa đăng nhập |
| 401 | Gửi JSON khi tài khoản đang đăng nhập đã bị khóa/không còn `active`: `EnsureAccountActive` đăng xuất và trả `{"message": "...", "code": "ACCOUNT_INACTIVE"}` (TC04). Gửi trang web thì 302 về `/dang-nhap` |
| 403 | Đã đăng nhập nhưng sai vai trò hoặc không phải chủ dữ liệu (nghệ nhân A sửa sản phẩm của B) |
| 404 | Sai slug/token, hoặc lô chưa công khai |
| 409 | Xung đột trạng thái báo giá (T04), chỉ khi gửi JSON (AJAX/`fetch`). Gửi form web thì quay lại trang kèm lỗi (302) – D13 |
| 419 | Thiếu/hết hạn CSRF token |
| 422 | Dữ liệu không hợp lệ (kèm danh sách lỗi từng trường) |
| 429 | Đăng nhập sai quá nhiều lần |
| 500 | Lỗi server – hiện trang lỗi thân thiện, không lộ chi tiết (`APP_DEBUG=false` khi demo) |
