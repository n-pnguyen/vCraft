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

| Phương thức + URL | Tên route | Ghi chú | ID |
| --- | --- | --- | --- |
| GET/POST `/dang-nhap` | login | `throttle:5,1`; sai 5 lần khóa 15 phút; "Ghi nhớ" tạo cookie | B06 |
| POST `/dang-xuat` | logout | hủy phiên: `session()->invalidate()` + `regenerateToken()` | – |
| GET/POST `/dang-ky` | register.buyer | buyer tự kích hoạt (`status = active`) | B06 |
| GET/POST `/dang-ky-ho-san-xuat` | register.artisan | tạo tài khoản `pending` (A08) | A08 |

## 9.3. Khu nghệ nhân `/xuong` (middleware `auth`, `role:artisan`)

Tệp: `routes/artisan.php`. Mọi route kiểm tra **quyền sở hữu**: dữ liệu không thuộc xưởng của mình → 403.

| Phương thức + URL | Tên route | ID |
| --- | --- | --- |
| GET `/xuong` | artisan.dashboard | – |
| GET/PUT `/xuong/ho-so` | artisan.profile.edit / artisan.profile.update | A01, A07 |
| POST `/xuong/anh-xuong` | artisan.gallery.store | A01, T07 |
| DELETE `/xuong/anh-xuong/{image}` | artisan.gallery.destroy | A01 |
| resource `/xuong/chung-nhan` | artisan.certificates.* | A01 |
| resource `/xuong/san-pham` | artisan.products.* (index, create, store, edit, update, destroy) | A02 |
| resource `/xuong/lo-san-xuat` | artisan.lots.* | A05 |
| PATCH `/xuong/lo-san-xuat/{lot}/cong-khai` | artisan.lots.publish | C04 |
| GET `/xuong/lo-san-xuat/{lot}/in-qr` | artisan.lots.print | T02 |
| resource `/xuong/nguyen-lieu` | artisan.materials.* | A06 |
| resource `/xuong/bai-viet` | artisan.posts.* | A04 |
| GET `/xuong/bao-gia` | artisan.quotes.index | A03 |
| GET `/xuong/bao-gia/{quote}` | artisan.quotes.show | A03 |
| POST `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.store | A03, T04 |
| PUT `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.update | A03, T04 |
| DELETE `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.destroy (rút chào giá) | A03, T04 |
| PATCH `/xuong/chao-gia/{bid}/xac-nhan` | artisan.bids.confirm (chọn lô, bắt đầu sản xuất) | T03 |

Chào giá: hộ không có trong `quote_invitations` → 403; yêu cầu không ở `sent`/`bidding` hoặc quá `bidding_deadline` → 409 (xem docs/04 mục 8.2).

## 9.4. Khu người mua `/tai-khoan` (middleware `auth`, `role:buyer`)

Tệp: `routes/buyer.php`

| Phương thức + URL | Tên route | ID |
| --- | --- | --- |
| resource `/tai-khoan/yeu-cau-bao-gia` | buyer.quotes.* (sửa/xóa chỉ khi `draft`) | B03 |
| GET `/tai-khoan/yeu-cau-bao-gia/tao?ho={slug}` | buyer.quotes.create (có `?ho=` → đặt thẳng, type `direct`) | B04 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/gui` | buyer.quotes.send | T03 |
| POST `/tai-khoan/yeu-cau-bao-gia/{quote}/chot` | buyer.quotes.accept (danh sách bid + `allocated_quantity`) | B05, T04 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/da-nhan` | buyer.quotes.delivered | T03 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/huy` | buyer.quotes.cancel | T03 |

Mẫu body `POST .../chot` (JSON hoặc form):

```json
{
  "allocations": [
    { "bid_id": 12, "allocated_quantity": 3000 },
    { "bid_id": 15, "allocated_quantity": 2000 }
  ]
}
```

Tổng `allocated_quantity` ≠ `quantity` → 422; yêu cầu không còn ở `bidding` → 409.

## 9.5. Khu quản trị `/quan-tri` (middleware `auth`, `role:admin`)

Tệp: `routes/admin.php`. Giao diện Bootstrap 5 + jQuery.

