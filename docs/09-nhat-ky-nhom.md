# 09 – Nhật ký nhóm

## 2. Quyết định thay đổi thiết kế

| # | Ngày | Quyết định | Lý do | Tài liệu / tệp bị ảnh hưởng | Người chốt |
| --- | --- | --- | --- | --- | --- |
| D01 | 29/11/2026 | Dự án nằm trong repo git hiện có (`D:\[class]\web\btl\vCraft`), không đặt ở `C:\xampp\htdocs\vcraft` như GT 10.2.2 | Repo đã gắn remote GitHub; vhost Apache trỏ thẳng vào `public/` của repo. Đã thử: `npm run build` chạy được dù đường dẫn có `[ ]` | Mục 11 HD (vhost) | TV1 |
| D02 | 29/11/2026 | Ghim `config.platform.php = 8.2.0` trong `composer.json` | Máy TV1 có XAMPP PHP 8.5; ghim để `composer.lock` vẫn cài được trên PHP 8.2 của các máy khác | `composer.json`, `composer.lock` | TV1 |
| D03 | 29/11/2026 | Dùng `@vitejs/plugin-react@^5`, không dùng bản 6 | Bản 6 yêu cầu Vite 8, Laravel 12 đi kèm Vite 7 | `package.json` | TV1 |
| D04 | 29/11/2026 | Tách `routes/web.php` thành `public.php`, `auth.php`, `artisan.php`, `buyer.php`, `admin.php`, `ajax.php`; `web.php` chỉ `require` | Tránh xung đột Git khi 3 người cùng sửa một tệp (HD 16.1) | docs/02, docs/05 | TV1 |
| D05 | 29/11/2026 | Nhóm `/xuong`, `/tai-khoan`, `/quan-tri` tạm chỉ có middleware `auth`; thêm `role:*` khi có `EnsureRole` (S1-1) | Ghi `role:*` trước khi có middleware thì route đầu tiên được thêm sẽ lỗi | `routes/artisan.php`, `buyer.php`, `admin.php` | TV1 |
| D06 | 29/11/2026 (sửa 04/12/2026) | Bỏ axios (và `resources/js/bootstrap.js`). Mỗi khu một cách gọi AJAX: (1) trang công khai, khu nghệ nhân, khu người mua → `fetch` (ES module); (2) khu Admin `/quan-tri` → jQuery `$.ajax` (GT 5.2.9); (3) upload ảnh cần thanh tiến trình → `XMLHttpRequest` + `FormData` (`upload.onprogress`, T07). Cả ba gửi header `X-CSRF-TOKEN` lấy từ `<meta name="csrf-token">`. Không dùng axios ở đâu cả | Bản 29/11 ghi "chỉ `fetch`", lệch docs/00 (S1-2 duyệt hộ bằng `$.ajax`, T07 upload bằng XHR) và docs/05 mục 9.6. `fetch` không có sự kiện tiến trình upload; Admin đã nạp jQuery theo AGENTS.md | `package.json`, `resources/js/app.js`, `resources/js/admin.js`, docs/00 (GT 4.5, 5.2.9), docs/05 mục 9.6 | TV1 |
| D07 | 29/11/2026 | Xóa script `composer dev` và gói `concurrently` | Script chạy `artisan serve` + queue, trái AGENTS.md (chạy qua vhost, không dùng queue) | `composer.json`, `package.json` | TV1 |
| D08 | 29/11/2026 | Thay `welcome.blade.php` mặc định bằng trang tạm dùng `@vite` | Trang mặc định nhúng sẵn Tailwind đã biên dịch, vi phạm quy định không dùng Tailwind | `resources/views/welcome.blade.php` | TV1 |
| D09 | 01/12/2026 | Ảnh giấy xác nhận hội viên của hộ lưu ở disk `local` (`storage/app/private/proofs/...`), chỉ Admin xem qua route riêng có `role:admin` (ví dụ `GET /quan-tri/duyet-ho/{user}/giay-xac-nhan`, trả bằng `Storage::disk('local')->response()`) – làm ở S1-1/S1-2. Seeder cũng ghi ảnh mẫu vào disk `local` (`proofs/{slug}.jpg`); `config/filesystems.php` đặt `local.serve = false` để không sinh route `storage.local` | Giấy tờ cá nhân, không được công khai (GT 8.2.5, kiểm soát truy cập; A08, C01) | `database/seeders/WorkshopSeeder.php`, đơn đăng ký hộ, trang duyệt hộ | TV1 |
| D10 | 01/12/2026 | Giữ `laravel/sanctum` và bảng `personal_access_tokens` (do `php artisan install:api` tạo, HD 3.2) dù docs/03 không liệt kê; xóa route mặc định `GET /api/user` | API `/api/v1` công khai, chỉ đọc, không dùng token; route mặc định không có tên và không có trong docs/05 | `routes/api.php` | TV1 |
| D11 | 01/12/2026 | Chốt **7 hộ mở cửa** (2 hộ chính + 5 hộ phụ), không phải 6 | Seeder và docs/08 đã thống nhất 7; TC05/TC26 chỉ cần có cả hộ mở lẫn hộ đóng (7/3 vẫn đạt) | docs/03 mục 7.6 | TV1 |
| D17 | 02/12/2026 | Test tự động dùng MySQL, CSDL `vcraft_test` (utf8mb4_unicode_ci), thay cho SQLite `:memory:` mặc định: `phpunit.xml` chỉ ghi `DB_CONNECTION=mysql`, `DB_DATABASE=vcraft_test`; `DB_USERNAME`/`DB_PASSWORD` lấy từ `.env` của mỗi máy | Migration có chỉ mục FULLTEXT mà SQLite không hỗ trợ, nên `RefreshDatabase` bị lỗi | `phpunit.xml`, AGENTS.md (mục Lệnh), docs/07 | TV1 |
| D12 | 02/12/2026 | **Hộ active** = `workshops.approved_at` khác null **và** `users.status = active` (user chủ hộ) | `workshops` không có cột trạng thái; docs/04 ghi "hộ `active`" mà không nói lấy từ cột nào. Hộ bị khóa phải biến mất khỏi lời mời và bản đồ | docs/04 mục 8.1, docs/05 mục 9.7 (`api.v1.workshops.map`) | TV1 |
| D13 | 02/12/2026 | Tạo nháp (`buyer.quotes.store`) ghi `quote_status_logs` null → `draft` + `activity_logs` (`quote_status_changed`) trong cùng giao tác. Xung đột trạng thái: form web → 302 quay lại trang kèm lỗi; JSON (AJAX/`fetch`) → 409 | Dòng thời gian trạng thái đủ từ lúc tạo (TC22); form web không hiển thị được trang 409 thân thiện, khớp cách render `InvalidQuoteTransition` ở docs/02 | docs/04 mục 8.1 + tiêu chí chấp nhận, docs/05 mục 9.3, 9.4, 9.8, docs/07 TC19, TC21 | TV1 |
| D14 | 02/12/2026 | Bỏ route web `PATCH /quan-tri/duyet-ho/{user}/duyet`; duyệt và từ chối hộ chỉ qua AJAX `ajax.admin.approvals.approve` / `ajax.admin.approvals.reject` (jQuery, không tải lại trang – S1-2) | Một đường duy nhất cho mỗi thao tác, khỏi phải viết hai bản web + AJAX | docs/05 mục 9.5–9.6, HD 9.5 | TV1 |
| D15 | 04/12/2026 | Quy đổi danh mục docs/08 → 7 danh mục docs/03 (`categories.slug`); mỗi sản phẩm chỉ có một `category_id`. **Cốc phân loại theo mục đích bán, không theo hình dáng**: cốc bán kèm dịch vụ in logo hoặc cá nhân hóa → `qua-tang-in-logo`; mọi cốc khác (cốc trà, cốc dùng hằng ngày) → `am-chen`. Tên khác: Bình lọ, chóe → `binh-lo`; Ấm chén, bộ trà, ấm chén doanh nghiệp → `am-chen`; Đồ trang trí, Gốm trang trí, đĩa cảnh, chậu cây → `gom-trang-tri`; Đồ gia dụng, Bát đĩa → `bat-dia`; Đồ thờ, Đồ thờ cúng → `do-tho-cung`; Bộ quà tặng, hộp/đĩa in logo → `qua-tang-in-logo`. "Sản phẩm độc bản" không phải danh mục (cột `products.is_unique`); "Đơn hàng số lượng lớn" không phải danh mục | Bảng quy đổi trước đây chỉ nằm trong comment `WorkshopSeeder`; docs/08 dùng tên ngoài 7 danh mục. Cần quy tắc AI áp dụng được ngay khi seed 300 sản phẩm (S3-5) | docs/08 mục 2.1, 3.1, 3.5 (Cốc logo Dáng Trụ, Cốc Men Xanh Rêu → Quà tặng in logo – TV3 sửa); `WorkshopSeeder` không đổi; seeder sản phẩm S3-5 | TV1, TV3 |
| D16 | 02/12/2026 | Ảnh giấy xác nhận hội viên (đơn đăng ký hộ) **không** đi qua `ImageService`: Form Request `image\|mimes:jpeg,png\|max:5120`; lưu bằng `$file->store("proofs/{workshop_id}", 'local')` (Laravel 12 → `storage/app/private/proofs/...`, đúng D09), ghi `workshops.membership_proof_path`, không resize, không tạo bản ghi `images`. Lưu trong `DB::transaction` sau khi tạo workshop; giao tác lỗi thì `Storage::disk('local')->delete($path)`. Chỉ xem qua `admin.approvals.proof`. AGENTS.md ghi ngoại lệ ở mục CẤM | `ImageService` (S1-5) dành cho ảnh công khai: resize, disk `public`, morph `images`. Thêm chế độ riêng tư làm S1-5 phình ra và S1-1 phải chờ hạn 04/12. (D15 đã dành cho bảng quy đổi danh mục) | AGENTS.md, `ArtisanApplicationController`, `ArtisanApplicationRequest` | TV1 |
| D20 | 04/12/2026 | Mở khóa tài khoản ghi action riêng `user_unlocked`, không dùng `user_locked` kèm `meta.locked = false` | Trang nhật ký (S3-3) lọc theo `action` và dashboard đếm `WHERE action = 'user_locked'`; nếu dùng meta thì lần mở khóa bị hiện và đếm thành "khóa". `activity_logs.action` là VARCHAR(50), không cần migration | docs/03 (`activity_logs`), docs/04 mục 8.3 bước 6, `UserAccountService` | TV1 |
| D18 | 04/12/2026 | Trang tin tức công khai (`news.index`, `news.show` – `Public\NewsController`) do **TV2** làm, gộp vào S2-7. TV1 (S2-4) chỉ làm Admin CRUD tin tức `admin.news.*` + ảnh qua `ImageService` | docs/00 giao trùng: S2-4 ghi "trang tin tức công khai" cho TV1, còn bảng vai trò TV2 và cột TV2 Sprint 2 cũng ghi "tin tức". Trang công khai dùng layout + CSS của TV2 | docs/00 Mục 5.2 (Sprint 2), Mục 12.2 (S2-4, S2-7) | TV1 |
| D19 | 04/12/2026 | **Không sửa `vite.config.js` khi thêm trang.** `input` gồm 5 entry chung (`resources/css/app.css`, `resources/js/app.js`, `resources/css/admin.css`, `resources/js/admin.js`, `resources/js/mascot/main.jsx`) và tự quét bằng `node:fs` có sẵn: mọi `.css` trong `resources/css/pages/`, mọi `.js` trong `resources/js/pages/` và `resources/js/admin/` tự thành entry. Quy tắc: (1) CSS riêng trang ở `resources/css/pages/<ten-trang>.css`; JS riêng trang ở `resources/js/pages/<ten-trang>.js`, trang Admin ở `resources/js/admin/<ten-trang>.js`; Blade nạp bằng `@push` + `@vite(...)`. (2) Module dùng chung (`upload.js`, `map.js` dùng cho cả trang chủ lẫn bản đồ nhỏ ở showroom…) đặt ngoài `pages/` và được `import`, không thành entry. (3) `app.js` chỉ chứa thứ cần trên mọi trang (menu, nút sáng/tối); `upload.js` import trong `app.js` vẫn được vì tự gắn vào `[data-image-upload]`, trang không có ô upload thì không làm gì. (4) Muốn đổi `vite.config.js` thì làm PR riêng chỉ sửa tệp đó. Thêm tệp mới khi đang chạy `npm run dev` thì phải tắt và chạy lại | Mỗi trang một entry thì đúng (docs/06), nhưng một dòng `input` chứa 2–3 entry; S1-3, S1-4 nhét `home.css`, `workshops.css`, `map.js` vào dòng đầu, và S1-3, S1-4, B06 sửa lại cả 4 dòng và xóa comment, nên Git báo xung đột dù thêm tệp khác nhau. `resources/js/map.js` lại nằm ngoài `js/pages/`. Không cài thêm gói. Đã thử trên main: `npm run build` chạy được, manifest đủ 9 entry như cấu hình cũ | `vite.config.js` (PR riêng `fix/S1-2-vite-tu-dong-entry`, merge trước), docs/06 mục 10.2; S1-3 đổi `resources/js/map.js` → `resources/js/pages/home.js` | TV1 |
| D21 | 04/12/2026 | **Ảnh mẫu cho seeder.** (1) TV3 để ảnh nguồn trong `database/seeders/images/` (commit vào git; không tải từ mạng khi seed, không để trong `storage/`). Tên tệp đúng docs/08 (`ba-xoan-*.jpg`, `ong-ly-*.jpg`, `ho-phu-*.jpg`), JPEG, ưu tiên ảnh ngang, cạnh dài thu về 1600px (bản gốc tối thiểu 1200px), mỗi tệp ≤ 500 KB. Kèm `database/seeders/images/manifest.json`: mảng `{file, owner, key, sort, alt, author, license, source}`; bây giờ chỉ dùng `owner = "workshop"`, `key` = slug hộ, `sort = 0` là ảnh đại diện; S3-5 dùng lại manifest này với `owner = "lot_milestone"` (`key = "BT-2026-0001#3"`, tức mã lô + `sort_order` của mốc) và `owner = "product"` (`key` = slug sản phẩm). Cùng thư mục có `CREDITS.md` (tác giả, giấy phép, URL trang tệp, ghi "đã thu nhỏ"). (2) Mỗi hộ đã duyệt có ít nhất 1 ảnh: 2 hộ chính dùng 16 ảnh docs/08 mục 2.3, 3.3; 8 hộ phụ TV3 tìm ảnh Commons CC BY/CC BY-SA riêng cho `ho-phu-*.jpg` và ghi nguồn vào docs/08 mục 4; hộ nào chưa tìm được thì tạm dùng lại một ảnh của hộ chính (ghi rõ trong manifest), thay ở S3-5. (3) TV1 viết `Database\Seeders\WorkshopImageSeeder`, gọi ngay sau `WorkshopSeeder`: xóa thư mục `uploads/workshops` trên disk `public`; đọc manifest; mỗi dòng tạo `new UploadedFile($path, $file, 'image/jpeg', null, true)` rồi gọi `ImageService::store($upload, $workshop, 'workshops')`, sau đó ghi lại `alt` theo manifest; ảnh lưu theo thứ tự `sort`. Thiếu tệp hoặc slug không tồn tại thì ném lỗi rõ tên tệp. **Không sửa `ImageService`**, không ghi thẳng vào bảng `images`. (4) Hiển thị ghi công tác giả trên giao diện (trang nguồn ảnh hoặc chú thích) làm ở S3-2 (TV2), URL chốt sau | S1-4 cần "10 hộ có ảnh" nhưng seed đang có 0 ảnh. docs/08 mục 0.2 đã yêu cầu ảnh đi qua `ImageService` nhưng chưa nói tệp nguồn để đâu. Tải từ Wikimedia lúc seed sẽ hỏng khi máy demo không có mạng hoặc bị chặn. Manifest tách nội dung (TV3) khỏi code seeder (TV1) để hai người không sửa chung tệp; CC BY-SA bắt buộc giữ tên tác giả và giấy phép | `database/seeders/images/` (mới), `WorkshopImageSeeder` (mới), `DatabaseSeeder`, docs/08 mục 0.2 và 4, docs/02 (danh sách seeder); S1-4, S2-5, S3-5 | TV1, TV3 |
| D22 | 06/12/2026 | **Định dạng giờ mở cửa** `workshops.opening_hours` = `HH:MM–HH:MM, <ngày>` (gạch nối là dấu – U+2013, sau dấu phẩy có một dấu cách), ví dụ `08:00–17:30, T2–CN`. Giờ 2 chữ số dạng `HH:MM`, nằm trong 06:00–22:00, giờ mở < giờ đóng. Ngày chỉ được chọn một trong 4 giá trị: `T2–CN`, `T2–T7`, `T2–T6`, `T7–CN`. Cột vẫn null được (hộ chưa khai) | Cột VARCHAR tự do nên mỗi form gõ một kiểu (placeholder đang lẫn `8:00` và `08:00`), docs/03 và docs/05 ví dụ khác seeder/docs/08; cố định định dạng để popup bản đồ (B02) và trang hộ hiển thị đồng nhất. Không đổi kiểu cột, không cần migration | docs/03 (`workshops.opening_hours`), docs/05 mục 9.7 và docs/00 (ví dụ JSON `api.v1.workshops.map`); sau đó: Form Request `ArtisanApplicationRequest`, `UpdateProfileRequest`, `Admin\StoreArtisanAccountRequest` (A07), placeholder ở `register-artisan`, `admin/users/create` | TV1 |
| D23 | 08/12/2026 | `quote_requests.description` chỉ là **văn bản** (S2-1); người mua có thể dán link ảnh mẫu vào nội dung. Ảnh đính kèm để sau: nếu làm thì thêm `QuoteRequest` vào danh sách `imageable` của bảng `images`, không cần migration vì `imageable_type` là VARCHAR | docs/03 ghi "yêu cầu kỹ thuật, ảnh mẫu" dễ khiến AI sinh form upload; thêm ảnh kéo theo sửa model, docs/03 và luồng upload của `ImageService` (TV3), vượt phạm vi S2-1. Hiển thị bằng `{{ }}` + CSS `white-space: pre-line`, không dùng `{!! !!}` | docs/03 mục 7.3 (`quote_requests.description`), `StoreQuoteRequestRequest` (`max:5000`), `resources/views/buyer/quotes/show.blade.php` | TV1 |
| D24 | 09/12/2026 | (1) Rút chào giá ghi `activity_logs` action mới `bid_withdrawn`, meta `{quote_request_id}`. (2) Quy ước người thực hiện: `quote_status_logs.actor_id` = người chịu trách nhiệm nghiệp vụ (null = hệ thống); `activity_logs.user_id` = người gửi request (ví dụ `sent` → `bidding` ghi hộ gửi chào giá đầu tiên); chuyển do hệ thống thêm `"by": "system"` vào meta để trang nhật ký (S3-3) hiện "Hệ thống" | (1) C06 yêu cầu ghi hành động quan trọng; đi cặp với `bid_submitted`; là bằng chứng khi tranh chấp "hộ rút sát giờ". Không cần migration vì `action` là VARCHAR(50), giống D20. (2) docs/04 ghi "actor null = hệ thống" ngay trên lời gọi `ActivityLogger`, nhưng `ActivityLogger` lấy `Auth::user()` khi actor null nên docs và code lệch. Chọn sửa docs + thêm meta, không đổi chữ ký `ActivityLogger` (đổi sẽ động tới đăng nhập, duyệt hộ… ngoài S2-2) | docs/03 (`activity_logs`), docs/04 mục 8.2 (mẫu code), docs/02 (`QuoteStateMachine`, `BidService`); `QuoteStateMachine::transition()`, `BidService::withdraw()` | TV1 |
| D25 | 10/12/2026 | **S2-3 so sánh và chốt chào giá.** (1) JS trang đặt ở `resources/js/pages/quote-compare.js` (HD ghi `resources/js/quote-compare.js`); `resources/js/api-client.js` là module dùng chung được import. (2) Bảng so sánh tự làm mới 15 giây khi yêu cầu ở `sent` **hoặc** `bidding`, ngừng khi trạng thái khác. JSON `ajax.quotes.bids` không đưa chào giá `withdrawn`. (3) Chốt: `AcceptBidsRequest` kiểm tra mảng, không trùng, thuộc yêu cầu, ≥ 1, tổng = `quantity` (422). Trong `$work` sau `lockForUpdate()`: bid đã rút → `InvalidQuoteTransition` (409/302), vượt `quantity_offered` → `ValidationException` (422). Chỉ bid `submitted` còn lại → `rejected`, `withdrawn` giữ nguyên. (4) Hộ xác nhận: chọn được mọi lô của xưởng mình trừ lô `hidden_by_admin` (lô chưa công khai vẫn chọn được); bid không phải của hộ hoặc không được chọn → 403; lô không hợp lệ → 422; xác nhận lần 2 → 409/302. (5) Sau `delivered` chỉ hiện QR của lô `is_public` (và không bị ẩn), lô khác ghi "Hành trình lô đang được cập nhật" | (1) D19: chỉ tệp trong `resources/js/pages/` mới thành entry Vite. (2) TC17 cần bảng tự hiện chào giá đầu tiên, lúc đó yêu cầu còn `sent`. (3) Hộ rút sát giờ là xung đột trạng thái (dữ liệu trên màn hình đã cũ), còn vượt số lượng là dữ liệu sai; kiểm tra dưới khóa để không chốt theo dữ liệu cũ (T04). (4) Lô thường chưa đủ C04 lúc bắt đầu sản xuất; lô bị ẩn không được gắn vào đơn. (5) `/truy-xuat/{token}` trả 404 với lô chưa công khai | docs/02 (`BidDecisionService`, cây thư mục JS), docs/05 mục 9.4; `BidDecisionService`, `AcceptBidsRequest`, `ConfirmBidRequest`, `quote-compare.js` | TV1 |
| D26 | 12/12/2026 | **S2-4 tin tức và giám sát báo giá.** (1) `admin.news.*` là resource `->except(['show'])`. (2) `is_featured` chỉ cho chuyên mục `xuc_tien`; chuyên mục khác server luôn đặt false, form khóa ô "Nổi bật". (3) Công bố: bật lần đầu ghi `published_at = now()`, đã công bố thì giữ ngày cũ, tắt → null (bản nháp). (4) Trang giám sát `admin.quotes.index` không hiện yêu cầu `draft`; Admin chỉ hủy được yêu cầu `sent`/`bidding` (qua `QuoteStateMachine::cancel()`), trạng thái khác → 409 JSON / 302 form. (5) "Mời thêm hộ" chỉ cho yêu cầu `type = open`, `status` ∈ {sent, bidding} và chưa quá `bidding_deadline`; yêu cầu `direct` ẩn nút, server trả 409/302 (B04). Được mời mọi hộ active (D12) chưa có trong `quote_invitations`, hộ cùng danh mục xếp lên đầu. Không đổi trạng thái nên không gọi `transition()`, nhưng chạy trong giao tác, `lockForUpdate()` dòng yêu cầu rồi mới kiểm tra; loại hộ đã được mời trước khi `attach` (unique `quote_request_id` + `workshop_id`) để không lỗi 500. (6) Mời ghi `activity_logs` action mới `workshop_invited` (meta `workshop_ids`), không cần migration | (1) Admin xem tin ở trang công khai `news.show` (D18). (2) C03 và TC25 chỉ yêu cầu tin "Xúc tiến" nổi bật; trang chủ không phải lọc lại. (3) Sửa tin đã đăng không làm tin nhảy lên đầu. (4) Nháp là việc riêng của người mua (docs/04 mục 8.2), chưa gửi cho ai. Bảng 8.1 chỉ cho hủy trước khi chốt. (5) Đặt thẳng một hộ (B04) mà mời thêm hộ khác là trái ý người mua; hộ mời sau hạn cũng không chào giá được (`BidService::isOpen`); hai Admin mời cùng lúc không được làm hỏng ràng buộc unique (T04). (6) C06 ghi hành động quan trọng; `action` là VARCHAR(50), giống D20, D24 | docs/02 (`NewsService`, `QuoteMonitorService`), docs/03 (`activity_logs.action`), docs/05 mục 9.5 (`admin.news.*`, `admin.quotes.*`); `Admin\NewsController`, `Admin\QuoteMonitorController`, `NewsService`, `QuoteMonitorService` | TV1 |
| D27 | 13/12/2026 | C04 phần Admin ẩn/hiện sản phẩm, lô do TV3 làm trọn (route, service, controller, giao diện Bootstrap, test); TV1 review và thêm mục menu "Kiểm duyệt" trong S2-4. Thêm GET `/quan-tri/kiem-duyet` (`admin.moderation.index`) và action `content_hidden`/`content_unhidden`. | Điều kiện công khai lô đã xong ở S1-8; TV1 đang làm S2-4; tránh hai người cùng sửa layout admin. | docs/05, docs/03 | TV3 |
| D28 | 14/12/2026 | **S3-3 thống kê, nhật ký, nhập hộ.** (1) "Số hộ theo trạng thái" trên dashboard = `workshops` INNER JOIN `users` (`role = artisan`) đếm theo `users.status` (pending/active/locked/rejected), luôn đủ 4 dòng, trạng thái chưa có = 0; yêu cầu báo giá cũng đủ 7 trạng thái. (2) Đăng nhập sai 24h tính mốc `now()->subDay()` ở PHP, không dùng `NOW()` của MySQL. Cảnh báo đỏ khi > 20 lần. (3) Nhật ký lọc bằng `?hanh-dong=&tu-ngay=&den-ngay=` (Form Request, lỗi → 302 về trang kèm lỗi); "đến ngày" tính hết ngày (`created_at < đến ngày + 1`). Danh sách action ở `ActivityLog::ACTIONS` (đúng docs/03 + `workshop_invited`). (4) `tools/import_workshops.php` cho kết quả giống `UserAccountService::createArtisan`: user artisan `active`, hộ `approved_at` = lúc nhập, `approved_by` = admin id nhỏ nhất (không có admin thì dừng); cột `categories` (slug cách nhau `|`, ≥ 1) và `opening_hours` (tùy chọn, D22); tọa độ bắt buộc, trong vùng làng; email/slug không trùng trong CSDL và trong tệp; cả tệp một giao tác. Mật khẩu tạm `bin2hex(random_bytes(6))` in ra CLI một lần, băm `password_hash(..., PASSWORD_BCRYPT)`. (5) CSV lỗi tách riêng `tools/data/workshops-loi.csv`; TV3 sửa lời TC30 ở docs/07 | (1) `workshops` không có cột trạng thái; INNER JOIN + `role` khớp D12; đủ dòng để dashboard không thiếu hàng khi chưa có dữ liệu. (2) `created_at` ghi theo múi giờ app (Asia/Ho_Chi_Minh), MySQL có thể khác múi giờ; test 20/21 lần dùng `travel()`. (3) Trang GET không trả 422; tránh bỏ sót log của ngày cuối. (4) Hai đường tạo hộ cho cùng kết quả; hộ không có danh mục thì không đăng được sản phẩm; để `pending` thì hộ không có giấy xác nhận vẫn phải chờ duyệt. (5) Giữ `workshops.csv` luôn nhập được để demo | docs/02 (`StatsRepository`), docs/07 (TC30); `StatsRepository`, `Admin\DashboardController`, `Admin\ActivityLogController`, `ActivityLogFilterRequest`, `ActivityLog::ACTIONS`, `tools/import_workshops.php` | TV1 |