| Phương thức + URL | Tên route | ID |
| --- | --- | --- |
| GET `/quan-tri` | admin.dashboard (số liệu từ StatsRepository – PDO) | C06 |
| GET `/quan-tri/duyet-ho` | admin.approvals.index (nút Duyệt gọi AJAX `ajax.admin.approvals.approve`, mục 9.6) | C01 |
| GET `/quan-tri/duyet-ho/{user}/giay-xac-nhan` | admin.approvals.proof (trả ảnh từ disk `local` bằng `Storage::disk('local')->response()`, D09) | C01 |
| PATCH `/quan-tri/duyet-ho/{user}/tu-choi` | admin.approvals.reject (bắt buộc lý do) | C01 |
| resource `/quan-tri/nguoi-dung` | admin.users.* | C01 |
| PATCH `/quan-tri/nguoi-dung/{user}/khoa` | admin.users.lock | C01 |
| PATCH `/quan-tri/nguoi-dung/{user}/mo-khoa` | admin.users.unlock | C01 |
| resource `/quan-tri/tin-tuc` | admin.news.* | C02, C03 |
| resource `/quan-tri/danh-muc` | admin.categories.* | B01 |
| GET `/quan-tri/bao-gia` | admin.quotes.index | C05 |
| POST `/quan-tri/bao-gia/{quote}/moi-them` | admin.quotes.invite | C05 |
| PATCH `/quan-tri/bao-gia/{quote}/huy` | admin.quotes.cancel | C05 |
| PATCH `/quan-tri/kiem-duyet/{type}/{id}/an` | admin.moderation.hide (`type` = `san-pham` \| `lo`) | C04 |
| PATCH `/quan-tri/kiem-duyet/{type}/{id}/hien` | admin.moderation.unhide | C04 |
| GET `/quan-tri/nhat-ky` | admin.logs.index | C06 |
| resource `/quan-tri/cau-hoi-linh-thu` | admin.quiz.* | B11 |

## 9.6. AJAX nội bộ (phiên + header `X-CSRF-TOKEN`)

Tệp: `routes/ajax.php`. Gửi kèm `Accept: application/json` để lỗi validation trả 422 JSON thay vì redirect.

| Phương thức + URL | Tên route | Trả về | Dùng ở | ID |
| --- | --- | --- | --- | --- |
| GET `/ajax/san-pham?page=2&...` | ajax.products.index | **mẩu HTML** `partials/product-grid` (GT 6.5) | Nút "Xem thêm" trang danh mục | T09 |
| GET `/ajax/goi-y?q=men+lam` | ajax.suggest | JSON 8 gợi ý (sản phẩm + hộ) | Ô tìm kiếm | B08 |
| POST `/ajax/anh` (multipart, nhiều tệp) | ajax.images.store | 201 + JSON danh sách ảnh đã resize | Upload nhiều ảnh, thanh tiến trình | T07, T08 |
| POST `/ajax/lo/{lot}/moc` | ajax.milestones.store | 201 + JSON mốc | Thêm mốc không tải lại trang | T01 |
| PUT `/ajax/moc/{milestone}` | ajax.milestones.update | 200 + JSON mốc | Sửa mốc | T01 |
| DELETE `/ajax/moc/{milestone}` | ajax.milestones.destroy | 204 | Xóa mốc | T01 |
| GET `/ajax/yeu-cau/{quote}/chao-gia` | ajax.quotes.bids | JSON danh sách chào giá | Bảng so sánh tự làm mới 15 giây | B05 |
| PATCH `/ajax/quan-tri/duyet-ho/{user}` | ajax.admin.approvals.approve | JSON | Admin duyệt bằng jQuery `$.ajax`, không tải lại trang (S1-2). Đây là route duyệt **duy nhất**, không có bản web | C01 |

Route `/ajax/...` của nghệ nhân, người mua, Admin vẫn gắn middleware `auth` + `role:` tương ứng và kiểm tra quyền sở hữu.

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
| GET `/api/v1/workshops/map?open=1` | api.v1.workshops.map | Api\V1\WorkshopMapController | Ghim bản đồ (chỉ hộ `active` và đã duyệt) | 200 | T05, B02 |
| GET `/api/v1/workshops/{slug}` | api.v1.workshops.show | Api\V1\WorkshopMapController | Thông tin vắn tắt 1 hộ | 200, 404 | B10 |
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
      "opening_hours": "8:00–17:00",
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

`answer_index` ngoài 0–3 → 422.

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
| 403 | Đã đăng nhập nhưng sai vai trò hoặc không phải chủ dữ liệu (nghệ nhân A sửa sản phẩm của B) |
| 404 | Sai slug/token, hoặc lô chưa công khai |
| 409 | Xung đột trạng thái báo giá (T04) |
| 419 | Thiếu/hết hạn CSRF token |
| 422 | Dữ liệu không hợp lệ (kèm danh sách lỗi từng trường) |
| 429 | Đăng nhập sai quá nhiều lần |
| 500 | Lỗi server – hiện trang lỗi thân thiện, không lộ chi tiết (`APP_DEBUG=false` khi demo) |