## Nhật ký tự động (Claude)

### 30/11/2026 – Sprint 0
- Đã làm:
  - S0-1 (TV1, n-pnguyen): khởi tạo Laravel 12 (1c56c74), bỏ Tailwind + tách route 6 tệp (8ff3fc3), gỡ concurrently (64f23fe), migration 19 bảng nghiệp vụ + 16 model (943388c), đưa AGENTS.md/CLAUDE.md về gốc (d962442, a7c3a76); merge vào main ở debb16b (merge cục bộ, không qua PR).
  - Docs (TV1): docs/03-co-so-du-lieu.md (9100f63), docs/02-kien-truc.md (b71467d), docs/09 (6ea40df); nội dung docs/09 bị xóa ở c4f14b6 (bản đầy đủ ở 0100ade).
- Đang làm:
  - S0-3 (TV2, Tda2611): nhánh `thu`, PR #1 – docs/06-giao-dien.md + 9 wireframe (a0885dd, d309157), chờ duyệt.
  - S0-4 (TV3, thuir184): nhánh `thuy`, PR #2 – docs/01-yeu-cau.md, 07-kiem-thu.md, 08-noi-dung-mau.md (a5d038f, e239551, 9489050), chờ duyệt.
- Trễ so với lịch: không (hạn Sprint 0 là 02/12). Chưa bắt đầu: S0-2 (seeder), phần code S0-3 (base.css, layouts/public, trang lỗi), docs/04, docs/05.
- Quyết định/thay đổi thiết kế phát hiện được: D01–D08 (ghim PHP 8.2 trong composer.json, plugin-react ^5, tách route 6 tệp, bỏ axios dùng fetch, bỏ composer dev/concurrently, thay welcome.blade.php) ghi ở 0100ade, đã bị xóa khỏi tệp này ở c4f14b6; docs/06 (PR #1) đề xuất thêm mục menu "Khám phá cùng linh thú" `/kham-pha` bên cạnh widget nổi.
- Việc ngày mai: TV1 duyệt + merge PR #1, #2; S0-2 trên `feature/S0-2-seeders`; docs/04 + docs/05 trên `docs/S0-1-luong-nghiep-vu-route`. TV2 S0-3 base.css + layout trên `feature/S0-3-layout-base-css` (sau khi PR #1 merge). TV3 ảnh + nội dung 2 hộ trên `docs/S0-4-anh-noi-dung-2-ho` (sau khi PR #2 merge).

### 01/12/2026 – Sprint 0
- Đã làm:
  - S0-2 (TV1, n-pnguyen): seeder khung + factory Product/Lot/Milestone (09a09f2, 993c784 – đẩy thẳng lên main), sửa mã lô, quan hệ ngược, hộ chờ duyệt, bỏ `/api/user`, D09–D11 (PR #5: a4e4c00, 20af8b0).
  - docs/04 + docs/05 (TV1): PR #4 (3070f1d, 057359b).
  - S0-3 code (TV2, Tda2611): base.css, layout.css, `layouts/public.blade.php`, trang lỗi 403/404/419/500 (PR #6, 0d328b6).
  - PR #1 (`thu`), #2 (`thuy`), #3 (nhật ký) đóng do merge cục bộ rồi đẩy lên main (5ff6c6a, 47297d1, bf2da71, 2ca7954).
  - Chạy thử trên MariaDB: `migrate:fresh --seed` không lỗi; 15 user (1 admin, 10 artisan active + 1 pending, 3 buyer), 11 hộ (7 mở cửa), 7 danh mục, 20 lô, 120 mốc, 50 sản phẩm, 0 lô nguyên liệu, 0 lô công khai; mã lô không trùng; hộ chờ duyệt không có lô. `route:list`: 5 route (`home`, `sanctum.csrf-cookie`, `storage.local`, `storage.local.upload`, `up` không tên).
- Đang làm: không có nhánh nào đang mở trên remote.
- Trễ so với lịch: chưa (hạn Sprint 0 là 02/12). Còn lại của S0-4: nguồn/giấy phép 17 ảnh mốc trong docs/08.
- Vi phạm quy trình Git: commit thẳng main (09a09f2, 993c784), merge cục bộ rồi đẩy (2ca7954, 5ff6c6a); PR #4, #5, #6 tự merge không có Approve; nhánh `thu`, `thuy` đặt theo tên người (đã xóa).
- Điểm chưa đồng nhất (Cao 1 · Trung bình 21 · Thấp ~45), các mục chính:
  - [Cao] migration 000015 `quote_status_logs.quote_request_id` chặn xóa → xóa yêu cầu nháp (có log null→draft) lỗi FK; cần `cascadeOnDelete` bằng migration mới – TV1.
  - [TB] D09: WorkshopSeeder lưu giấy xác nhận ở disk `public`, `config/filesystems.php` `local.serve = true` sinh route `storage.local` – TV1.
  - [TB] docs/04: "hộ `active`" nhưng `workshops` không có cột trạng thái; chưa ghi log khi tạo nháp; 409 vs 302 cho form web (docs/04, docs/07 TC20–21) – TV1, TV3.
  - [TB] docs/05: mục 9.2–9.6 thiếu cột Controller, bảng AJAX thiếu middleware; bỏ route web duyệt hộ chưa ghi docs/09; D06 "chỉ fetch" lệch admin `$.ajax` + XHR upload – TV1.
  - [TB] docs/00 trong repo cũ hơn Claude Doc rev 30 ở Mục 5.2 (S2-2 thuộc TV1); trang tin tức công khai giao cho cả TV1 (S2-4) và TV2 – TV1, cần chốt.
  - [TB] docs/07 thiếu ca cho A04, B09, B12, C06, G05, T05, T06; TC07 ghi T08 (đúng là T07); TC14/29/30 ghi số mục GT thay ID – TV3.
  - [TB] docs/08 dùng tên danh mục ngoài 7 danh mục chuẩn ("Đồ trang trí", "Cốc", "Đồ thờ"…); 17 ảnh mốc chưa có nguồn; docs/01 tham chiếu "Mục N" nhầm sang mục của chính docs/01 – TV3.
  - [TB] Layout: chưa có `@stack('styles'/'scripts')`, menu thiếu `@auth/@guest`, Bản đồ, Tìm kiếm, Đăng ký; components.css rỗng; chưa có `layouts/workspace` và chưa task nào nhận – TV2.
- Quyết định/thay đổi thiết kế phát hiện được: D09–D11 (01/12); bỏ route web `PATCH /quan-tri/duyet-ho/{user}/duyet`, chỉ duyệt qua AJAX (docs/05, chưa có mục D); bảng quy đổi danh mục docs/08 → 7 danh mục nằm trong comment WorkshopSeeder (chưa có mục D); trang `/kham-pha` đã có trong docs/05, docs/06.
- Việc ngày mai (02/12, ngày cuối Sprint 0):
  - TV1: `fix/S0-1-quote-log-cascade`, `fix/S0-2-proof-private-disk`, `docs/S0-1-dong-bo-04-05`; bật branch protection cho main; chuẩn bị `feature/S1-1-A08-xac-thuc-phan-quyen`.
  - TV2: `fix/S0-3-layout-stack-menu` (stack, menu auth/guest, components.css, BOM welcome, docs/06); `feature/S0-3-layout-workspace` nếu nhóm chốt giao cho TV2.
  - TV3: `docs/S0-4-sua-07-08` (ca kiểm thử còn thiếu, ID sai, danh mục chuẩn, nguồn ảnh); chuẩn bị `feature/S1-5-T08-image-service` (hạn chốt ImageService 04/12).

### 02/12/2026 – Sprint 0
- Đồng bộ docs/00 Mục 5.2 theo HD rev 30 (Sprint 2: hộp thư báo giá + chào giá phía nghệ nhân thuộc TV1, TV3 nhận điều kiện công khai lô); không phải quyết định mới, Mục 12.2 đã ghi S2-2 thuộc TV1. Sửa "6 hộ mở cửa" thành 7 trong docs/00 (D11).
- D15 để dành cho bảng quy đổi danh mục docs/08 → 7 danh mục (hiện chỉ có trong comment WorkshopSeeder); chờ chốt "Cốc" cùng TV3.
- Đã làm (merge vào main qua PR):
  - S0-3 (TV2, Tda2611): stack `styles`/`scripts` + menu `@auth`/`@guest` (PR #9, 907930a); `layouts/workspace.blade.php` + `pages/workspace.css` (PR #10, dd6dc75).
  - S0-4 (TV3, thuir184): ảnh + dữ liệu seed 2 hộ (PR #8, 272e63b); đồng bộ docs/01, 07, 08 – ca kiểm thử còn thiếu, danh mục chuẩn (PR #11, 9ded478).
  - S0-1 (TV1, n-pnguyen): migration mới `2026_12_02_000001` cho `quote_status_logs.quote_request_id` xóa theo (PR #12, 4885670).
  - Chạy thử trên MariaDB 10.11 (main ddfd56d): `migrate:fresh --seed` không lỗi; 15 user, 11 hộ (7 mở cửa), 7 danh mục, 20 lô (BT-2026-0005…), 120 mốc, 50 sản phẩm; mã lô không trùng; hộ chờ duyệt không có lô. `npm run build` đạt.
- Đang làm (PR mở, chưa có review):
  - TV1: #14 `fix/S0-2-proof-private-disk` (D09), #15 `docs/S0-1-dong-bo-04-05` (D12–D14, docs/00 Mục 5.2), #16 `feature/S1-1-A08-xac-thuc-phan-quyen` (S1-1, D16; chứa luôn commit của #15), #17 `fix/S0-1-phpunit-mysql-v2` (D17).
  - TV3: #13 `feature/S1-5-T08-image-service` (S1-5; 9/9 test đạt với SQLite).
  - Thử gộp cả 5 PR: chỉ #17 xung đột ở docs/09 (dòng D16/D17).
- Trễ so với lịch: không. Sprint 0 xong phần chính; S1-1 và S1-5 bắt đầu sớm.
- Điểm chưa đồng nhất (Cao 2 · Trung bình 6 · Thấp 8):
  - [Cao] `tests/ImageTestCase.php` (#13) tự `Schema::create` bảng; với cấu hình D17 (#17, MySQL `vcraft_test`) cả bộ test lỗi "Table 'users' already exists". Chuẩn theo D17: dùng `RefreshDatabase` + migration thật – TV3.
  - [Cao] `POST /ajax/anh`: docs/05 ở #15 ghi `owner_type`/`owner_id`, kiểm tra sở hữu, `Artisan\ImageUploadController`, `auth` + `role:artisan`, `max:8192`; code #13 là `Ajax\ImageController`, luôn gắn ảnh vào workshop, chỉ `auth`, `max:10240`. Chuẩn: docs/05 (#15) cho owner/role/controller, `max:10240` theo HD 12.3 – TV3 sửa code, TV1 sửa số trong docs/05; cần chốt.
  - [TB] D09 chưa áp dụng trên main (seeder vẫn disk `public`, route `storage.local` còn) – chờ #14 – TV1.
  - [TB] D12–D14 và docs/00 Mục 5.2 chỉ có trên #15; main còn lệch HD rev 30 – TV1.
  - [TB] docs/08 Mục 4: "Nhà gốm Bình Minh" = Ấm chén + Quà tặng in logo; WorkshopSeeder chỉ `qua-tang-in-logo`. docs/08 đã quy "Cốc" → Ấm chén nhưng D15 chưa ghi – TV1 (cùng TV3).
  - [TB] D06 "chỉ dùng fetch" lệch `$.ajax` (Admin, docs/05) và XHR (`upload.js`, HD 12.3) – TV1.
  - [TB] Trang tin tức công khai: HD 12.2 giao S2-4 (TV1), HD 5.2 ghi cả cột TV2 – chưa chốt – TV1.
  - [TB] #17 và #16 cùng thêm dòng cuối bảng D ở docs/09 → xung đột khi merge – TV1.
- Quyết định/thay đổi thiết kế phát hiện được: D12–D14 (#15), D16 giấy xác nhận không qua ImageService + ngoại lệ trong AGENTS.md (#16), D17 test dùng MySQL (#17), D09 sửa nội dung (#14), D15 để dành cho quy đổi danh mục; docs/06 thêm quy ước `@push` + `@vite` cho CSS/JS từng trang; `layouts/workspace` do TV2 làm. Ghi chú tay của TV1 cho ngày này nằm ở #15, khi merge gộp vào mục này.
- Việc ngày mai (03/12, ngày 1 Sprint 1):
  - TV1: merge theo thứ tự #14 → #15 → #16 → #17 (sau review); ghi D06, D15, tin tức trên `docs/S0-1-chot-d06-d15`; seeder Bình Minh trên `fix/S0-2-seed-danh-muc-binh-minh`; bật branch protection; S1-2 trên `feature/S1-2-C01-duyet-ho-admin`.
  - TV2: review #13, #16; S1-3 trên `feature/S1-3-B10-trang-chu-ban-do`.
  - TV3: sửa #13 (test + hợp đồng upload) trên chính `feature/S1-5-T08-image-service`; sau khi #13 merge: S1-6 trên `feature/S1-6-A01-ho-so-xuong`.

### 03/12/2026 – Sprint 1
- Đã làm (merge vào main qua PR):
  - S1-1 (TV1, n-pnguyen): PR #14 (D09), #15 (D12–D14), #16 (đăng nhập, đăng ký, đơn đăng ký hộ, middleware role), #17 (D17, test dùng MySQL) merge tối 02/12.
  - S1-5 (TV3, thuir184): ImageService + `POST /ajax/anh` + upload.js (PR #13, 3f21927), khớp docs/05 mục 9.6 (`owner_type`/`owner_id`, `auth` + `role:artisan`, `max:10240`).
  - S0-2 (TV1): thêm danh mục `am-chen` cho Nhà gốm Bình Minh (PR #19, 87bdfb7).
  - Chạy thử trên MariaDB 10.11 (main 8db3aae): `migrate:fresh --seed` không lỗi; 15 user (1 admin, 10 artisan active + 1 pending, 3 buyer), 11 hộ (10 đã duyệt, 7 mở cửa), 7 danh mục, 20 lô (mã không trùng), 120 mốc, 50 sản phẩm; hộ chờ duyệt không có lô; Bình Minh = `am-chen`, `qua-tang-in-logo`. `route:list` 13 route. `npm run build` đạt; `php artisan test` 13/13 đạt trên `vcraft_test`.
- Đang làm:
  - TV1: S1-2 PR #21 `feature/S1-2-C01-duyet-ho-admin` (duyệt/từ chối AJAX, xem giấy xác nhận; 9/9 test đạt). Chưa có phần "quản lý người dùng (tạo hộ, khóa/mở)" của S1-2.
  - TV2: `feature/S1-3-B10-trang-chu-ban-do` (trang chủ, bản đồ Leaflet, `api.v1.workshops.map`; chưa mở PR); `feature/B06-cai-dat-tai-khoan` (cài đặt tài khoản người mua, chế độ tối, menu tài khoản; chưa mở PR, không thuộc task nào trong HD 12.2).
  - TV3: S1-6 `feature/S1-6-A01-ho-so-xuong` (hồ sơ xưởng, ảnh xưởng, chứng nhận; 18/18 test đạt; chưa mở PR).
- Trễ so với lịch: không (Sprint 1 đến 08/12). Việc của 03/12 chưa làm: ghi D06/D15/tin tức (PR #20 đóng vì chứa nhầm commit seeder), bật branch protection.
- Vi phạm quy trình Git: PR #13, #18, #19 merge không có review Approve (#19 tự merge); main chưa bật branch protection; nhánh `docs/S0-1-chot-d06-d15` trỏ vào commit đã merge, chưa xóa; nhánh `feature/B06-cai-dat-tai-khoan` đặt theo ID yêu cầu, không theo mã task.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 8 · Thấp 5):
  - [TB] `vite.config.js`: mỗi nhánh sửa cùng một dòng `input` → xung đột main↔S1-3, B06↔S1-6, S1-3↔B06. Đề xuất mỗi entry một dòng – TV1, cần chốt.
  - [TB] `routes/ajax.php`: PR #21 xung đột với main (route `ajax.images.store` của S1-5) – TV1.
  - [TB] S1-6 thêm `ImageService::storeDocumentImage()` (ảnh chứng nhận, lưu `uploads/certificates/{id}`), docs/02 mục 3 chưa có – TV3 (TV1 duyệt docs/02).
  - [TB] Nhánh B06: cài đặt tài khoản, chế độ tối (`[data-theme="dark"]` trong base.css) không có trong docs/01, docs/06, docs/09; docs/05 mục 9.4 gắn nhầm ID B06 (B06 = khách xem không cần tài khoản) – TV2, cần chốt.
  - [TB] S1-3 `WorkshopMapService`: `thumb` lấy ảnh đầu mà không `orderBy('sort_order')` (docs/03: ảnh đầu tiên = ảnh đại diện) – TV2.
  - [TB] D06 "chỉ dùng fetch" lệch `$.ajax` (Admin, #21) và XHR (`upload.js`, đã trên main) – TV1.
  - [TB] D15 (quy đổi danh mục docs/08 → 7 danh mục) chưa ghi docs/09 – TV1.
  - [TB] Trang tin tức công khai: HD 12.2 giao S2-4 (TV1), HD 5.2 ghi cả TV2 – chưa chốt – TV1.
- Quyết định/thay đổi thiết kế phát hiện được: ảnh chứng nhận dạng ảnh đi qua `ImageService::storeDocumentImage()` (1 cỡ 1600px, không tạo bản ghi `images`), PDF lưu thẳng disk `public` (S1-6); duyệt/từ chối hộ trả 409 `ARTISAN_NOT_PENDING` khi đơn đã được xử lý, từ chối đổi `users.status = rejected` (#21, docs/02); chế độ tối + menu tài khoản trong `layouts/public` (nhánh B06, chưa có mục D).
- Việc ngày mai (04/12):
  - TV1: merge main vào `feature/S1-2-C01-duyet-ho-admin`, sửa xung đột, merge #21 sau review; xóa nhánh cũ rồi tạo lại `docs/S0-1-chot-d06-d15` (D06, D15, tin tức, quy ước vite); bật branch protection; `feature/S1-2-C01-quan-ly-nguoi-dung` (admin.users.*, khóa/mở).
  - TV2: merge main vào `feature/S1-3-B10-trang-chu-ban-do`, sửa vite + thumb, mở PR; tạm dừng nhánh B06 chờ chốt; `feature/S1-4-B01-danh-sach-ho` sau khi S1-3 merge.
  - TV3: bổ sung docs/02 cho `storeDocumentImage`, mở PR S1-6; `feature/S1-7-A02-crud-san-pham`.
### 04/12/2026 – Sprint 1
- Tạo lại nhánh `docs/S0-1-chot-d06-d15` từ main (bỏ bản 03/12). Ghi D15 (quy đổi danh mục, "Cốc" theo mục đích bán), sửa D06 (`fetch` ở trang công khai/nghệ nhân/người mua, `$.ajax` ở Admin, XHR khi upload), thêm D18 (trang tin tức công khai thuộc TV2, S2-7; docs/00 Mục 5.2, 12.2 sửa theo) và D19 (Vite tự lấy entry trong thư mục `pages/`, không sửa `vite.config.js` khi thêm trang; docs/06 mục 10.2 sửa theo). Đóng các mục [TB] ngày 01/12 và 02/12 về D06, D15 ("Cốc") và trang tin tức.
- TV3 cần sửa docs/08: mục 3.5 Cốc logo Dáng Trụ, Cốc Men Xanh Rêu → Quà tặng in logo; mục 2.1, 3.1 "Danh mục chính" dùng tên trong 7 danh mục chuẩn.
- Áp dụng D19:
  - TV1: PR nhỏ sửa `vite.config.js` trên `fix/S1-2-vite-tu-dong-entry` (kèm đổi tên `map.js` và câu chữ D19, docs/06 ở dưới), merge trước.
  - Sau đó S1-3, S1-4, S1-6, B06 merge main vào; xung đột ở `vite.config.js` chọn **Accept incoming** (bản main), không cần gộp tay vì tệp mới trong `pages/` tự thành entry.
  - TV2: đổi `resources/js/map.js` thành `resources/js/pages/home.js`, sửa `@vite` trong `public/home.blade.php` theo tên mới.

### 04/12/2026 – Sprint 1 (tổng hợp cuối ngày)
- Đã làm (merge vào main qua PR):
  - S1-2 (TV1, n-pnguyen): duyệt/từ chối hộ bằng jQuery AJAX (PR #21); quản lý người dùng – tạo tài khoản hộ, khóa/mở khóa, `EnsureAccountActive` đăng xuất tài khoản bị khóa, D20 (PR #26). S1-2 xong.
  - S1-3 (TV2, Tda2611): trang chủ + bản đồ Leaflet, đường bao làng, lọc "Chỉ xưởng đang mở cửa", `api.v1.workshops.map`, ảnh đại diện theo `sort_order` (PR #24). S1-3 xong.
  - S1-6 (TV3, thuir184): hồ sơ xưởng, ảnh xưởng, chứng nhận PDF/ảnh (PR #23). S1-6 xong.
  - S1-7 (TV3, thuir184): CRUD sản phẩm – bắt buộc chọn lô của xưởng mình, ảnh qua `ajax.images.store`, sửa sản phẩm hộ khác → 403 (PR #27). S1-7 xong.
  - Docs (TV1): D06, D15, D18, D19 (PR #25); nhật ký 03/12 (PR #22).
  - Chạy thử trên MariaDB 10.11 (main f1ecdfc): `migrate:fresh --seed` không lỗi; 15 user (1 admin, 10 artisan active + 1 pending, 3 buyer), 11 hộ (10 đã duyệt, 7 mở cửa), 7 danh mục, 20 lô (mã không trùng), 120 mốc, 50 sản phẩm, **0 ảnh**; hộ chờ duyệt không có lô/sản phẩm; sản phẩm đều cùng xưởng với lô và thuộc danh mục của xưởng. `route:list` 38 route, khớp docs/05. `php artisan test` 41/41 đạt. `npm run build` đạt.
- Đang làm:
  - TV2: `feature/S1-4-B01-danh-sach-ho` (danh sách hộ, khung showroom, `x-workshop-card`, `x-image`; 16/16 test đạt trên nhánh; chưa mở PR; xung đột `vite.config.js` với main). `feature/B06-cai-dat-tai-khoan` (từ 03/12, chưa mở PR, chờ chốt).
  - TV3: S1-8 chưa có nhánh.
- Trễ so với lịch: không – S1-1, S1-2, S1-3, S1-5, S1-6, S1-7 đã xong (hạn Sprint 1 là 08/12). Còn S1-4 (TV2), S1-8 (TV3).
- Vi phạm quy trình Git: PR #21, #23, #24, #25, #26, #27 merge không có review Approve (#21, #25, #26, #27 do chính tác giả merge); main vẫn chưa bật branch protection; nhánh `feature/B06-cai-dat-tai-khoan` không có mã task. Các nhánh đã merge đều đã xóa.
- Điểm chưa đồng nhất (Cao 1 · Trung bình 3 · Thấp 8):
  - [Cao] D19 chưa áp dụng: `vite.config.js` trên main vẫn liệt kê tay từng entry (có BOM ở đầu tệp), chưa có PR `fix/S1-2-vite-tu-dong-entry`; `resources/js/map.js` chưa thành `resources/js/pages/home.js` (`public/home.blade.php` dòng 62). S1-4 và B06 đang xung đột `vite.config.js` với main – TV1 (vite), TV2 (home.js).
  - [TB] Seeder không tạo ảnh nào (`images` = 0): S1-4 "Danh sách 10 hộ có ảnh" không đạt được, bản đồ/danh sách chỉ có ảnh giữ chỗ; 8 ảnh Wikimedia `ba-xoan-*.jpg` ở docs/08 mục 2 chưa có tệp trong repo – TV3 (ảnh) + TV1 (seeder); đã chốt cách làm ở D21.
  - [TB] docs/08 chưa sửa theo D15: dòng 108, 247 "Danh mục chính" dùng tên ngoài 7 danh mục; dòng 286, 288 (Cốc logo Dáng Trụ, Cốc Men Xanh Rêu) vẫn "Ấm chén" thay vì "Quà tặng in logo" – TV3.
  - [TB] Nhánh B06: cài đặt tài khoản + chế độ tối (`[data-theme="dark"]` trong base.css) chưa có trong docs/01, docs/06, docs/09; docs/05 mục 9.4 gắn nhầm ID B06 – TV2, cần chốt.
  - [Thấp] docs/02 mục 3 thiếu `ProductService`, `WorkshopMapService` (và `WorkshopDirectoryService` của S1-4); docs/01 C02 chưa ghi phần trang công khai thuộc TV2 (D18); `ImageService` chưa có hàm xóa ảnh, đoạn xóa 3 cỡ ảnh lặp ở `GalleryController` và `ProductService`; docs/09 thiếu mục 1 và bảng D lệch thứ tự (D17, D20); HD (Claude Doc) Mục 12.2 S2-4/S2-7 chưa cập nhật theo D18; trang sửa sản phẩm chưa xóa được từng ảnh; tiêu đề PR #24 tự sinh.
- Quyết định/thay đổi thiết kế phát hiện được: D18, D19, D20 (đã ghi ở trên); `EnsureAccountActive` trả 401 `ACCOUNT_INACTIVE` cho JSON (docs/02, docs/05 mục 9.8); `admin.users` chỉ index/create/store, khóa thay cho xóa (docs/05 mục 9.5).
- Việc ngày mai (05/12):
  - TV1: `fix/S1-2-vite-tu-dong-entry` (D19, merge trước tiên); bật branch protection cho main; `docs/S1-2-bo-sung-service-02` (docs/02 mục 3); sau khi PR ảnh của TV3 merge: `fix/S0-2-seed-anh-ho` (D21); review PR S1-4, S1-8; chuẩn bị `feature/S2-1-T03-quote-state-machine`.
  - TV2: sau khi D19 merge – `fix/S1-3-doi-map-js-home` (map.js → pages/home.js); merge main vào `feature/S1-4-B01-danh-sach-ho`, lấy `vite.config.js` của main, mở PR; nhánh B06 tạm dừng chờ chốt.
  - TV3: `docs/S0-4-sua-08-theo-d15` (docs/08 + docs/01 C02); `feature/S0-4-anh-mau-seed` (ảnh + manifest + CREDITS theo D21); `feature/S1-8-A05-lo-moc-nguyen-lieu`.
  - Đổi `resources/js/map.js` thành `resources/js/pages/home.js`, sửa `@vite` trong `public/home.blade.php`: đã làm luôn trong PR `fix/S1-2-vite-tu-dong-entry` (không còn là việc của TV2). TV2 merge main vào nhánh S1-3 trước khi sửa tiếp bản đồ, sửa ở `pages/home.js`.

### 05/12/2026 – Sprint 1
- Đã làm (merge vào main qua PR):
  - D19 (TV1, n-pnguyen): `vite.config.js` tự quét `resources/{css,js}/pages/` và `resources/js/admin/`; `map.js` → `resources/js/pages/home.js` (PR #30, 04/12 tối). Đóng mục [Cao] D19 ngày 04/12.
  - S1-4 (TV2, Tda2611): danh sách hộ `/ho-san-xuat`, khung showroom `/ho-san-xuat/{slug}`, `WorkshopDirectoryService` (chỉ hộ `approved_at` khác null + user `active`, D12), `x-workshop-card`, `x-image`, 4 test (PR #32). Còn thiếu điều kiện "10 hộ có ảnh" vì seeder chưa tạo ảnh (xem [Cao] D21).
  - S0-4 (TV3, thuir184): 24 ảnh mẫu + `manifest.json` + `CREDITS.md` trong `database/seeders/images/` theo D21 (PR #33). 8 ảnh `ho-phu-*.jpg` tạm dùng lại nguồn `ba-xoan-*.jpg`, đã ghi trong CREDITS.
  - Chạy thử trên MariaDB 10.11 (main baa6998): `migrate:fresh --seed` không lỗi; 15 user, 11 hộ (10 đã duyệt, 7 mở cửa), 7 danh mục, 20 lô, 120 mốc, 50 sản phẩm, **0 ảnh**. `route:list` 40 route, đều có tên, khớp docs/05. `npm run build` đạt; `php artisan test` 44/44 đạt.
- Đang làm:
  - PR #29 `docs/S0-4-sua-08-theo-d15` (TV3): docs/08 theo D15 (Danh mục chính Bà Xoan/Ông Lý, 2 cốc in logo → Quà tặng in logo) + docs/01 C02/C03 theo D18. Không xung đột, chờ duyệt.
  - PR #31 `docs/S1-2-bo-sung-service-02` (TV1): thêm `ProductService`, `WorkshopMapService` vào docs/02 mục 3; còn thiếu `WorkshopDirectoryService`.
  - `feature/S2-1-T03-quote-state-machine` (TV1): mới tạo, chưa có commit (đang trỏ 068ce14, cũ hơn main).
  - `feature/B06-cai-dat-tai-khoan` (TV2): commit duy nhất 03/12, chưa mở PR, xung đột `vite.config.js` với main.
- Trễ so với lịch: chưa. Sprint 1 còn S1-8 (TV3) chưa có nhánh, hạn 08/12.
- Vi phạm quy trình Git: PR #32, #33 merge không có review Approve; main chưa bật branch protection (API trả "Branch not protected"); nhánh B06 quá 2 ngày chưa mở PR và đặt tên không có mã task. Nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm:
  - N1 (TV3, S1-6, A07 – giờ mở cửa bằng `<select>`): **Chưa làm**. `artisan/profile/edit.blade.php:88` vẫn là `<input>` tự do; `UpdateProfileRequest` chỉ `string|max:100`.
  - N2 (TV2 + TV1, B06, C01 – header theo trạng thái đăng nhập): **Chưa xong**. Header `layouts/public` trên main chỉ có "Đăng nhập"/"Đăng xuất": thiếu "Đăng ký", tên người dùng, link về khu theo vai trò. Nhánh B06 (chưa PR) có menu tài khoản theo vai trò nhưng chưa có "Đăng ký" và link khu người mua. `layouts/admin` và `layouts/workspace` đã có link "Trang chủ".
  - N3 (TV2, S2-5/S2-6, B01, G05 – điều kiện hiển thị sản phẩm): chưa đến lịch (Sprint 2 từ 09/12), theo dõi. `WorkshopDirectoryService::visible()` đã có điều kiện hộ; S2-6 cần thêm `products.status = published`, `hidden_by_admin = false`.
- Điểm chưa đồng nhất (Cao 2 · Trung bình 6 · Thấp 14):
  - [Cao] D21 chưa áp dụng: `DatabaseSeeder` không tạo ảnh từ `database/seeders/images/manifest.json` qua `ImageService` → `images` = 0, danh sách hộ/bản đồ/showroom chỉ có ảnh giữ chỗ – TV1.
  - [Cao] N1 ↔ dữ liệu: Ông Lý `opening_hours = '08:00–18:00, T2–T7'` (`WorkshopSeeder.php:134`, docs/08:36) không thuộc 3 lựa chọn ngày đã gợi ý (T2–CN, T2–T6, T7–CN); nếu kiểm tra bằng `Rule::in` thì Ông Lý không lưu được hồ sơ. Đề xuất D22: danh sách ngày gồm T2–CN, T2–T7, T2–T6, T7–CN – TV1 ghi D22, TV3 làm theo.
  - [TB] Định dạng giờ mở cửa lệch: docs/03:41 `"8:00–17:00, T2–CN"` (giờ 1 chữ số, không ghi cột được null), placeholder ở `auth/register-artisan.blade.php:115`, `admin/users/create.blade.php:98`, docs/05:260 `"8:00–17:00"` thiếu ngày; seeder/docs/08 dùng `HH:MM`. Hai form đăng ký hộ và Admin tạo hộ vẫn gõ tự do – TV1 (docs/03, 05, 2 form), TV3 (component dùng chung).
  - [TB] docs/06 chưa mô tả header theo trạng thái đăng nhập (N2) và form hồ sơ xưởng (N1) – TV2 (header), TV3 (form hồ sơ, trong PR N1).
  - [TB] docs/08:55 (mục 0.2) còn ghi "Tải từ đúng URL trang tệp Wikimedia", trái D21 – TV3.
  - [TB] `ProductFactory.php:101` chọn danh mục ngẫu nhiên ngoài danh mục của hộ (chỉ `DatabaseSeeder` ghi đè); S3-5 tạo 300 sản phẩm sẽ sai nếu dùng factory mặc định; TC27 cần ≥ 100 sản phẩm Bình lọ nhưng chỉ 4/10 hộ có `binh-lo` – TV1.
  - [TB] Nhánh B06: cài đặt tài khoản + chế độ tối chưa có trong docs/01, 06, 09; docs/05 mục 9.4 gắn ID B06 (B06 = khách không cần tài khoản); phần menu tài khoản trùng việc N2 – cần họp chốt.
  - [TB] PR #29 (D15, D18 cho docs/08, docs/01) đã sẵn sàng nhưng chưa merge, các mục [TB] D15 ngày 04/12 vẫn mở trên main – TV1 duyệt.
  - [Thấp] `vite.config.js` còn BOM; docs/02 mục 3 thiếu `WorkshopDirectoryService`; docs/03 thiếu bảng mặc định `cache_locks`, `job_batches`, `failed_jobs`; docs/03:205 `bids.confirmed_at` thiếu "null"; docs/03:284 "ảnh mẫu dùng chung đã resize sẵn" lệch D21; docs/03:283 "20 lô" sẽ thành 24 khi thêm 4 lô thật docs/08; thiếu vài quan hệ ngược mục 7.5 (`Category::quoteRequests`, `User::news`, `ProductionLot::bids`, `Workshop::approver`); enum chưa có hằng (`Workshop.style`, `LotMilestone.stage`, `MaterialBatch.material_type`, `News.category`); docs/07 chưa có ca G01–G04; `x-image` gắn class `workshop-image` và alt mặc định "Ảnh hộ sản xuất" (sẽ dùng cho sản phẩm); 8 ảnh `ho-phu-*` trùng byte với `ba-xoan-*`; docs/06 tiêu đề "Bản nháp … S0-3"; HD (Claude Doc) 12.2 S2-4 chưa theo D18; `laravel/sail` (Docker) còn trong require-dev.
- Quyết định/thay đổi thiết kế phát hiện được: D19 đã áp dụng (PR #30); ảnh hộ phụ tạm dùng lại nguồn ảnh Bà Xoan đến S3-5 (CREDITS.md); `x-image` sinh `srcset` 3 cỡ từ `width`/`height` của bản ghi `images`. Đề xuất D22 (danh sách ngày mở cửa có T2–T7) – chưa chốt.
- Việc ngày mai (06/12):
  - TV1: duyệt + merge PR #29, #31 (thêm `WorkshopDirectoryService`); `fix/S0-2-seed-anh-ho` (D21, seeder ảnh qua `ImageService`); ghi D22 + sửa docs/03:41, docs/05:260 trên `docs/S1-6-d22-gio-mo-cua`; bật branch protection; merge main vào `feature/S2-1-T03-quote-state-machine` trước khi code.
  - TV2: `feature/S1-4-B06-header-auth-links` (N2: header theo vai trò, "Đăng ký", tên + "Đăng xuất", docs/06); họp chốt nhánh B06.
  - TV3: `feature/S1-8-A05-lo-moc-nguyen-lieu` (S1-8, ưu tiên – hạn 08/12); `fix/S1-6-A07-opening-hours-select` (N1, sau D22); sửa docs/08:55 trong PR #29 hoặc PR mới.

### 06/12/2026 – Sprint 1
- Đã làm (merge vào main qua PR):
  - PR #29 `docs/S0-4-sua-08-theo-d15` (TV3, thuir184): docs/08 theo D15 (Danh mục chính Bà Xoan/Ông Lý, 2 cốc in logo → Quà tặng in logo), docs/01 C02/C03 theo D18. Đóng mục [TB] D15 ngày 04/12 và 05/12.
  - PR #31 `docs/S1-2-bo-sung-service-02` (TV1): `ProductService`, `WorkshopMapService` vào docs/02 mục 3 (vẫn thiếu `WorkshopDirectoryService`).
  - PR #34: nhật ký 05/12.
  - Chạy thử trên MariaDB 10.11 (main 65b4631): `migrate:fresh --seed` không lỗi; 15 user (1 admin, 10 artisan active + 1 pending, 3 buyer), 11 hộ (10 đã duyệt), 7 danh mục, 20 lô (mã không trùng), 120 mốc, 50 sản phẩm, **0 ảnh**; hộ chờ duyệt không có lô. `route:list` 40 route. `npm run build` đạt; `php artisan test` 44/44 đạt.
- Đang làm (PR mở, đều merge sạch vào main; gộp thử cả 6 nhánh: seed không lỗi, 85/85 test đạt):
  - PR #35 `feature/S1-4-B06-header-auth-links` (TV2, Tda2611) – N2: header công khai theo vai trò + "Đăng ký" + tên người dùng, docs/06 mục 10.4, 4 test (48/48 đạt). Chưa có review.
  - PR #36 `fix/S0-2-seed-anh-ho` (TV1) – D21: `WorkshopImageSeeder` đọc manifest, ảnh qua `ImageService`; seed ra 24 ảnh cho 10 hộ đã duyệt (Bà Xoan 8, Ông Lý 8, mỗi hộ phụ 1; lớn nhất 355 KB). 46/46 test đạt.
  - PR #37 `docs/S1-6-d22-gio-mo-cua` (TV1) – ghi D22 (giờ mở cửa `HH:MM–HH:MM, <ngày>`, ngày ∈ T2–CN, T2–T7, T2–T6, T7–CN), sửa docs/03, docs/05 mục 9.7, docs/00.
  - PR #38 `feature/S2-1-T03-quote-state-machine` (TV1) – `QuoteStateMachine` (TRANSITIONS, TIMESTAMP_COLUMNS, `transition()`, `cancel()`), `InvalidQuoteTransition` (409 `QUOTE_LOCKED` / 302), 72/72 test đạt. Làm sớm (S2-1 thuộc Sprint 2).
  - `feature/S1-8-A05-lo-moc-nguyen-lieu` (TV3, 18:32) – S1-8: CRUD lô, mốc AJAX (`ajax.milestones.*`), lô nguyên liệu, N–N, `publish` kiểm tra C04, `ImageService::delete()`, docs/02; 51/51 test đạt. Chưa mở PR.
  - `docs/S0-4-d21-anh-seed` (TV3) – sửa docs/08 mục 0.2 theo D21. Chưa mở PR.
- Trễ so với lịch: không. Sprint 1 còn S1-8 (hạn 08/12) – code đã có trên nhánh, cần mở PR.
- Vi phạm quy trình Git: PR #29, #31, #34 merge không có review Approve; main chưa bật branch protection; nhánh `docs/S0-4-sua-08-theo-d15` đã merge (PR #29) nhưng chưa xóa và còn bị push thêm commit 2259088 (trùng nội dung với `docs/S0-4-d21-anh-seed`); `feature/B06-cai-dat-tai-khoan` 3 ngày chưa mở PR, tên không có mã task, xung đột `vite.config.js`.
- Ghi chú trưởng nhóm:
  - N1 (TV3, S1-6, A07): **Chưa làm**. `artisan/profile/edit.blade.php:88` vẫn là `<input>` tự do. Điều kiện trước (D22) nằm ở PR #37, chưa merge.
  - N2 (TV2 + TV1, B06, C01): **Đang làm trên nhánh `feature/S1-4-B06-header-auth-links` (PR #35)**. Đủ khách/admin/artisan; người mua chưa có liên kết khu vì chưa có route `buyer.quotes.index` (sẽ tự hiện khi S2-1 thêm route). `layouts/admin`, `layouts/workspace` đã có link "Trang chủ".
  - N3 (TV2, S2-5/S2-6, B01, G05): chưa đến lịch (từ 09/12), theo dõi.
- Điểm chưa đồng nhất (Cao 2 · Trung bình 6 · Thấp 14):
  - [Cao] D21 chưa có trên main (`images` = 0) – PR #36 sẵn sàng – TV1 duyệt/merge (cần 1 người khác duyệt).
  - [Cao] D22 chưa có trên main, chặn N1 và lệch dữ liệu Ông Lý `T2–T7` – PR #37 sẵn sàng – TV1.
  - [TB] Theo D22 còn: placeholder `8:00–17:00, T2–CN` ở `auth/register-artisan.blade.php:115`, `admin/users/create.blade.php:98`; `ArtisanApplicationRequest`, `UpdateProfileRequest`, `Admin\StoreArtisanAccountRequest` chưa kiểm tra định dạng – TV3 (N1, hồ sơ) rồi TV1 (2 form còn lại).
  - [TB] docs/02:100 `transition()` thiếu tham số `?string $note`, chưa có `cancel()`; docs/02:108 ghi render trong `bootstrap/app.php` nhưng PR #38 dùng `render()` trong lớp ngoại lệ – TV1 sửa trong PR #38.
  - [TB] docs/08:55 vẫn "Tải từ đúng URL trang tệp Wikimedia" (trái D21) – đã sửa trên `docs/S0-4-d21-anh-seed`, chưa PR – TV3.
  - [TB] docs/06 chưa mô tả form hồ sơ xưởng giờ mở cửa dạng select (N1) – TV3.
  - [TB] `ProductFactory.php:42` chọn danh mục ngẫu nhiên ngoài danh mục của hộ; TC27 cần ≥ 100 sản phẩm Bình lọ – TV1 (trước S3-5).
  - [TB] Nhánh B06 (cài đặt tài khoản + chế độ tối) chưa có trong docs/01, 06, 09; trùng vùng `layouts/public` với PR #35; docs/05 mục 9.4 gắn nhầm ID B06 – cần họp chốt.
  - [Thấp] `vite.config.js` còn BOM; docs/02 thiếu `WorkshopDirectoryService`; docs/03 thiếu bảng mặc định `cache_locks`, `job_batches`, `failed_jobs`; docs/03:205 `bids.confirmed_at` thiếu "null"; docs/03:283–284 (20 lô, "ảnh mẫu dùng chung đã resize sẵn") lệch docs/08/D21; thiếu quan hệ ngược `Category::quoteRequests`, `User::news`, `ProductionLot::bids`, `Workshop::approver`; chưa có hằng nhãn `Workshop.style`, `News.category` (S1-8 đã thêm cho mốc, nguyên liệu); docs/07 chưa có ca G01–G04; `x-image` class `workshop-image`/alt mặc định riêng cho hộ; 8 ảnh `ho-phu-*` trùng byte `ba-xoan-*`; docs/06 tiêu đề "Bản nháp … S0-3"; `laravel/sail` (Docker) trong require-dev; người mua chưa có liên kết khu trong header (N2, chờ S2-1); HD (Claude Doc) mục 7 còn ví dụ `"8:00–17:00, T2–CN"` (repo đã đổi theo D22 – quyết định mới).
- Quyết định/thay đổi thiết kế phát hiện được: D22 (PR #37, chưa merge); `ImageProcessor::delete(Image)` mới (S1-8, docs/02 đã ghi); mã lô `BT-YYYY-NNNN`, mã nguyên liệu `NL-YYYY-NNNN` sinh theo số lớn nhất trong năm; `QuoteStateMachine::cancel()` và `TIMESTAMP_COLUMNS` (PR #38); header công khai ẩn liên kết khu khi route chưa có (`Route::has`).
- Việc ngày mai (07/12):
  - TV1: duyệt + merge PR #37 (D22) rồi #36 (D21), #35 (N2); sửa docs/02 dòng 100, 108 trong PR #38; bật branch protection; xóa nhánh `docs/S0-4-sua-08-theo-d15`; sau N1: `fix/S1-1-A07-opening-hours-forms` (2 form đăng ký hộ + Admin tạo hộ theo D22).
  - TV2: theo dõi PR #35 đến khi merge; họp chốt nhánh B06; chuẩn bị `feature/S2-6-B01-danh-muc-san-pham` (N3) sau 09/12.
  - TV3: mở PR cho `feature/S1-8-A05-lo-moc-nguyen-lieu` và `docs/S0-4-d21-anh-seed`; sau khi PR #37 merge: `fix/S1-6-A07-opening-hours-select` (N1 + docs/06).

### 07/12/2026 – Sprint 1
- Đã làm (merge vào main qua PR, từ tối 06/12 đến 07/12):
  - PR #41 `docs/S0-4-d21-anh-seed` (TV3, thuir184): docs/08 mục 0.2 theo D21 (đọc ảnh cục bộ qua manifest). Đóng mục [TB] docs/08:55.
  - PR #40 `feature/S1-8-A05-lo-moc-nguyen-lieu` (TV3): S1-8 – CRUD lô, mốc AJAX (`ajax.milestones.*`), lô nguyên liệu, `artisan.lots.publish` (C04). Route khớp docs/05 mục 9.3, 9.6.
  - PR #37 `docs/S1-6-d22-gio-mo-cua` (TV1): ghi D22. Đóng mục [Cao] D22.
  - PR #42 `fix/S1-6-A07-opening-hours-select` (TV3, commit 1ae16d3): N1 – `<x-opening-hours-select>`, `UpdateProfileRequest` kiểm tra giờ/ngày theo D22, docs/06 mục 10.4.
  - PR #36 `fix/S0-2-seed-anh-ho` (TV1): D21 – `WorkshopImageSeeder`. Đóng mục [Cao] D21.
  - PR #35 `feature/S1-4-B06-header-auth-links` (TV2, Tda2611): N2 – header theo vai trò, docs/06 mục 10.4.
  - PR #39: nhật ký 06/12.
  - Chạy thử trên MariaDB 10.11 (main aaff7af): `migrate:fresh --seed` không lỗi; 15 user, 11 hộ (10 đã duyệt), 20 lô (mã không trùng, hộ chưa duyệt không có lô), 120 mốc, 50 sản phẩm (43 published), **24 ảnh**; `opening_hours` đều đúng D22 (4 hộ null). `route:list` 58 route. `npm run build` đạt; `php artisan test` 59/59 đạt.
- Đang làm (PR mở; gộp thử main + #38 + #43 + #44: không xung đột, seed không lỗi, 95/95 test đạt):
  - PR #38 `feature/S2-1-T03-quote-state-machine` (TV1): `QuoteStateMachine` + docs/02 mục 3, docs/04 mục 8.2 (commit 8fe1ec1 đã sửa docs/02 theo `transition(..., ?string $note)`, `cancel()`, `render()`). Còn phần "tạo/sửa/gửi yêu cầu, tự mời hộ" của S2-1.
  - PR #43 `fix/S1-2-C01-opening-hours-select` (TV1): trait `ValidatesOpeningHours`, dùng chung `<x-opening-hours-select>` cho đơn đăng ký hộ và Admin tạo hộ (D22); có sửa `UpdateProfileRequest` của TV3.
  - PR #44 `feature/S2-6-B01-danh-muc-san-pham` (TV2): `/san-pham`, `/danh-muc/{slug}`, `ajax.products.index` ("Xem thêm"), `ProductCatalogService` (điều kiện N3 đủ). Chưa có chi tiết sản phẩm, gợi ý tìm kiếm, cookie "đã xem".
  - `feature/B06-cai-dat-tai-khoan` (TV2): vẫn commit 03/12, chưa PR, xung đột với main.
- Trễ so với lịch: không. Sprint 1 (S1-1…S1-8) đã xong trên main trước hạn 08/12; S2-1, S2-6 làm sớm.
- Vi phạm quy trình Git: PR #35–#42 merge không có review Approve (#36, #39, #40, #42 do chính tác giả merge); main chưa bật branch protection; `feature/B06-cai-dat-tai-khoan` 4 ngày chưa PR, tên không có mã task. Nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm:
  - N1 (TV3, S1-6, A07): **Đã xong ở commit 1ae16d3 (PR #42)**. Hai form còn lại (đăng ký hộ, Admin tạo hộ) làm trong PR #43.
  - N2 (TV2 + TV1, B06, C01): **Đã xong ở merge 2f4c7d2 (PR #35)**. Liên kết "Yêu cầu báo giá" của người mua tự hiện khi có route `buyer.quotes.index` (S2-1 phần 2) – kiểm tra lại khi merge.
  - N3 (TV2, S2-5/S2-6, B01, G05): **Đang làm trên nhánh `feature/S2-6-B01-danh-muc-san-pham` (PR #44)** – `ProductCatalogService::paginate()` đủ 4 điều kiện. Còn showroom (S2-5) và chi tiết sản phẩm.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 6 · Thấp 14):
  - [TB] D22 chưa áp dụng cho `auth/register-artisan.blade.php`, `admin/users/create.blade.php` (vẫn gõ tự do) – PR #43 sẵn sàng – TV1, TV3 duyệt.
  - [TB] docs/02 mục 3 trên main còn chữ ký cũ `transition()`/`InvalidQuoteTransition` – đã sửa trong PR #38 – TV1.
  - [TB] PR #44: `x-product-card` dùng `path_medium` và tự viết `<img>`, trái docs/06:101, 105, 131 (danh sách dùng thumb 400px qua `<x-image>`, T09) – TV2.
  - [TB] PR #44: mẩu HTML `public/products/_grid.blade.php` lệch docs/02:88, docs/05:171 (`partials/product-grid`); `ProductCatalogService` chưa có trong docs/02 mục 3 – TV2 (TV1 duyệt docs/02).
  - [TB] `ProductFactory.php:42` chọn danh mục ngẫu nhiên ngoài danh mục của hộ; TC27 cần ≥ 100 sản phẩm Bình lọ – TV1 (trước S3-5).
  - [TB] Nhánh B06 (cài đặt tài khoản + chế độ tối) chưa có trong docs/01, 06, 09; phần header đã làm ở PR #35; xung đột `layouts/public`, `vite.config.js` (D19) – cần họp chốt.
  - [Thấp] `vite.config.js` còn BOM; docs/02 thiếu `WorkshopDirectoryService`; docs/03 thiếu bảng mặc định `cache_locks`, `job_batches`, `failed_jobs`; docs/03:205 `bids.confirmed_at` thiếu "null"; docs/03:283–284 lệch docs/08/D21; thiếu quan hệ ngược `Category::quoteRequests`, `User::news`, `ProductionLot::bids`, `Workshop::approver`; chưa có hằng nhãn `Workshop.style`, `News.category`; docs/07 chưa có ca G01–G04; `x-image` class `workshop-image`/alt mặc định riêng cho hộ; 8 ảnh `ho-phu-*` trùng byte `ba-xoan-*`; docs/06 tiêu đề "Bản nháp … S0-3"; `laravel/sail` (Docker) trong require-dev; docs/05 không ghi `except('show')` cho `artisan.lots`, `artisan.materials`; HD (Claude Doc) mục 7 còn ví dụ `"8:00–17:00, T2–CN"` (repo đã đổi theo D22).
- Quyết định/thay đổi thiết kế phát hiện được: trait `App\Http\Requests\Concerns\ValidatesOpeningHours` (PR #43); `ProductCatalogService` thay cho việc lọc trong controller (PR #44); route `ajax.products.index` trả mẩu HTML; sản phẩm seed chưa có ảnh (chờ S3-5 theo D21).
- Việc ngày mai (08/12):
  - TV1: merge PR #43 (sau khi TV3 duyệt) và PR #38 (cần 1 người duyệt); `fix/S0-2-product-factory-danh-muc`; sau #38: `feature/S2-1-B03-gui-yeu-cau-bao-gia` (tạo/sửa/gửi yêu cầu, tự mời hộ, route `buyer.quotes.*`); bật branch protection.
  - TV2: sửa PR #44 (thumb qua `<x-image>`, đổi tên `partials/product-grid`, thêm `ProductCatalogService` vào docs/02) rồi merge; sau đó `feature/S2-6-B01-chi-tiet-san-pham`; họp chốt nhánh B06.
  - TV3: duyệt PR #43; `feature/S2-8-T02-qr-in-nhan` (QrService, `.htaccess`, in nhãn); `docs/S0-4-g01-g04-kiem-thu` (ca G01–G04 trong docs/07).

### 08/12/2026 – Sprint 1 (ngày cuối)
- Đã làm (merge vào main qua PR):
  - PR #46 `docs/S0-4-g01-g04-kiem-thu` (TV3, thuir184): docs/07 thêm TC38–TC41 cho G01–G04. Đóng mục [Thấp] "docs/07 chưa có ca G01–G04".
  - PR #47 `feature/S2-8-T02-qr-in-nhan` (TV3, commit 27601f3): S2-8 – `QrService` (SVG, URL `/qr/{token}`), QR trên trang sửa lô, `public/.htaccess` 301 `/qr/{token}` → `/truy-xuat/{token}`, trang in 12 nhãn `artisan.lots.print` (`window.open`, `@media print`). Khớp docs/02, docs/05 mục 9.1, 9.3. Làm sớm (Sprint 2).
  - PR #38 `feature/S2-1-T03-quote-state-machine` (TV1, n-pnguyen): `QuoteStateMachine`, `InvalidQuoteTransition`; docs/02 mục 3 và docs/04 mục 8.2 đã theo chữ ký mới. TRANSITIONS khớp docs/04. Đóng mục [TB] chữ ký `transition()` ở docs/02.
  - PR #43 `fix/S1-2-C01-opening-hours-select` (TV1): trait `ValidatesOpeningHours`, `<x-opening-hours-select>` dùng chung cho đơn đăng ký hộ và Admin tạo hộ (D22). Đóng mục [TB] D22 ở 2 form.
  - Chạy thử trên MariaDB 10.11 (main 8e104c7): `migrate:fresh --seed` không lỗi; 15 user (1 admin, 10 artisan active + 1 pending, 3 buyer), 11 hộ (10 đã duyệt, 7 mở cửa), 20 lô (mã không trùng, hộ chưa duyệt không có lô), 120 mốc, 50 sản phẩm, 24 ảnh hộ; `opening_hours` đúng D22. `route:list` 58 route (chỉ `up` không tên). `npm run build` đạt; `phpunit` 97/97 đạt.
- Đang làm (PR mở, đều merge sạch; gộp thử main + #44 + #48 + #49: seed không lỗi, 0 sản phẩm ngoài danh mục của hộ, 70 route đều có trong docs/05, 116/116 test đạt, build đạt):
  - PR #44 `feature/S2-6-B01-danh-muc-san-pham` (TV2, Tda2611): `/san-pham`, `/danh-muc/{slug}`, `ajax.products.index`; commit 5fe10c4 đã dùng thumb qua `<x-image>`, đổi sang `partials/product-grid`, thêm `ProductCatalogService` vào docs/02. Chưa có review. Còn chi tiết sản phẩm, gợi ý tìm kiếm, cookie "đã xem".
  - PR #48 `fix/S0-2-product-factory-danh-muc` (TV1): `ProductFactory` lấy danh mục trong danh mục của hộ.
  - PR #49 `feature/S2-1-B03-gui-yeu-cau-bao-gia` (TV1): tạo/sửa/xóa/gửi/hủy yêu cầu (`buyer.quotes.*`), tự mời hộ active cùng danh mục (B03), đặt thẳng `?ho=` (B04), D23; test header người mua thấy "Yêu cầu báo giá".
  - PR #45 nhật ký 07/12 (nhánh này) chưa merge.
  - `feature/B06-cai-dat-tai-khoan` (TV2): vẫn commit 03/12, chưa PR, sau main 67 commit.
- Trễ so với lịch: không. Sprint 1 (S1-1…S1-8) xong trên main đúng hạn 08/12; S2-1 (một phần), S2-6 (một phần), S2-8 làm sớm.
- Vi phạm quy trình Git: PR #38, #43, #46, #47 merge không có review Approve, đều do chính tác giả merge; main chưa bật branch protection; `feature/B06-cai-dat-tai-khoan` 5 ngày chưa PR, tên không có mã task. Nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm:
  - N1 (TV3, S1-6, A07): **Đã xong ở commit 1ae16d3 (PR #42)**; 2 form còn lại xong ở 8e104c7 (PR #43). Thôi theo dõi.
  - N2 (TV2 + TV1, B06, C01): **Đã xong ở 2f4c7d2 (PR #35)**; liên kết "Yêu cầu báo giá" của người mua hiện khi PR #49 merge (test đã cập nhật trong #49).
  - N3 (TV2, S2-5/S2-6, B01, G05): **Đang làm trên nhánh `feature/S2-6-B01-danh-muc-san-pham` (PR #44)** – danh sách đủ 4 điều kiện; còn chi tiết sản phẩm (S2-6) và tab sản phẩm showroom (S2-5).
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 14):
  - [TB] QR (S2-8) trỏ về `/truy-xuat/{token}` nhưng route `trace.lot` (S2-7) chưa có → quét nhãn in ra 404; tiêu chí "quét QR ra landing" của S2-8 chưa kiểm được; QR trên trang sản phẩm chờ chi tiết sản phẩm (S2-6) – TV2.
  - [TB] docs/02 mục 3 thiếu `QuoteRequestService` (PR #49) và `WorkshopDirectoryService` – TV1.
  - [TB] Điều kiện "hộ active" (D12) viết lặp ở `WorkshopDirectoryService`, `ProductCatalogService` (#44), `QuoteRequestService::activeWorkshops()` (#49); S2-5, chi tiết sản phẩm sẽ chép thêm → dễ lệch N3. Đề xuất scope `Workshop::scopeActive()` + ghi docs/02 – cần chốt, TV1.
  - [TB] `ProductFactory` chọn danh mục ngoài danh mục hộ – PR #48 sẵn sàng, chưa merge; TC27 (≥ 100 Bình lọ) để S3-5 – TV1.
  - [TB] Nhánh B06 (cài đặt tài khoản + chế độ tối) chưa có trong docs/01, 06, 09; trùng `layouts/public` với PR #35 – cần họp chốt.
  - [Thấp] `vite.config.js` còn BOM; docs/03 thiếu bảng `cache_locks`, `job_batches`, `failed_jobs`; docs/03:205 `bids.confirmed_at` thiếu "null"; docs/03:283–284 lệch docs/08/D21; thiếu quan hệ ngược `Category::quoteRequests`, `User::news`, `ProductionLot::bids`, `Workshop::approver`; chưa có hằng nhãn `Workshop.style`, `News.category`; `x-image` class/alt mặc định riêng cho hộ; 8 ảnh `ho-phu-*` trùng `ba-xoan-*`; docs/06 tiêu đề "Bản nháp … S0-3"; `laravel/sail` trong require-dev; docs/05 không ghi `except('show')` cho `artisan.lots`, `artisan.materials`; HD (Claude Doc) mục 7 còn ví dụ `"8:00–17:00, T2–CN"`; PR #49 gán `status = draft` tay dù cột mặc định `draft`; `ProductCatalogService` (#44) nhiều lệnh trên một dòng.
- Quyết định/thay đổi thiết kế phát hiện được: D23 (`quote_requests.description` chỉ văn bản, ảnh mẫu để sau – PR #49, chưa merge); QR sinh lúc hiển thị dạng data URI SVG, trang in 12 nhãn/A4; mã yêu cầu `YC-YYYY-NNNN`; gửi yêu cầu không tìm được hộ phù hợp thì giữ `draft` và báo lỗi.
- Việc ngày mai (09/12, ngày 1 Sprint 2):
  - TV1: duyệt + merge PR #44 (TV2), cho TV2/TV3 duyệt #48, #49 rồi merge; thêm `QuoteRequestService`, `WorkshopDirectoryService` vào docs/02 trong #49; bật branch protection; `feature/S2-2-A03-hop-thu-chao-gia` (sau #49).
  - TV2: `feature/S2-7-B07-landing-truy-xuat` (ưu tiên, để QR của S2-8 chạy); `feature/S2-6-B01-chi-tiet-san-pham` (N3 + QR lô); họp chốt nhánh B06.
  - TV3: duyệt PR #48, #49; `feature/S2-9-A04-bai-viet-cong-khai-lo` (A04, C04 phần Admin ẩn phối hợp TV1); thử quét QR bằng điện thoại khi S2-7 xong (HD 11.7).

### 09/12/2026 – Sprint 2
- Đã làm (merge vào main qua PR):
  - PR #44 `feature/S2-6-B01-danh-muc-san-pham` (TV2, Tda2611, merge f720b97): `/san-pham`, `/danh-muc/{slug}`, `ajax.products.index`; danh sách đủ 4 điều kiện N3. Còn chi tiết sản phẩm (`products.show`), gợi ý tìm kiếm, cookie "đã xem".
  - PR #49 `feature/S2-1-B03-gui-yeu-cau-bao-gia` (TV1, merge 95f2498): `buyer.quotes.*` tạo/sửa/xóa/gửi/hủy (B03, B04, T03), D23. Kèm ced9073: thêm `QuoteRequestService`, `WorkshopDirectoryService`… vào docs/02.
  - PR #48 `fix/S0-2-product-factory-danh-muc` (TV1, merge f1d17fe): `ProductFactory` lấy danh mục trong danh mục của hộ.
  - Chạy thử trên MariaDB (main f1d17fe): `migrate:fresh --seed` không lỗi (15 user, 11 hộ/10 đã duyệt, 20 lô mã không trùng, 50 sản phẩm/43 published, 0 sản phẩm ngoài danh mục hộ); `route:list` 71 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 116/116.
- Đang làm (PR mở; gộp thử main + #50–#54, gộp tay 3 tệp routes: seed không lỗi, 87 route, 135/135 test, build đạt):
  - #54 `feature/S2-2-A03-hop-thu-chao-gia` (TV1, a867160): hộp thư báo giá, gửi/sửa/rút chào giá có khóa (A03, T03, T04), `BidService`, D24. Merge sạch, chưa review.
  - #53 `fix/S2-1-D12-workshop-scope-active` (TV1, 7cee878): `Workshop::scopeActive()` dùng cho 4 service. Merge sạch, chưa review.
  - #51 `feature/S2-7-B07-landing-truy-xuat` (TV2, 913d2ea): `/truy-xuat/{lot:qr_token}` (`trace.lot`), `LotTraceService`, Open Graph. Xung đột `routes/public.php`; chưa có trang nguyên liệu `trace.material`.
  - #50 `feature/S2-9-A04-bai-viet-cong-khai-lo` (TV3, cd39f9c): CRUD `/xuong/bai-viet`, `/cau-chuyen/{post:slug}`, `PostService`. Xung đột `routes/public.php`, `routes/artisan.php` (với #54).
  - #52 `feature/S3-2-cai-dat-tai-khoan` (TV2, ef8e9e5): cài đặt người mua `buyer.settings.*` `/tai-khoan/cai-dat`, menu tài khoản `<details>`, chế độ sáng/tối. Xung đột `routes/buyer.php`; lệch N5 (xem dưới).
- Trễ so với lịch: không (ngày 1 Sprint 2). Chưa bắt đầu: S2-3, S2-4 (TV1), S2-5 (TV2), phần Admin ẩn sản phẩm/lô của S2-9.
- Vi phạm quy trình Git: #48, #49 tác giả tự merge, không review; #44 merge không có review Approve; main chưa bật branch protection; `feature/S3-2-cai-dat-tai-khoan` mang mã S3-2 (responsive) nhưng nội dung là menu tài khoản N5; `feature/B06-cai-dat-tai-khoan` 6 ngày không PR, sau main 76 commit (nội dung đã có trong #52).
- Ghi chú trưởng nhóm:
  - N1: đã xong (1ae16d3, 8e104c7). Thôi theo dõi.
  - N2: **Đã xong** ở 2f4c7d2 (PR #35); lối vào người mua chạy từ 95f2498 (PR #49). Thôi theo dõi.
  - N3: Đang làm – danh sách xong ở f720b97 (PR #44); còn chi tiết sản phẩm (S2-6) và tab sản phẩm showroom (S2-5) – TV2.
  - N4: Chưa làm – header khách vẫn 2 liên kết "Đăng nhập", "Đăng ký" (main và #52). Trang đăng nhập đã có link đăng ký người mua và hộ.
  - N5: Đang làm một phần trên `feature/S3-2-cai-dat-tai-khoan` (#52): đã gộp tên + Đăng xuất (POST + @csrf) vào menu; còn thiếu: lối vào theo vai trò nằm trong menu, dòng vai trò, `account.edit`/`account.update` `GET/PUT /tai-khoan/thong-tin` cho mọi vai trò (#52 chỉ có `buyer.settings.*`, `role:buyer`), `aria-expanded`, Esc, click ra ngoài, docs/06 header.
- Điểm chưa đồng nhất (Cao 1 · Trung bình 6 · Thấp 15):
  - [Cao] Seed không có lô công khai nào (20 lô `is_public = 0`), 0 lô nguyên liệu, 0 ảnh mốc; thiếu `BT-2026-0001…0004`, `NL-2026-0001…0004` và QR token cố định của docs/08 → `/truy-xuat/{token}` (S2-7) luôn 404 với dữ liệu mẫu, không quét thử QR (S2-8, HD 11.7) được – TV1 (seeder) + TV3 (ảnh mốc).
  - [TB] #52 lệch N5: route `buyer.settings.*` chỉ cho người mua thay vì `account.*` mọi vai trò; menu `<details>` thiếu `aria-expanded`, Esc, click ngoài; lối vào theo vai trò vẫn nằm ngoài menu – TV2 (+TV1 route).
  - [TB] docs/06 mục 10.4 header vẫn mô tả 2 nút + "Đăng xuất" riêng, trái N4/N5; docs/05 chưa có `account.*` – TV2.
  - [TB] #52 thêm chế độ tối (token `:root[data-theme="dark"]` trong base.css), hiệu ứng nền theo con trỏ, sửa email – không có trong docs/01, HD 12.2, docs/09 – cần họp chốt.
  - [TB] Điều kiện hộ active (D12) chép thêm ở `LotTraceService` (#51), `PostService` (#50); `Workshop::scopeActive()` (#53) chưa ghi vào docs/02 – TV1 (docs), TV2/TV3 dùng scope sau khi #53 merge.
  - [TB] docs/02 thiếu `LotTraceService` (#51), `AccountSettingsService` (#52) – TV2.
  - [TB] 3 PR (#50, #51, #52) xung đột routes với main – tác giả rebase.
  - [Thấp] 14 mục giữ từ 08/12 (hôm nay không có commit sửa) + docs/05 không ghi `except('show')` cho `artisan.posts` (#50).
- Quyết định/thay đổi thiết kế phát hiện được: D24 (#54, chưa merge): action `bid_withdrawn`; `activity_logs.user_id` = người gửi request, chuyển do hệ thống thêm meta `"by": "system"`. #52: chế độ tối lưu `localStorage` (chưa chốt).
- Việc ngày mai (10/12):
  - TV1: review + merge #53 trước, rồi #54 (cho TV3 duyệt); `fix/S0-2-lot-seeder-cong-khai` (2 lô hộ chính công khai đủ C04 theo docs/08); bổ sung `scopeActive` vào docs/02; `feature/S2-3-B05-so-sanh-chot-gia`.
  - TV2: rebase #51, thêm `trace.material`, dùng `scopeActive`; `feature/S1-4-B06-header-account-menu` (N4 + N5, lấy phần dùng được từ #52, đóng #52 và xóa `feature/B06-cai-dat-tai-khoan`); `feature/S2-6-B01-chi-tiet-san-pham` (N3).
  - TV3: rebase #50 sau #54, dùng `scopeActive`; ảnh mốc `lot_milestone` cho BT-2026-0001/0002 (D21) phối hợp TV1; review #54.

### 10/12/2026 – Sprint 2
- Đã làm (merge vào main qua PR):
  - PR #53 `fix/S2-1-D12-workshop-scope-active` (TV1, merge 1a759ec): `Workshop::scopeActive()` dùng cho các service; 16f8979 ghi scope vào docs/02 (D12).
  - PR #54 `feature/S2-2-A03-hop-thu-chao-gia` (TV1, merge 45ee7e0): hộp thư báo giá, gửi/sửa/rút chào giá có khóa (A03, T03, T04), D24. **S2-2 xong.**
  - Chạy thử trên MariaDB (main 45ee7e0): `migrate:fresh --seed` không lỗi (15 user, 11 hộ/10 đã duyệt, 20 lô, 50 sản phẩm/44 published, **0 lô công khai**); `route:list` 76 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 126/126.
- Đang làm (PR mở):
  - #57 `feature/S2-3-B05-so-sanh-chot-gia` (TV1, 8208ce4, hôm nay): so sánh, chốt chào giá nhiều hộ, hộ xác nhận + chọn lô, người mua xác nhận đã nhận (B05, G06, T03, T04), `BidDecisionService`, `api-client.js`, D25. Merge sạch, chưa review.
  - #56 `fix/S0-2-lot-seeder-cong-khai` (TV1, 296be62, hôm nay): `LotSeeder` 4 lô BT-2026-0001…0004 + 4 lô NL-2026-0001…0004, QR token cố định, công khai qua `publish()`, 26 ảnh mốc qua ImageService. Chạy thử main + #56 + #57: seed không lỗi, 4 lô `is_public = 1`, 24 mã lô không trùng, 80 route, 143/143 test.
  - #55 `docs/S0-4-d21-anh-moc-lo` (TV3, 446180f, 09/12 tối): 13 dòng `lot_milestone` trong manifest.json – **trùng và xung đột với #56** (#56 đã chứa cả 13 dòng).
  - #50 (TV3), #51 (TV2), #52 (TV2): không có commit mới; vẫn xung đột routes với main. Gộp thử main + #56 + #57 + #50 + #51 + #52 (gộp tay routes): 91 route, 152/152 test, build đạt; `/truy-xuat/bxml202611` và `/truy-xuat/ollogo2611` trả 200 với dữ liệu seed của #56.
- Trễ so với lịch: TV2 và TV3 không có commit hôm nay; #50 mở từ 08/12, #51/#52 từ 09/12 chưa rebase. Chưa bắt đầu: S2-4 (TV1), S2-5 tab sản phẩm showroom, chi tiết sản phẩm `products.show` (TV2), `trace.material` (TV2), N4/N5 (TV2).
- Vi phạm quy trình Git: #53, #54 tác giả tự merge, 0 review; main chưa bật branch protection; `feature/S3-2-cai-dat-tai-khoan` mang mã S3-2 nhưng nội dung là N5; `feature/B06-cai-dat-tai-khoan` 7 ngày không PR, sau main 81 commit; #55 làm trùng việc với #56.
- Ghi chú trưởng nhóm:
  - N1, N2: đã xong (N1: 1ae16d3, 8e104c7; N2: 2f4c7d2). Thôi theo dõi.
  - N3: Đang làm – danh sách xong ở f720b97 (#44); còn chi tiết sản phẩm `products.show` (S2-6) và tab sản phẩm ở showroom `workshops.show` (S2-5) – TV2.
  - N4: Chưa làm – `layouts/public.blade.php` vẫn 2 liên kết "Đăng nhập", "Đăng ký" (main và #52).
  - N5: Đang làm một phần trên #52, không đổi từ 09/12 (thiếu lối vào theo vai trò trong menu, dòng vai trò, `account.edit`/`account.update` cho mọi vai trò, `aria-expanded`, Esc, click ra ngoài, docs/06).
- Điểm chưa đồng nhất (Cao 1 · Trung bình 7 · Thấp 15):
  - [Cao] main chưa có lô công khai/lô nguyên liệu/ảnh mốc → `/truy-xuat/{token}` 404 với dữ liệu mẫu. Đã có bản sửa ở #56 (kiểm tra đạt) – chờ review/merge (TV3 duyệt, TV1 merge).
  - [TB] #55 và #56 cùng thêm 13 dòng `lot_milestone` vào `database/seeders/images/manifest.json` → xung đột; #56 là bản đầy đủ – TV3 đóng #55 sau khi #56 merge.
  - [TB] #52 lệch N5 (`buyer.settings.*` chỉ `role:buyer`; menu `<details>` thiếu a11y) – TV2 (+TV1 route).
  - [TB] docs/06 dòng 75, 85 (header) vẫn mô tả "Đăng nhập", "Đăng ký" riêng và nút "Đăng xuất" riêng, trái N4/N5; docs/05 chưa có `account.*` – TV2.
  - [TB] #52 thêm chế độ tối, hiệu ứng nền, sửa email – ngoài docs/01, HD 12.2, docs/09 – cần họp chốt.
  - [TB] `LotTraceService` (#51), `PostService` (#50) tự viết điều kiện hộ active thay vì `Workshop::active()` đã có trên main (D12) – TV2, TV3.
  - [TB] docs/02 trên main thiếu `LotTraceService` (#51), `PostService` (#50), `AccountSettingsService` (#52) – tác giả PR bổ sung trong PR của mình.
  - [TB] #50, #51, #52 xung đột routes với main – tác giả rebase.
  - [Thấp] 15 mục giữ từ 09/12 (hôm nay không có commit sửa).
- Quyết định/thay đổi thiết kế phát hiện được: D25 (#57, chưa merge): JS trang so sánh ở `resources/js/pages/quote-compare.js` (HD ghi `resources/js/quote-compare.js`), `api-client.js` là module dùng chung; bảng tự làm mới 15 giây khi `sent`/`bidding`; JSON không đưa chào giá `withdrawn`; xung đột chốt trả 409 `QUOTE_LOCKED`. #56: mã lô factory bắt đầu từ 0005, ảnh mốc key `<mã lô>#<sort_order>`.
- Việc ngày mai (11/12):
  - TV1: review + merge #56 (TV3 duyệt) rồi #57 (TV2 duyệt); `feature/S2-4-C05-tin-tuc-giam-sat` (tin tức + giám sát báo giá: `news.*`, `admin.quotes.*`).
  - TV2: rebase #51 (dùng `Workshop::active()`, thêm `trace.material`); `feature/S1-4-B06-header-account-menu` (N4 + N5, lấy phần dùng được từ #52 rồi đóng #52, xóa `feature/B06-cai-dat-tai-khoan`); `feature/S2-6-B01-chi-tiet-san-pham` (N3).
  - TV3: đóng #55 sau khi #56 merge; rebase #50 (dùng `Workshop::active()`, bổ sung `PostService` vào docs/02); review #56.

### 11/12/2026 – Sprint 2
- Đã làm (merge vào main qua PR):
  - PR #56 `fix/S0-2-lot-seeder-cong-khai` (TV1, merge 370c588): 4 lô BT-2026-0001…0004 công khai + 4 lô NL-2026-0001…0004, ảnh mốc. Lỗi Cao "không có lô công khai" đã hết.
  - PR #57 `feature/S2-3-B05-so-sanh-chot-gia` (TV1, merge fb4c557): so sánh, chốt nhiều hộ, hộ xác nhận + chọn lô, người mua xác nhận đã nhận (B05, G06, T03, T04), D25. **S2-3 xong.**
  - Chạy thử trên MariaDB (main fb4c557): `migrate:fresh --seed` không lỗi (15 user, 10/11 hộ đã duyệt, 24 lô / 4 công khai, 4 lô nguyên liệu, 50 sản phẩm / 45 published, 0 mã lô trùng, hộ chưa duyệt không có lô/sản phẩm); `route:list` 80 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 143/143.
- Đang làm (PR mở):
  - #58 `feature/S1-4-B06-header-account-menu` (TV2, 9e54bd4, tối 10/12): N4 + N5, `account.edit`/`account.update` (`/tai-khoan/thong-tin`, mọi vai trò), cập nhật docs/02, 05, 06. Merge sạch vào main, chưa review.
  - #51 `feature/S2-7-B07-landing-truy-xuat` (TV2, e28cfb2, tối 10/12): đã dùng `Workshop::active()`, thêm `trace.material` + `MaterialTraceService`, docs/02. Merge sạch vào main, chưa review.
  - Gộp thử main + #58 + #51 (sửa tay xung đột docs/02): 84 route, 148/148 test, build đạt; `/truy-xuat/bxml202611`, `/truy-xuat/ollogo2611`, `/nguyen-lieu/nlbx202609` trả 200; khách thấy 1 nút "Đăng nhập / Đăng ký"; 4 tài khoản mẫu thấy 1 nút tên, menu đúng mục theo vai trò.
  - #50 (TV3, 08/12) và #55 (TV3, 09/12): không có commit mới; #50 xung đột `routes/artisan.php`, `routes/public.php`; #55 xung đột `manifest.json`.
- Trễ so với lịch (Sprint 2 kết thúc 13/12): chưa bắt đầu S2-4 (TV1), S2-5 showroom đầy đủ, S2-6 phần chi tiết sản phẩm/gợi ý tìm kiếm/"Xem thêm"/cookie đã xem (TV2), phần Admin ẩn sản phẩm/lô của S2-9 (TV3 + TV1). TV3 không có commit từ 09/12.
- Vi phạm quy trình Git: #56, #57 tác giả tự merge, 0 review; main chưa bật branch protection; #52 đã đóng nhưng nhánh `feature/S3-2-cai-dat-tai-khoan` chưa xóa; #55 trùng việc với #56 nhưng vẫn mở.
- Ghi chú trưởng nhóm:
  - N1, N2: đã xong từ trước (thôi theo dõi).
  - N3: Đang làm – danh sách xong (#44); còn `products.show` (S2-6) và tab sản phẩm ở showroom (S2-5) – TV2, chưa có nhánh.
  - N4: Đang làm trên `feature/S1-4-B06-header-account-menu` (#58) – đạt đủ yêu cầu, chờ review/merge.
  - N5: Đang làm trên #58 – đạt: 1 nút tên, dòng tên + vai trò, lối vào theo vai trò, "Thông tin tài khoản", đăng xuất POST + `@csrf`, `aria-expanded`, Enter/Esc/click ngoài, nằm trong menu ☰ ở 375px, docs/05 + docs/06. Còn thiếu: **đổi mật khẩu** trên trang tài khoản; nhãn người mua ghi "Yêu cầu báo giá" (N2: "Yêu cầu báo giá của tôi").
- Điểm chưa đồng nhất (Cao 0 · Trung bình 4 · Thấp 18):
  - [TB] #58 thiếu đổi mật khẩu theo N5 – TV2 (TV1 làm route/controller nếu cần); tên route mới phải ghi vào docs/05 trước.
  - [TB] docs/06 mục 10.4 và docs/05 trên main vẫn mô tả header cũ, chưa có `account.*` – đã có bản sửa ở #58, hết khi #58 merge.
  - [TB] #50 `PostService::findPublished()` tự viết điều kiện hộ active thay vì `Workshop::active()` (D12); xung đột routes với main – TV3.
  - [TB] #55 thêm lại 13 dòng `lot_milestone` đã có trên main (từ #56) → xung đột `database/seeders/images/manifest.json` – TV3 đóng #55, xóa nhánh.
  - [Thấp] 15 mục giữ từ trước + 3 mục mới: #58 và #51 cùng chèn dòng vào bảng mục 3 docs/02 (giữ cả hai khi merge); nhãn "Yêu cầu báo giá" lệch N2; docs/06 dòng 78 ghi khu người mua `/tai-khoan` nhưng `/tai-khoan/thong-tin` dùng cho mọi vai trò (nên ghi chú ở docs/05 mục 9.4).
- Quyết định/thay đổi thiết kế phát hiện được: #58 đặt `account.*` trong `routes/auth.php` (middleware `auth`, không `role:buyer`), chỉ sửa tên + SĐT (email không sửa), SĐT theo mẫu `^(0|\+84)[0-9]{9,10}$`. #51: thẻ Open Graph đẩy qua `@push('styles')`; trang nguyên liệu chỉ liệt kê lô công khai, không bị ẩn.
- Việc ngày mai (12/12):
  - TV1: review #58 (phần auth) và merge #58 trước rồi #51 (giữ cả hai dòng docs/02); bật branch protection cho main (1 review); `feature/S2-4-C05-tin-tuc-giam-sat`.
  - TV2: thêm đổi mật khẩu + sửa nhãn trên #58; xóa nhánh `feature/S3-2-cai-dat-tai-khoan`; `feature/S2-6-B01-chi-tiet-san-pham` (N3).
  - TV3: đóng #55 và xóa nhánh; cập nhật #50 (merge main, dùng `Workshop::active()`); `feature/S2-9-C04-an-san-pham-lo` (phối hợp TV1); review #51.

### 12/12/2026 – Sprint 2
- Đã làm: **không có commit, PR, review hay bình luận mới** trong 24 giờ qua (main vẫn ở fb4c557 từ 11/12 10:52). Không chạy lại `migrate:fresh --seed`/test vì main không đổi; kết quả 11/12 vẫn đúng (80 route, 143/143 test).
- Đang làm (PR mở, không đổi so với 11/12):
  - #58 `feature/S1-4-B06-header-account-menu` (TV2, 9e54bd4): merge sạch vào main, chưa review, vẫn thiếu đổi mật khẩu.
  - #51 `feature/S2-7-B07-landing-truy-xuat` (TV2, e28cfb2): merge sạch vào main, chưa review.
  - #50 `feature/S2-9-A04-bai-viet-cong-khai-lo` (TV3, 08/12): vẫn xung đột với main, 4 ngày không cập nhật.
  - #55 `docs/S0-4-d21-anh-moc-lo` (TV3, 09/12): vẫn xung đột `manifest.json`, trùng việc với #56.
- Trễ so với lịch (Sprint 2 kết thúc 13/12, còn 1 ngày): S2-4 tin tức + giám sát (TV1) chưa có nhánh; S2-5 showroom đầy đủ, S2-6 chi tiết sản phẩm/gợi ý tìm kiếm/"Xem thêm", trang tin tức công khai (TV2) chưa có nhánh; S2-9 (#50) chưa merge, phần Admin ẩn sản phẩm/lô chưa có (TV3 + TV1). TV3 không có commit từ 09/12.
- Vi phạm quy trình Git: main vẫn chưa bật branch protection; nhánh `feature/S3-2-cai-dat-tai-khoan` (#52 đã đóng) chưa xóa; #55 trùng việc vẫn mở; #50, #55 mở quá 2 ngày không cập nhật.
- Ghi chú trưởng nhóm:
  - N1, N2: đã xong từ trước (thôi theo dõi).
  - N3: Đang làm – danh sách xong (#44); còn `products.show` (S2-6) và tab sản phẩm ở showroom (S2-5) – TV2, chưa có nhánh.
  - N4: Đang làm trên `feature/S1-4-B06-header-account-menu` (#58) – đạt, chờ review/merge.
  - N5: Đang làm trên #58 – còn thiếu đổi mật khẩu trên trang tài khoản; nhãn người mua vẫn "Yêu cầu báo giá" (N2: "Yêu cầu báo giá của tôi").
- Điểm chưa đồng nhất (Cao 0 · Trung bình 4 · Thấp 18, giữ nguyên 11/12 do repo không đổi):
  - [TB] #58 thiếu đổi mật khẩu theo N5 – TV2 (TV1 hỗ trợ route/controller).
  - [TB] docs/05, docs/06 mục 10.4 trên main mô tả header cũ, chưa có `account.*` – hết khi #58 merge.
  - [TB] #50 `PostService::findPublished()` tự viết điều kiện hộ active thay vì `Workshop::active()` (D12); xung đột routes – TV3.
  - [TB] #55 trùng 13 dòng `lot_milestone` đã có trên main – TV3 đóng #55, xóa nhánh.
- Quyết định/thay đổi thiết kế phát hiện được: không có mới.
- Việc ngày mai (13/12, ngày cuối Sprint 2):
  - TV1: review + merge #58 (sau khi TV2 thêm đổi mật khẩu) rồi #51; bật branch protection; `feature/S2-4-C05-tin-tuc-giam-sat`.
  - TV2: đổi mật khẩu + sửa nhãn trên #58; xóa nhánh `feature/S3-2-cai-dat-tai-khoan`; `feature/S2-6-B01-chi-tiet-san-pham` (N3).
  - TV3: đóng #55, xóa nhánh; cập nhật #50 (merge main, `Workshop::active()`); review #51; `feature/S2-9-C04-an-san-pham-lo` (phối hợp TV1).

### 13/12/2026 – Sprint 2
- Đã làm (merge vào main qua PR):
  - #58 `feature/S1-4-B06-header-account-menu` (TV2, merge 9ee49d1 tối 12/12): N4 + menu tài khoản N5, `account.edit`/`account.update`, docs/02, 05, 06.
  - #51 `feature/S2-7-B07-landing-truy-xuat` (TV2, merge 6917850): `trace.lot`, `trace.material`. **S2-7 phần truy xuất xong.**
  - #50 `feature/S2-9-A04-bai-viet-cong-khai-lo` (TV3, merge bfb0dbe): bài kể chuyện A04, `PostService` đã dùng `Workshop::active()`.
  - #61 `feature/S2-9-C04-an-san-pham-lo` (TV3, merge 04fe065): Admin ẩn/hiện sản phẩm, lô (C04), `admin.moderation.*`, action `content_hidden`/`content_unhidden`, D27. **S2-9 xong.**
  - #55, #52 đã đóng, nhánh đã xóa.
  - Chạy thử trên MariaDB 10.11 (main 04fe065): `migrate:fresh --seed` không lỗi (15 user, 10/11 hộ đã duyệt, 7 mở cửa, 24 lô / 4 công khai, 0 mã lô trùng, 50 sản phẩm, 50 ảnh; 0 bài viết, 0 tin tức, 0 câu hỏi linh thú); `route:list` 94 route (chỉ `up` không tên), khớp docs/05; `npm run build` đạt; `php artisan test` 154/154.
- Đang làm (nhánh/PR mở; gộp thử từng nhánh với main: build đạt, test đều đạt):
  - TV1: #59 `feature/S2-4-C02-tin-tuc` (Admin tin tức, 164 test đạt), #60 `feature/S2-4-C05-giam-sat-bao-gia` (chứa #59; **xung đột docs/03, docs/05 với main** sau #61; 170 test đạt trên nhánh). Chưa review.
  - TV2: `fix/N5-password-change` (đổi mật khẩu `account.password.update` + nhãn "Yêu cầu báo giá của tôi", 156 đạt, **chưa PR**); `feature/S2-5-G05-showroom` (155 đạt, chưa PR); `feature/S2-6-B01-chi-tiet-san-pham` (`products.show`, `/tim-kiem`, `ajax.suggest`, `StatsRepository::incrementView`, 158 đạt, chưa PR); `feature/S2-4-C02-tin-tuc-cong-khai` (`news.index/show`, 155 đạt, chưa PR); #62 `feature/S3-2-T06-giao-dien-cong-khai` (giao diện mới, cài đặt tài khoản, hiệu ứng; 154 đạt; chưa review).
  - Gộp nối tiếp: S2-6 xung đột docs/02 với #59; S2-5 xung đột docs/06; #62 xung đột `account/edit.blade.php` (với nhánh N5) và `public/home.blade.php` (với tin tức công khai).
- Trễ so với lịch (Sprint 2 kết thúc hôm nay): S2-4 (TV1) chưa merge; S2-5, S2-6 phần chi tiết/tìm kiếm, tin tức công khai (TV2) mới có nhánh, chưa PR. Chưa có nhánh: `/ban-do` (B02), `admin.categories.*` (B01), API `/api/v1` còn lại (B10, B11), `admin.quiz.*`.
- Vi phạm quy trình Git: #50, #61 tác giả tự merge, 0 review; main chưa bật branch protection; `fix/N5-password-change` sai quy ước tên (thiếu mã task) và chưa PR; `feature/S2-4-C02-tin-tuc-cong-khai` mang mã S2-4 nhưng theo D18 thuộc S2-7 của TV2; #62 không có mô tả.
- Ghi chú trưởng nhóm:
  - N1, N2: đã xong từ trước.
  - N3: Đang làm – danh sách xong (#44); `products.show` trên `feature/S2-6-B01-chi-tiet-san-pham`, tab sản phẩm showroom trên `feature/S2-5-G05-showroom` – đều đủ 4 điều kiện, chờ PR.
  - N4: **Đã xong** ở #58 (merge 9ee49d1).
  - N5: Đang làm – menu đã lên main (9ee49d1); đổi mật khẩu + nhãn "của tôi" trên `fix/N5-password-change` (2822ac0), chưa PR.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 4 · Thấp 19):
  - [TB] main thiếu đổi mật khẩu và nhãn "Yêu cầu báo giá của tôi" (N5) – TV2, đã có bản sửa trên `fix/N5-password-change`.
  - [TB] docs/02 mục 3 thiếu `ModerationService` (main, TV3), `SearchService` (S2-6) và `PublicNewsService` (tin tức công khai) – TV3, TV2.
  - [TB] #62 đổi nhiều giao diện (chủ đề sáng/tối, cỡ chữ, hiệu ứng lưu `localStorage`, nền canvas, `x-auth-shell`, trang cài đặt nhiều mục) nhưng không sửa docs/06; chồng phạm vi với nhánh N5 và B08 – TV2.
  - [TB] #60 xung đột docs/03, docs/05 với main; menu "Kiểm duyệt" trong `layouts/admin` (D27) chưa có ở #59/#60 – TV1.
  - [Thấp] 17 mục giữ từ trước + 2 mới: dòng D27 cách bảng quyết định một dòng trống nên không nằm trong bảng (D26 chỉ có trên #59/#60); docs/03 ghi `FULLTEXT(name, description)` cho tìm kiếm nhưng `SearchService` dùng `LIKE` trên `name`.
- Quyết định/thay đổi thiết kế phát hiện được: D27 (C04 Admin do TV3 làm, thêm `admin.moderation.index`); `PUT /tai-khoan/mat-khau` `account.password.update` (nhánh N5); B08 thêm tham số `loai`, gợi ý xen kẽ tối đa 8 (S2-6); cookie `vc_recent` 6 sản phẩm, 30 ngày (S2-6); #62 lưu tùy chọn giao diện ở `localStorage` khóa `vcraft.preferences.v1`.
- Việc ngày mai (14/12, ngày 1 Sprint 3):
  - TV1: merge main vào #60 (giữ cả dòng C04 và C05), thêm menu "Kiểm duyệt"; merge #59 rồi #60; review + merge PR của TV2 theo thứ tự N5 → S2-6 → S2-5 → tin tức công khai; bật branch protection; sau đó `feature/S3-3-C06-thong-ke-nhat-ky`.
  - TV2: mở PR cho 4 nhánh còn lại (nhánh N5 đổi tên thành `fix/S1-4-B06-doi-mat-khau`); thêm `SearchService`, `PublicNewsService` vào docs/02; cập nhật #62 (merge main, docs/06); `feature/S3-1-B11-linh-thu-react`.
  - TV3: `docs/S2-9-C04-dong-bo-tai-lieu` (thêm `ModerationService` vào docs/02, đưa D27 vào bảng); review S2-5, S2-6; `feature/S3-5-seed-noi-dung-that` (ưu tiên 30 câu hỏi linh thú cho S3-1).

### 14/12/2026 – Sprint 3
- Đã làm (merge vào main qua PR, từ tối 13/12):
  - TV3: #63 `docs/S2-9-C04-dong-bo-tai-lieu` (`ModerationService` vào docs/02, D27 vào bảng); #64 `feature/S3-5-seed-noi-dung-that` (30 câu hỏi linh thú, B11); #65 `feature/S3-5-seed-bai-ke-chuyen` (4 bài kể chuyện, A04); #66 `feature/S3-5-seed-300-san-pham` (20 sản phẩm thật theo docs/08 + factory đủ 300, merge f1b527d). Nhánh đã xóa.
  - Chạy thử trên MariaDB 10.11 (main f1b527d): `migrate:fresh --seed` không lỗi (15 user, 10/11 hộ đã duyệt, 24 lô / 4 công khai, 146 mốc, 4 lô nguyên liệu, 300 sản phẩm – 274 hiển thị đủ 4 điều kiện N3, 0 sản phẩm của hộ chưa duyệt, 0 mã lô trùng, 4 bài viết, 30 câu hỏi, 0 tin tức, 0 yêu cầu báo giá); `route:list` 94 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 157/157.
- Đang làm (nhánh/PR mở):
  - TV1: #68 `feature/S3-3-C06-thong-ke-nhat-ky` (mở hôm nay; `StatsRepository` 4 truy vấn PDO, dashboard, `/quan-tri/nhat-ky`, `tools/import_workshops.php` MySQLi; 170 test đạt, build đạt; chạy thử `workshops.csv` thêm 5 hộ, `workshops-loi.csv` rollback đúng). #59, #60 (S2-4) vẫn mở, nay **xung đột docs/09 với main**.
  - TV2: `feature/S3-1-B11-linh-thu-react` (mới hôm nay, `api.v1.quiz.*`, `/kham-pha`, Bé Bình Gốm; 158 test đạt; **chưa PR**); `fix/S1-4-B06-doi-mat-khau` (đã đổi tên theo quy ước), `feature/S2-6-B01-chi-tiet-san-pham`, `feature/S2-5-G05-showroom`, `feature/S2-7-C02-tin-tuc-cong-khai` (đã đổi mã đúng D18) – đều đã merge main tối 13/12 nhưng **vẫn chưa PR**; #62 chưa review (đã thêm docs/06).
  - TV3: #67 `docs/S3-3-C06-tc30-import-csv` (sửa TC30, thêm TC42; tham chiếu `workshops-loi.csv` chỉ có ở #68).
- Trễ so với lịch: Sprint 2 còn S2-4 (TV1), S2-5, S2-6 chi tiết/tìm kiếm, tin tức công khai (TV2) chưa lên main. Chưa có nhánh: `/ban-do` (B02), `admin.categories.*` (B01), `admin.quiz.*` (B11), `/api/v1/products` (B10). Còn 3 ngày tới đóng băng 17/12.
- Vi phạm quy trình Git: #63–#66 tác giả tự merge, 0 review, mô tả trống (#67 cũng trống); main chưa bật branch protection; 4 nhánh TV2 gần 2 ngày chưa PR.
- Ghi chú trưởng nhóm:
  - N1, N2, N4: đã xong từ trước.
  - N3: Đang làm – `products.show` trên `feature/S2-6-B01-chi-tiet-san-pham`, tab sản phẩm showroom trên `feature/S2-5-G05-showroom`; chưa PR.
  - N5: Đang làm – menu đã lên main (9ee49d1); đổi mật khẩu + nhãn "của tôi" trên `fix/S1-4-B06-doi-mat-khau` (2822ac0); chưa PR.
- Điểm chưa đồng nhất (Cao 1 · Trung bình 4 · Thấp 22):
  - [Cao] Seed chỉ có 59 sản phẩm Bình lọ; docs/03 mục 7.6 yêu cầu ≥ 100 và TC27 cần > 72 để bấm "Xem thêm" 3 lần – TV3 (`ProductSeeder`).
  - [TB] 300 sản phẩm seed không có ảnh (bảng `images` 0 dòng `Product`); docs/03 mục 7.6 ghi "ảnh mẫu dùng chung đã resize sẵn" – TV3.
  - [TB] docs/03 mục 7.6 có `NewsSeeder` 12 tin và `QuoteSeeder` 4 yêu cầu nhưng chưa có seeder nào (CSDL 0 tin, 0 yêu cầu) – kịch bản demo C05/B05 thiếu dữ liệu; TV3 (tin, sau #59), TV1 (báo giá, qua `QuoteStateMachine`) – cần họp chốt.
  - [TB] main thiếu chi tiết sản phẩm (N3), đổi mật khẩu (N5), `SearchService`/`PublicNewsService` trong docs/02 – đã có trên nhánh TV2, chờ PR.
  - [TB] Gộp nối tiếp xung đột: #59/#60 ↔ main (docs/09); S2-6 ↔ #68 (`app/Repositories/StatsRepository.php` cùng tạo mới, docs/02); S2-5 ↔ S2-6 (docs/06); #62 ↔ N5/tin tức (`account/edit.blade.php`, `public/home.blade.php`, docs/06) – TV1, TV2.
  - [Thấp] 18 mục giữ từ trước (D27 đã sửa ở #63) + 4 mới: docs/03 mục 7.6 ghi `QuizSeeder` (thực tế `QuizQuestionSeeder`), `PostSeeder` 6 bài (docs/08 chỉ có 4), 20 lô/10 lô nguyên liệu (seed 24/4); #67 phụ thuộc #68; D28 (#68) có thể vào main trước D26 (#59); ảnh `be-binh-gom.png` 1,3 MB.
- Quyết định/thay đổi thiết kế phát hiện được: D28 trên #68 (hộ theo `users.status`, đăng nhập sai 24h tính ở PHP, lọc nhật ký `?hanh-dong=&tu-ngay=&den-ngay=`, `ActivityLog::ACTIONS`, import cho hộ `active` + `approved_at`, CSV lỗi tách `workshops-loi.csv`); S3-1 `GET /api/v1/quiz` giới hạn `limit` 1–30, câu hỏi `is_active = false` trả 404 khi trả lời.
- Việc ngày mai (15/12):
  - TV1: review + merge #67 sau #68; merge main vào #59/#60 (giữ D26, D27, D28), merge #59 → #60; review PR TV2 theo thứ tự N5 → S2-6 → S2-5 → tin tức công khai; `feature/S3-3-B01-quan-tri-danh-muc-cau-hoi` (`admin.categories.*`, `admin.quiz.*`); bật branch protection.
  - TV2: mở PR 4 nhánh Sprint 2 + `feature/S3-1-B11-linh-thu-react`; S2-6 khi gộp sau #68 giữ bản `StatsRepository` của #68; `feature/S3-2-B02-ban-do` (`/ban-do`).
  - TV3: `fix/S3-5-T09-seed-binh-lo-anh` (≥ 100 Bình lọ, ảnh dùng chung cho sản phẩm); `feature/S3-5-C02-seed-tin-tuc` sau #59; review PR TV2; bắt đầu chạy checklist Mục 14 (docs/07).

### 15/12/2026 – Sprint 3
- Đã làm (merge vào main qua PR, từ tối 14/12):
  - TV1: #59 `feature/S2-4-C02-tin-tuc` (CRUD tin tức + ảnh bìa, D26).
  - TV2: #70 `fix/S1-4-B06-doi-mat-khau` (N5), #71 `feature/S2-6-B01-chi-tiet-san-pham` (chi tiết + tìm kiếm, N3), #72 `feature/S2-5-G05-showroom` (N3), #73 `feature/S2-7-C02-tin-tuc-cong-khai`, #62 `feature/S3-2-T06-giao-dien-cong-khai`, #74 `feature/S3-1-B11-linh-thu-react`, #75 `feature/S3-2-B02-ban-do` (`/ban-do`).
  - TV3: #69 `fix/S3-5-T09-seed-binh-lo-anh`, #76 `feature/S3-5-C02-seed-tin-tuc` (12 tin), #78 `feature/S3-5-A04-sau-bai-ke-chuyen` (6 bài, thêm bài 3 vào docs/08). Nhánh đã merge đều đã xóa.
  - Chạy thử trên MariaDB 10.11 (main 5302e26): `migrate:fresh --seed` không lỗi (15 user, 10/11 hộ đã duyệt, 24 lô / 4 công khai, 146 mốc, 4 lô nguyên liệu, 300 sản phẩm – 279 hiển thị đủ 4 điều kiện N3, 139 Bình lọ, 300 ảnh sản phẩm, 0 sản phẩm của hộ chưa duyệt, 0 mã lô trùng, 6 bài viết, 30 câu hỏi, 12 tin đủ 4 chuyên mục, 0 yêu cầu báo giá); `route:list` 110 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 177/177.
- Đang làm (PR mở): TV1 #60 `feature/S2-4-C05-giam-sat-bao-gia` (đã merge main, gộp sạch, chưa review), #68 `feature/S3-3-C06-thong-ke-nhat-ky` (**xung đột main**: `app/Repositories/StatsRepository.php` add/add, docs/02); TV2 #77 `feature/S3-2-B02-ban-do-fullscreen` (bản đồ toàn màn hình + 5 commit T06 chuyển cảnh); TV3 #67 `docs/S3-3-C06-tc30-import-csv` (chờ #68).
- Trễ so với lịch: S2-4 (C05) và S3-3 (C06) chưa lên main. Chưa có nhánh: `admin.categories.*` (B01), `admin.quiz.*` (B11), `api.v1.workshops.show`, `api.v1.products.index`, `api.v1.lots.show`, `QuoteSeeder`, S3-4 rà bảo mật (docs/07 mục 14.2). Còn 2 ngày tới đóng băng 17/12.
- Vi phạm quy trình Git: 11 PR merge từ tối 14/12 đều 0 review, phần lớn tác giả tự merge (TV2 merge 6 PR trong 3 phút sáng 15/12); #62, #69, #76, #78 mô tả trống; #60 tiêu đề là tên nhánh tự sinh; #77 trộn việc T06 vào nhánh B02; main chưa bật branch protection.
- Ghi chú trưởng nhóm: N1, N2, N4 đã xong từ trước; N3 đã xong (#71 merge 63146e1, #72 merge 77590d5); N5 đã xong (#70 merge 7f7494f). Thôi nhắc từ 16/12.
- Điểm chưa đồng nhất (Cao 1 · Trung bình 3 · Thấp 21):
  - [Cao] #68 xung đột main ở `StatsRepository` (main có `incrementView()` từ S2-6, #68 tạo mới cả lớp) và docs/02; chặn C06 và #67 – TV1 (giữ cả `incrementView()` và 4 truy vấn PDO).
  - [TB] docs/03 mục 7.6 có `QuoteSeeder` 4 yêu cầu nhưng chưa có (0 yêu cầu báo giá) – kịch bản demo B05/C05 phải tạo tay – TV1 (qua `QuoteStateMachine`).
  - [TB] docs/05 mục 9.5, 9.7 có `admin.categories.*`, `admin.quiz.*`, `api.v1.workshops.show`, `api.v1.products.index`, `api.v1.lots.show` nhưng code chưa có, chưa có nhánh – cần họp chốt làm hay ghi quyết định bỏ – TV1 (admin), TV2 (API).
  - [TB] #77: lớp `.page-transition` (fixed, z-index 2000) mặc định phủ kín trang, chỉ trượt đi khi JS chạy; mỗi lần bấm link chờ 650 ms; dùng mã màu cứng thay biến `--color-*`; docs/06 chưa mô tả – TV2.
  - [Thấp] 20 mục giữ từ trước (đã đóng: PostSeeder 6 bài, thứ tự D26/D28) + 1 mới: script chuyển cảnh #77 không bỏ qua Ctrl/Cmd-click.
- Quyết định/thay đổi thiết kế phát hiện được: docs/05 thêm `account.password.update` (PUT `/tai-khoan/mat-khau`), `admin.news.*` `->except(['show'])` (D26), `ajax` gợi ý nhận `loai=ho|san-pham`, `answer_index: null` = hết giờ (B11); docs/08 thêm bài 3 cho mỗi hộ chính.
- Việc ngày mai (16/12):
  - TV1: gộp main vào #68 (`feature/S3-3-C06-thong-ke-nhat-ky`), merge #68 rồi #67; review + merge #60; `feature/S3-3-B01-quan-tri-danh-muc-cau-hoi` hoặc ghi quyết định bỏ; `feature/S3-5-B05-seed-bao-gia`; bật branch protection.
  - TV2: sửa #77 (lớp chuyển cảnh không chặn trang khi chưa có JS, dùng biến màu, cập nhật docs/06); `feature/S3-2-B10-api-cong-khai` nếu nhóm chốt làm; responsive 375px toàn trang công khai.
  - TV3: review #60, #68, #77; chạy checklist docs/07 mục 14 trên main, ghi lỗi thành nhánh `fix/S3-5-...`.

### 16/12/2026 – Sprint 3
- Đã làm (merge vào main qua PR, từ tối 15/12):
  - TV1: #60 `feature/S2-4-C05-giam-sat-bao-gia` (giám sát báo giá, mời thêm hộ, hủy yêu cầu – C05, merge 6fbd6c1). **S2-4 xong.** #79 `feature/S3-5-B05-seed-bao-gia` (`QuoteSeeder` 4 yêu cầu qua `QuoteStateMachine`, merge c5c9ba9). Nhánh đã xóa.
  - Chạy thử trên MariaDB 10.11 (main c5c9ba9): `migrate:fresh --seed` không lỗi (15 user, 10/11 hộ đã duyệt, 24 lô / 4 công khai, 300 sản phẩm, 6 bài viết, 12 tin, 30 câu hỏi; 4 yêu cầu báo giá: 1 `draft`, 1 `bidding` có 3 chào giá, 1 `in_production`, 1 `delivered` – khớp docs/03 mục 7.6; 15 dòng `quote_status_logs`); `route:list` 113 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 191/191.
- Đang làm (PR mở; gộp thử lần lượt #68 → #67 → #77 với main: không xung đột, test 204 rồi 207/207 đạt, build đạt, `tools/import_workshops.php` thêm 5 hộ):
  - TV1: #68 `feature/S3-3-C06-thong-ke-nhat-ky` (đã gộp main, giữ cả `incrementView()` và 4 truy vấn PDO; chưa review).
  - TV2: #77 `feature/S3-2-B02-ban-do-fullscreen` (bản đồ toàn màn hình, cửa trượt trang chủ T06, thêm `api.v1.workshops.show`, `api.v1.products.index`, `api.v1.lots.show` – B10, B01, B07; chưa review).
  - TV3: #67 `docs/S3-3-C06-tc30-import-csv` (chờ #68).
- Trễ so với lịch (đóng băng 17/12): S3-3 (C06) và API `/api/v1` chưa lên main; chưa có nhánh `admin.categories.*` (B01), `admin.quiz.*` (B11); S3-4 rà bảo mật chưa có nhánh (kiểm tra tĩnh: `Options -Indexes`, `delivery_address` cast `encrypted`, cookie `http_only` + `lax`, không `{!!` in dữ liệu, không SQL raw – đều đạt); docs/07: 0/41 ca có kết quả ở cột "Đạt?" dù docs/07 ghi chạy lần cuối 16/12.
- Vi phạm quy trình Git: #60 tác giả tự merge, 0 review, tiêu đề tự sinh, mô tả trống; #79 merge không có review chính thức; #77 gộp việc T06 + API B10 vào nhánh B02, commit tiếng Anh không mã task; main chưa bật branch protection.
- Ghi chú trưởng nhóm (N1–N5): đã xong hết (N1, N2, N4 từ trước; N3 #71, #72; N5 #70). Không nhắc nữa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 4 · Thấp 22):
  - [TB] docs/05 mục 9.5 có `admin.categories.*` (B01) và `admin.quiz.*` (B11) nhưng code chưa có, chưa có nhánh, mai đóng băng – cần họp chốt: ghi quyết định bỏ (danh mục cố định 7, câu hỏi do seed) và xóa khỏi docs/05 – TV1.
  - [TB] API `/api/v1` 3 route chỉ có trên #77; docs/05 ghi `api.v1.workshops.show` dùng `WorkshopMapController`, #77 dùng `WorkshopApiController`; docs/02 chưa có 3 controller mới – TV2.
  - [TB] #77: ảnh cửa `public/images/cua-sen.png` 2,4 MB (PNG 1672×941) và bản trùng `Cua_truot.png` 2,4 MB ở thư mục gốc không dùng; cửa chỉ đóng lại sau khi ảnh tải xong (trang đã hiện rồi mới bị phủ) và bắt bấm mở ở mọi lần vào trang chủ – trái docs/07 mục 14.3 (Lighthouse, ảnh nhẹ) – TV2.
  - [TB] docs/07: cột "Đạt?" trống cả 41 ca, checklist mục 14 chưa đánh dấu – TV3.
  - [Thấp] 21 mục giữ từ trước (đã đóng: xung đột #68, thiếu `QuoteSeeder`, lớp chuyển cảnh phủ trang khi chưa có JS, mã màu cứng ở #77) + 1 mới: commit #77 không có mã task.
- Quyết định/thay đổi thiết kế phát hiện được: docs/05 mục 9.5 ghi rõ tham số `admin.quotes.*` (lọc `?trang-thai=&loai=&q=`, body `workshop_ids`, `reason`); docs/03 thêm action `workshop_invited`; docs/02 thêm `QuoteMonitorService`; `QuoteSeeder` chạy qua service thật (không gán `status` trực tiếp); #77: cửa trượt trang chủ chờ người dùng bấm, tắt khi giảm chuyển động.
- Việc ngày mai (17/12, đóng băng):
  - TV1: review + merge #68 rồi #67; họp chốt B01/B11 quản trị, ghi D29 trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist bảo mật docs/07 mục 14.2 trên main (APP_DEBUG, 419, TC14), lỗi thì `fix/S3-4-...`; bật branch protection.
  - TV2: sửa #77 (ảnh cửa ≤ 300 KB, xóa `Cua_truot.png`, cửa chỉ hiện lần đầu trong phiên, sửa docs/05 + docs/02) rồi nhờ review và merge; kiểm tra 375px theo docs/07 mục 14.4.
  - TV3: review #68, #77; sau khi merge chạy 41 ca docs/07 trên main, ghi cột "Đạt?" trên `docs/S3-5-T09-ket-qua-kiem-thu`; chuẩn bị checklist ngày demo (in nhãn QR).

### 17/12/2026 – Sprint 3 (đóng băng code)
- Đã làm (merge vào main qua PR, từ tối 16/12):
  - TV2: #77 `feature/S3-2-B02-ban-do-fullscreen` (bản đồ toàn màn hình, cửa trượt T06 dùng `cua-sen.webp` 89 KB và chỉ hiện một lần mỗi phiên, xóa `Cua_truot.png`; 3 route `api.v1.workshops.show`, `api.v1.products.index`, `api.v1.lots.show`; linh thú B11 thêm trò nặn gốm/lò nung; menu "Khám phá cùng linh thú" đổi thành "Game"; nút tài khoản trên header chỉ còn chữ cái đầu) – merge ab5355a.
  - TV1: #68 `feature/S3-3-C06-thong-ke-nhat-ky` (4 truy vấn PDO, nhật ký `/quan-tri/nhat-ky`, `tools/import_workshops.php` MySQLi) – merge e748d4b. **S3-3 xong.**
  - TV3: #80 `docs/S3-5-T09-ket-qua-kiem-thu`, #67 `docs/S3-3-C06-tc30-import-csv` – merge 5907b41. Nhánh đã merge đều đã xóa.
  - Chạy thử trên MariaDB 10.11 (main 5907b41): `migrate:fresh --seed` không lỗi (15 user, 10/11 hộ đã duyệt, 24 lô / 4 công khai, 300 sản phẩm – 141 Bình lọ, 0 sản phẩm của hộ chưa duyệt, 6 bài viết, 12 tin, 30 câu hỏi, 4 yêu cầu báo giá đủ 4 trạng thái); `route:list` 117 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 207/207 (sau khi build).
- Đang làm (PR mở): TV3 #81 `docs/S3-5-hoan-thien-ket-qua-kiem-thu` (ghi kết quả TC01, TC28, TC30, TC42; mô tả trống, chưa review).
- Trễ so với lịch: docs/07 mới 4/42 ca "Đạt", 1 "Bị chặn", 37 "Chưa chạy"; checklist 14.2–14.5 chưa đánh dấu mục nào; S3-4 rà bảo mật chưa có nhánh; `admin.categories.*` (B01), `admin.quiz.*` (B11) vẫn chưa làm và chưa có quyết định bỏ.
- Vi phạm quy trình Git: #77, #67, #80 tác giả tự merge, 0 review; #68 do TV3 merge nhưng không có review chính thức; #67, #80, #81 mô tả trống; #80 tiêu đề tự sinh từ tên nhánh; commit 27c59e2 gộp T06 + B11 + giao diện đăng nhập (25 tệp) vào nhánh B02; main chưa bật branch protection.
- Ghi chú trưởng nhóm (N1–N5): N1, N2, N3, N4 đã xong. N5 đã xong ở #70 nhưng #77 (27c59e2) đổi nút thành chữ cái đầu (không còn tên tài khoản, `aria-label="Menu tài khoản"`) và mục menu thành "Cài đặt tài khoản" – lệch N5 và docs/06; cần sửa lại hoặc trưởng nhóm chốt cách mới.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 4 · Thấp 24):
  - [TB] Header: nút tài khoản chỉ hiện chữ cái đầu, docs/06 (dòng 96, 98) và N5 ghi "nút tên tài khoản"; nhãn "Cài đặt tài khoản" khác "Thông tin tài khoản" – TV2.
  - [TB] Ảnh linh thú `resources/images/mascot/*.png` 8 tệp 10,6 MB; `be-binh-states.png` 1,38 MB tải ở mọi trang công khai chỉ để vẽ avatar 58px – trái docs/07 mục 14.3 (ảnh trang đầu < 2 MB, Lighthouse) – TV2.
  - [TB] docs/05 mục 9.5 vẫn có `admin.categories.*`, `admin.quiz.*` (B01, B11) nhưng code không có; docs/02 liệt kê `CategoryController`, `QuizQuestionController` chưa có – cần họp chốt, ghi D29 – TV1.
  - [TB] docs/07: 37/42 ca chưa chạy; ghi chú TC27 "CSDL chỉ có 11 sản phẩm Bình lọ" trong khi seed trên main tạo 141 (máy kiểm thử chưa seed lại) – TV3.
  - [Thấp] 22 mục giữ từ trước (đã đóng: API `/api/v1` lên main và docs/02, docs/05 khớp controller; ảnh cửa ≤ 300 KB) + 2 mới: `be-binh-pixel.png` 886 KB không được dùng; header ẩn toàn bộ menu ở trang đăng nhập/đăng ký chưa ghi docs/06.
- Quyết định/thay đổi thiết kế phát hiện được: docs/05 `api.v1.workshops.show` dùng `WorkshopApiController`; docs/02 chốt tên hàm `StatsRepository` và thêm `tools/data/workshops-loi.csv` (TC30); docs/06 đổi tên mục menu thành "Game", cửa trượt WebP chỉ hiện một lần mỗi phiên.
- Việc ngày mai (18/12 – chỉ sửa lỗi, tập demo):
  - TV1: họp chốt B01/B11, ghi D29 + bỏ 2 dòng docs/05 trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist bảo mật docs/07 mục 14.2 trên main, lỗi thì `fix/S3-4-...`; review + merge #81.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (nút hiện tên tài khoản, nhãn "Thông tin tài khoản"); `fix/S3-1-B11-nen-anh-linh-thu` (PNG → WebP thu nhỏ, xóa `be-binh-pixel.png`); chạy Lighthouse + 375px theo docs/07 mục 14.3–14.4.
  - TV3: seed lại CSDL trên máy, chạy lại TC27 và các ca còn lại trên main, ghi vào `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; tập kịch bản demo TC40 và in thử nhãn QR.

### 18/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: main không có commit mới từ 17/12 13:04 (5907b41). Chạy lại trên MariaDB (main 5907b41): `migrate:fresh --seed` không lỗi (15 user, 11 hộ / 10 đã duyệt / 2 tiêu biểu, 300 sản phẩm / 289 công khai, 24 lô, 4 yêu cầu báo giá); `route:list` 117 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 207/207.
- Đang làm (PR mở):
  - TV2: #82 `fix/S3-2-B09-trang-chu` (18/12 10:35) – thêm mục "Hộ sản xuất tiêu biểu" (tối đa 2, `is_featured` + `Workshop::active()`) và "Sản phẩm nổi bật" (8 sản phẩm published, không ẩn, hộ active) trên trang chủ + `HomeFeaturedTest`. Gộp thử với main: không xung đột, build đạt, 208/208 test. Chưa có review.
  - TV3: #81 `docs/S3-5-hoan-thien-ket-qua-kiem-thu` – gộp sạch với main, chưa review, mô tả trống (sau merge: 4 Đạt, 1 Bị chặn, 37 Chưa chạy).
  - #45 nhật ký tự động.
- Trễ so với lịch: S3-4 rà bảo mật vẫn chưa có nhánh/kết quả; docs/07 checklist 14.2–14.5: 0/24 mục được đánh dấu; 37/42 ca kiểm thử chưa chạy; chưa có nhánh nào trong 4 nhánh giao ngày 17/12 (`fix/S1-4-B06-nut-ten-tai-khoan`, `fix/S3-1-B11-nen-anh-linh-thu`, `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`, `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`).
- Vi phạm quy trình Git: #81 mở 2 ngày chưa review, mô tả trống; main vẫn chưa bật branch protection.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main: nút tài khoản chỉ hiện chữ cái đầu và mục "Cài đặt tài khoản" (từ #77, 27c59e2) – chưa sửa, chưa có quyết định thay thế.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 24):
  - [TB] Header: nút tài khoản chỉ hiện chữ cái đầu, nhãn "Cài đặt tài khoản" – lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] Ảnh linh thú `resources/images/mascot/*.png` ~10,6 MB, `be-binh-states.png` 1,38 MB tải mọi trang – trái docs/07 mục 14.3 – TV2.
  - [TB] docs/05 mục 9.5 `admin.categories.*`, `admin.quiz.*`; docs/02 `CategoryController`, `QuizQuestionController` – code không có, chưa ghi quyết định bỏ – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 37/42 ca chưa chạy, checklist 0/24, TC27 ghi chú số liệu cũ – TV3.
  - [TB] Mới: trang chủ mục "Ông tổ nghề" (`public/home.blade.php:58`) còn câu tạm "Nội dung … sẽ được cập nhật"; docs/08 chưa có nội dung ông tổ nghề – B09/TC32 không đạt dù #82 merge – TV3 (nội dung docs/08) + TV2 (trang).
  - [Thấp] 24 mục giữ nguyên từ 17/12.
- Quyết định/thay đổi thiết kế phát hiện được: #82 thêm `WorkshopDirectoryService::featured()` và `ProductCatalogService::featured()` (docs/02 chưa ghi – Thấp, nếu merge).
- Việc ngày mai (19/12 – chỉ sửa lỗi, tập demo):
  - TV1: review + merge #82, #81; họp chốt B01/B11 → D29 trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist bảo mật docs/07 mục 14.2, lỗi thì `fix/S3-4-<ID>-...`.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5); `fix/S3-1-B11-nen-anh-linh-thu` (WebP); sau khi có nội dung: thay đoạn tạm "Ông tổ nghề" trên `fix/S3-2-B09-ong-to-nghe`.
  - TV3: `docs/S3-5-B09-noi-dung-ong-to-nghe` (docs/08, có nguồn); chạy các ca còn lại + checklist 14.2–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`.

### 19/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: main không có commit mới từ 17/12 13:04 (5907b41). Chạy lại trên MariaDB (main 5907b41): `migrate:fresh --seed` không lỗi (15 user, 11 hộ / 10 đã duyệt / 2 tiêu biểu, 300 sản phẩm / 282 công khai); `route:list` 117 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 207/207. Gộp thử main + #82 + #83 + #81 + `docs/S3-5-B09-noi-dung-ong-to-nghe`: không xung đột, build đạt, 208/208 test, trang chủ lấy được 2 hộ tiêu biểu + 8 sản phẩm.
- Đang làm (nhánh/PR mới hoặc có commit mới từ 18/12 19:00):
  - TV2: #83 `fix/S3-1-B11-nen-anh-linh-thu` (8c33305, 18/12 21:07) – 7 sprite PNG → WebP, `mascot.css` trỏ sang `.webp`; ảnh linh thú dùng trong CSS còn ~0,76 MB (trước ~9,7 MB). Còn `be-binh-gom.png` 1,34 MB và `be-binh-pixel.png` 886 KB không được tham chiếu.
  - TV2: #82 `fix/S3-2-B09-trang-chu` thêm 85ce178 (18/12 21:13) – phân biệt phong cách hai hộ tiêu biểu (truyền thống/hiện đại).
  - TV3: `docs/S3-5-B09-noi-dung-ong-to-nghe` (08292d8, 19/12 13:54) – docs/08 mục 1.2 thêm đoạn gợi ý trang chủ về truyền thuyết tổ nghề kèm 3 nguồn; chưa mở PR.
  - TV3: #81 thêm 14608a7, fbb3f94, 5dd977f (19/12) – TC11, TC13, TC27, TC33 Đạt; TC32 Không đạt (kiểm trên main, #82 chưa merge); ghi chú TC41: mọi sản phẩm hiện ảnh cửa hàng. Sau merge: 8 Đạt, 1 Không đạt, 33 Chưa chạy; checklist 14.2–14.5 vẫn 0/24.
- Trễ so với lịch: S3-4 rà bảo mật vẫn chưa có nhánh/kết quả; 3 PR #81, #82, #83 chưa có review nào (#81 mở từ 17/12); chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5) và `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29).
- Vi phạm quy trình Git: #81 mở hơn 2 ngày chưa review, mô tả trống; `docs/S3-5-B09-noi-dung-ong-to-nghe` chưa mở PR; main vẫn chưa bật branch protection.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (nút tài khoản chỉ hiện chữ cái đầu, mục "Cài đặt tài khoản") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 6 · Thấp 25):
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] Ảnh linh thú ~10,6 MB trên main – #83 đã sửa, chờ review/merge – TV1 (review), TV2.
  - [TB] docs/05 mục 9.5 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code, chưa ghi quyết định – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 ghi "Không đạt" theo main trong khi bản sửa ở #82 – kiểm lại sau merge – TV3.
  - [TB] Trang chủ mục "Ông tổ nghề" (`public/home.blade.php:58`) vẫn là câu tạm; nội dung docs/08 đã có trên nhánh TV3, chưa PR – TV3 (PR) + TV2 (đưa vào trang).
  - [TB] Mới: 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (cửa hàng) – `ProductSeeder.php:20, 124`; D21 dự kiến ảnh sản phẩm qua manifest `owner = "product"` ở S3-5 nhưng chưa làm; TC41 (G04) sẽ không đạt – cần họp chốt – TV3 (ảnh) + TV1 (seeder).
  - [Thấp] 24 mục giữ nguyên + `be-binh-gom.png` 1,34 MB không dùng.
- Quyết định/thay đổi thiết kế phát hiện được: không có quyết định mới; docs/08 mục 1.2 ghi tổ nghề là "truyền thuyết, không phải kết luận lịch sử duy nhất" (khi merge).
- Việc ngày mai (20/12 – chỉ sửa lỗi, tập demo):
  - TV1: review + merge theo thứ tự #82 → #83 → #81; bật branch protection; họp chốt D29 trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`, lỗi thì `fix/S3-4-<ID>-...`; sau khi chốt ảnh sản phẩm: `fix/S3-5-G04-anh-san-pham-seed`.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5); xóa 2 PNG linh thú không dùng ngay trên #83; sau khi docs/08 merge: `fix/S3-2-B09-ong-to-nghe`.
  - TV3: mở PR `docs/S3-5-B09-noi-dung-ong-to-nghe`; điền mô tả #81; sau khi #82 merge chạy lại TC32 và các ca còn lại + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; chuẩn bị ảnh sản phẩm theo phương án được chốt.

### 20/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: không có commit, PR, review hay bình luận mới nào của nhóm từ 19/12 14:59 (commit cuối 5dd977f, TV3). main vẫn ở 5907b41 (17/12 13:04). Các nhánh mở giữ nguyên đầu nhánh như 19/12. Lần chạy này không có MySQL/MariaDB trong môi trường nên chỉ kiểm tra tĩnh; code main và các nhánh không đổi so với lần chạy đạt ngày 19/12 (`migrate:fresh --seed`, 117 route, 207/207 test; gộp thử main + #81 + #82 + #83 + nhánh ông tổ nghề: 208/208).
- Đang làm (PR mở, chưa có review nào): #81 `docs/S3-5-hoan-thien-ket-qua-kiem-thu` (TV3, mở từ 17/12), #82 `fix/S3-2-B09-trang-chu` (TV2), #83 `fix/S3-1-B11-nen-anh-linh-thu` (TV2); `docs/S3-5-B09-noi-dung-ong-to-nghe` (TV3) vẫn chưa mở PR.
- Trễ so với lịch: HD mục 5.2 giả định thi khoảng tuần 21/12 nhưng 3 PR sửa lỗi chưa merge; S3-4 rà bảo mật chưa có nhánh/kết quả; docs/07 checklist 14.2–14.5: 0/24; 33/42 ca chưa chạy (tính cả #81); chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04).
- Vi phạm quy trình Git: #81 mở 3 ngày chưa review, mô tả trống; #82, #83 mở 2 ngày chưa review; `docs/S3-5-B09-noi-dung-ong-to-nghe` 1 ngày chưa mở PR; main vẫn chưa bật branch protection.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 6 · Thấp 25) – giữ nguyên như 19/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] Ảnh linh thú ~10,6 MB trên main – #83 đã sửa, chờ review/merge – TV1 (review), TV2.
  - [TB] docs/05 mục 9.5 (dòng 169, 177) `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 "Không đạt" theo main, bản sửa ở #82 – TV3.
  - [TB] Trang chủ mục "Ông tổ nghề" (`public/home.blade.php:58`) vẫn là câu tạm; nội dung docs/08 trên nhánh TV3 chưa PR – TV3 + TV2.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), TC41 (G04) sẽ không đạt – cần họp chốt – TV3 + TV1.
  - [Thấp] 25 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (21/12 – có thể là ngày thi):
  - TV1: sáng sớm review + merge #82 → #83 → #81 (gộp thử đã đạt 19/12), sau đó cả nhóm `git pull`, `migrate:fresh --seed`, `npm run build`; họp 15 phút chốt D29 (bỏ B01/B11 quản trị khỏi docs) và ảnh sản phẩm (ghi D30 là giới hạn đã biết) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ sửa `layouts/public.blade.php`); nếu docs/08 kịp merge: `fix/S3-2-B09-ong-to-nghe`.
  - TV3: mở PR `docs/S3-5-B09-noi-dung-ong-to-nghe`; điền mô tả #81; sau merge chạy lại TC32 + các ca demo (TC40) trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`.

### 21/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm (merge vào main qua PR, từ 20/12 tối):
  - TV1 merge #82 `fix/S3-2-B09-trang-chu` (bf57989), #83 `fix/S3-1-B11-nen-anh-linh-thu` (cd2a787), #81 `docs/S3-5-hoan-thien-ket-qua-kiem-thu` (286f3fe) lúc 20/12 20:17–20:18.
  - TV2: #85 `fix/S3-1-B11-hoan-thien-game` (739d289, merge 1205127, 21/12 11:35) – trang chủ có nội dung "Ông tổ nghề" thật (theo docs/08 mục 1.2, link nguồn S04), game thêm câu giới thiệu + thống kê đúng/sai/hết giờ, gạch chân menu + `prefers-reduced-motion`.
  - Chạy thử trên MariaDB 10.11 (main 1205127): `migrate:fresh --seed` không lỗi (15 user, 11 hộ / 10 đã duyệt / 2 tiêu biểu, 300 sản phẩm / 283 công khai, 24 lô / 4 công khai, 4 yêu cầu báo giá, 30 câu hỏi, 12 tin); `route:list` 117 route (chỉ `up` không tên); `npm run build` đạt; `php artisan test` 208/208.
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (xóa `be-binh-gom.png`, `be-binh-pixel.png` ~2,2 MB; không xung đột với main, chưa review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (08292d8) vẫn chưa mở PR.
- Trễ so với lịch: docs/07 8 Đạt / 1 Không đạt (TC32, kiểm trước khi #82, #85 merge) / 33 Chưa chạy; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5) và `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04).
- Vi phạm quy trình Git: #85 tác giả tự merge sau 1 phút, 0 review, một commit gộp B09 + B11 + T06 trên nhánh tên B11, mô tả PR không có phần "code làm gì – mục giáo trình"; #81, #82, #83 merge không có review chính thức trên GitHub; `docs/S3-5-B09-noi-dung-ong-to-nghe` 2 ngày chưa mở PR; main vẫn chưa bật branch protection.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27):
  - Đã đóng: ảnh linh thú nặng trên main (#83); mục "Ông tổ nghề" để câu tạm (#85).
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 mục 9.5 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa – TV3.
  - [TB] 300 sản phẩm dùng chung một ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21 (manifest `owner = "product"`), ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Mới: nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` thêm "Đoạn gợi ý cho trang chủ" kể về Hứa Vĩnh Kiều với 3 nguồn mới, còn trang chủ trên main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – nếu merge thì docs/08 và trang chủ lệch nhau – TV3.
  - [Thấp] 25 mục giữ nguyên + 2 mới: docs/02 chưa ghi `WorkshopDirectoryService::featured()`, `ProductCatalogService::featured()` (đã lên main); trang chủ khác docs/06 dòng 103 (có hero và mục "Trung tâm Tinh hoa Làng nghề Việt", "Ông tổ nghề" không dùng `blockquote`).
- Quyết định/thay đổi thiết kế phát hiện được: trang chủ dùng hai dị bản tổ nghề (các dòng họ từ Bồ Bát và Nguyễn Minh Tràng), link đọc thêm tới S04; game hiển thị thống kê câu đúng/sai/hết giờ.
- Việc ngày mai (22/12 – chỉ sửa lỗi, tập demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29 và ảnh sản phẩm, ghi trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection (1 review).
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn một lượt game trên điện thoại 375px.
  - TV3: đóng hoặc sửa `docs/S3-5-B09-noi-dung-ong-to-nghe` cho khớp trang chủ rồi mở PR; chạy lại TC32, TC41 và các ca còn lại + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`.

### 22/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: không có commit, PR, review hay bình luận mới nào của nhóm từ 21/12 11:35 (merge #85, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh. Lần chạy này không có MySQL/MariaDB nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (90952c6, mở 20/12, chưa review, vẫn gộp sạch với main). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (08292d8, 19/12) vẫn chưa mở PR (gộp sạch nhưng lệch nội dung trang chủ).
- Trễ so với lịch: docs/07 8 Đạt / 1 Không đạt (TC32, kiểm trước #82, #85) / 33 Chưa chạy; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không nhánh nào trong 3 việc giao ngày 21/12 được bắt đầu.
- Vi phạm quy trình Git: #84 mở 2 ngày chưa review; `docs/S3-5-B09-noi-dung-ong-to-nghe` 3 ngày chưa mở PR; main vẫn chưa bật branch protection. Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 (dòng 43) còn ghi "Không đạt" dù #82 + #85 đã sửa – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (23/12 – chỉ sửa lỗi, tập demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 23/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ hai liên tiếp không có commit, PR, review hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 lúc 21/12 11:35, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh, vẫn gộp sạch với main. Môi trường chạy không có MySQL và vendor/ nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (90952c6, mở 20/12, 3 ngày chưa review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (08292d8, 19/12) 4 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn 8 Đạt / 1 Không đạt (TC32, dòng 43) / 33 Chưa chạy; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao ngày 21/12 và 22/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 3 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 4 ngày chưa mở PR; main vẫn chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12, 22/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (24/12 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 24/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ ba liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 lúc 21/12 11:35, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh, vẫn gộp sạch với main. Môi trường chạy không có MySQL và vendor/ nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (90952c6, mở 20/12, 4 ngày chưa review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (08292d8, 19/12) 5 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn 8 Đạt / 1 Không đạt (TC32) / 33 Chưa chạy; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao từ 21/12 đến 23/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 4 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 5 ngày chưa mở PR; main vẫn chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–23/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (25/12 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 27/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ tư liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 lúc 21/12 11:35, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh, vẫn gộp sạch với main. Nhật ký không có mục 25/12 và 26/12. Môi trường chạy không có MySQL và vendor/ nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (90952c6, mở 20/12, 7 ngày chưa review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (08292d8, 19/12) 8 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn 8 Đạt / 1 Không đạt (TC32) / 33 Chưa chạy; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao từ 21/12 đến 24/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 7 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 8 ngày chưa mở PR; main vẫn chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–24/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: 33/42 ca chưa chạy, checklist 0/24; TC32 (dòng 43, 63) còn ghi "Không đạt" dù #82 + #85 đã sửa – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (28/12 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 28/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ năm liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 ngày 21/12, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh (90952c6, 08292d8), vẫn gộp sạch với main. Môi trường chạy có PHP 8.3 nhưng không có MySQL và vendor/ nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (mở 20/12, 8 ngày chưa review; hai ảnh bị xóa không còn được tham chiếu trong resources/ và app/). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (19/12) 9 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn còn TC32 "Không đạt" và đa số ca "Chưa chạy"; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao từ 21/12 đến 27/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 8 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 9 ngày chưa mở PR; main chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–27/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: TC32 (dòng 43, 63) còn ghi "Không đạt" dù #82 + #85 đã sửa; nhiều ca chưa chạy, checklist 0/24 – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (29/12 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 29/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ sáu liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 ngày 21/12, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh (90952c6, 08292d8), vẫn gộp sạch với main. Môi trường chạy có PHP nhưng không có MySQL nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (mở 20/12, 9 ngày chưa review, 0 review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (19/12) 10 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn còn TC32 "Không đạt" (dòng 43, 63) và 34 dòng "Chưa chạy"; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao từ 21/12 đến 28/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 9 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 10 ngày chưa mở PR; main chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–28/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa; nhiều ca chưa chạy, checklist 0/24 – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (30/12 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 30/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ bảy liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 ngày 21/12, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh (90952c6, 08292d8), vẫn gộp sạch với main. Môi trường chạy có PHP, Composer nhưng không có MySQL nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (mở 20/12, 10 ngày, 0 review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (19/12) 11 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn còn TC32 "Không đạt" và 34 dòng "Chưa chạy"; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao từ 21/12 đến 29/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 10 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 11 ngày chưa mở PR; main chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–29/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa; 34 dòng chưa chạy, checklist 0/24 – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (31/12 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 31/12/2026 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ tám liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 ngày 21/12, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh (90952c6, 08292d8). Môi trường chạy có PHP nhưng không có MySQL nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (mở 20/12, 11 ngày, 0 review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (19/12) 12 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn còn TC32 "Không đạt" (dòng 43, 63) và 34 dòng "Chưa chạy"; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Không việc nào giao từ 21/12 đến 30/12 được bắt đầu.
- Vi phạm quy trình Git: #84 chưa review 11 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 12 ngày chưa mở PR; main chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–30/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa; 34 dòng chưa chạy, checklist 0/24 – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (01/01/2027 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 01/01/2027 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ chín liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 ngày 21/12, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh (90952c6, 08292d8). Môi trường chạy không có MySQL nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (mở 20/12, 12 ngày, 0 review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (19/12) 13 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn còn TC32 "Không đạt" (dòng 43) và 34 dòng "Chưa chạy"; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Hướng dẫn ghi thi đợt 2 tuần 16–17: chưa thấy ghi nhận buổi tập demo nào trong repo.
- Vi phạm quy trình Git: #84 chưa review 12 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 13 ngày chưa mở PR; main chưa bật branch protection. Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–31/12:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa; 34 dòng chưa chạy, checklist 0/24 – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (02/01/2027 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.

### 02/01/2027 – Sprint 3 (sau đóng băng: chỉ sửa lỗi, tập demo)
- Đã làm: lần thứ mười liên tiếp không có commit, PR, review, issue hay bình luận mới nào của nhóm (hoạt động cuối: merge #85 ngày 21/12, 1205127). main vẫn ở 1205127; hai nhánh mở giữ nguyên đầu nhánh (90952c6, 08292d8). Môi trường chạy có PHP nhưng không có MySQL nên chỉ kiểm tra tĩnh; code main không đổi so với lần chạy đạt ngày 21/12 (`migrate:fresh --seed`, 117 route, `npm run build`, 208/208 test).
- Đang làm: TV2 #84 `fix/S3-1-B11-xoa-anh-khong-dung` (mở 20/12, 13 ngày, 0 review). TV3 `docs/S3-5-B09-noi-dung-ong-to-nghe` (19/12) 14 ngày chưa mở PR.
- Trễ so với lịch: docs/07 vẫn còn TC32 "Không đạt" (dòng 43, 63) và 34 dòng "Chưa chạy"; checklist 14.2–14.5: 0/24; S3-4 rà bảo mật chưa có nhánh/kết quả; chưa có `fix/S1-4-B06-nut-ten-tai-khoan` (N5), `docs/S3-4-B01-B11-chot-pham-vi-quan-tri` (D29); chưa chốt ảnh sản phẩm (G04). Chưa thấy ghi nhận buổi tập demo nào trong repo.
- Vi phạm quy trình Git: #84 chưa review 13 ngày; `docs/S3-5-B09-noi-dung-ong-to-nghe` 14 ngày chưa mở PR; main chưa bật branch protection (API trả "Branch not protected"). Các nhánh đã merge đều đã xóa.
- Ghi chú trưởng nhóm (N1–N5): N1–N4 đã xong. N5 vẫn lệch trên main (`layouts/public.blade.php:43` nút chỉ hiện chữ cái đầu, `aria-label="Menu tài khoản"`; dòng 49 "Cài đặt tài khoản" thay vì "Thông tin tài khoản / Cài đặt") – chưa có nhánh sửa.
- Điểm chưa đồng nhất (Cao 0 · Trung bình 5 · Thấp 27) – giữ nguyên như 21/12–01/01:
  - [TB] Header lệch N5, docs/06 dòng 96, 98 – TV2.
  - [TB] docs/05 dòng 169, 177 `admin.categories.*`, `admin.quiz.*`, docs/02 `CategoryController`, `QuizQuestionController` không có trong code – cần họp chốt (D29) – TV1.
  - [TB] docs/07: TC32 còn ghi "Không đạt" dù #82 + #85 đã sửa; 34 dòng chưa chạy, checklist 0/24 – TV3.
  - [TB] 300 sản phẩm dùng chung ảnh `ba-xoan-trung-bay.jpg` (`ProductSeeder.php:20, 124`), lệch D21, ảnh hưởng TC41 (G04) – cần họp chốt – TV3 + TV1.
  - [TB] Nhánh `docs/S3-5-B09-noi-dung-ong-to-nghe` kể dị bản Hứa Vĩnh Kiều, trang chủ main dùng dị bản Nguyễn Minh Tràng (S04) theo docs/08 mục 1.2 – TV3.
  - [Thấp] 27 mục giữ nguyên.
- Quyết định/thay đổi thiết kế phát hiện được: không có.
- Việc ngày mai (03/01/2027 – chỉ sửa lỗi, tập demo; ưu tiên chạy kiểm thử trước demo):
  - TV1: review + merge #84; họp 15 phút chốt N5, D29, ảnh sản phẩm (ghi D29, D30) trên `docs/S3-4-B01-B11-chot-pham-vi-quan-tri`; chạy checklist docs/07 mục 14.2 trên `docs/S3-4-checklist-bao-mat`; bật branch protection.
  - TV2: `fix/S1-4-B06-nut-ten-tai-khoan` (N5, chỉ `layouts/public.blade.php` + CSS header); thử trọn game ở 375px.
  - TV3: sửa TC32 + chạy các ca demo + checklist 14.3–14.5 trên `docs/S3-5-T09-ket-qua-kiem-thu-dot-2`; sửa nhánh ông tổ nghề cho khớp trang chủ rồi mở PR, hoặc xóa nhánh.
