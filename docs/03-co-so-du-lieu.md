# 03 – Thiết kế cơ sở dữ liệu

CSDL `vcraft` có **19 bảng nghiệp vụ** + các bảng mặc định của Laravel (`sessions`, `cache`, `jobs`, `password_reset_tokens`).

- Mọi bảng có `id` BIGINT tự tăng và `created_at`/`updated_at` trừ khi ghi khác.
- Collation `utf8mb4_unicode_ci` để lưu tiếng Việt.
- TV1 tạo toàn bộ migration trong Sprint 0 để cả nhóm dùng chung.
- Khóa ngoại: `foreignId()->constrained()`. Xóa theo (`cascadeOnDelete`) cho `certificates`, `lot_milestones`, `quote_status_logs` và các bảng nối; FK cho phép null dùng `nullOnDelete`; còn lại chặn xóa bản ghi cha.
- BOOLEAN mặc định `false` (trừ `quiz_questions.is_active` mặc định `true`).

## 7.1. Người dùng và hộ sản xuất

### users

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| name | VARCHAR(100) | bắt buộc |
| email | VARCHAR(150) | duy nhất, dùng đăng nhập |
| phone | VARCHAR(20) | null |
| password | VARCHAR(255) | băm bcrypt bằng `Hash::make` (GT 8.2.4) |
| role | ENUM('admin','artisan','buyer') | mặc định `buyer` |
| status | ENUM('pending','active','locked','rejected') | mặc định `active`; buyer tự đăng ký = `active`; artisan = `pending` chờ duyệt |
| failed_logins | TINYINT | mặc định 0; ≥ 5 lần thì khóa 15 phút |
| locked_until | DATETIME | null |
| remember_token | VARCHAR(100) | cookie "Ghi nhớ đăng nhập" |

### workshops (hồ sơ xưởng; 1 user artisan ↔ 1 workshop)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| user_id | FK users | duy nhất (quan hệ 1–1) |
| name, slug | VARCHAR(150) | slug duy nhất, ví dụ `lo-gom-co-ba-xoan` |
| owner_name | VARCHAR(100) | tên nghệ nhân/chủ hộ |
| style | ENUM('traditional','modern','mixed') | hướng đi của hộ (B12) |
| short_intro | VARCHAR(300) | hiện trong popup bản đồ |
| family_history | TEXT | lịch sử gia đình (A01) |
| founded_year, generations | SMALLINT, TINYINT | null |
| address | VARCHAR(255) | |
| latitude, longitude | DECIMAL(10,7) | null trong CSDL; bắt buộc khi duyệt (kiểm tra ở Form Request); trong vùng làng (A07, T05) |
| is_open_for_visit | BOOLEAN | đang mở cửa đón khách (B02) |
| opening_hours | VARCHAR(100) | dạng `HH:MM–HH:MM, <ngày>` (D22), ví dụ "08:00–17:00, T2–CN"; giờ trong 06:00–22:00, giờ mở < giờ đóng; ngày là một trong `T2–CN`, `T2–T7`, `T2–T6`, `T7–CN`; null |
| experience_info | TEXT | hoạt động trải nghiệm, giá vé; null |
| video_url | VARCHAR(255) | link YouTube để nhúng iframe; null |
| membership_proof_path | VARCHAR(255) | ảnh giấy xác nhận hội viên làng nghề, dùng khi duyệt (C01); null khi Admin tạo thẳng tài khoản (HD 8.3 bước 5) |
| approved_by, approved_at | FK users, DATETIME | null cho đến khi duyệt |
| reject_reason | VARCHAR(255) | null |
| is_featured | BOOLEAN | hộ tiêu biểu trên trang chủ |

### categories

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| name | VARCHAR(100) | |
| slug | VARCHAR(120) | duy nhất |
| description | VARCHAR(255) | null |
| sort_order | SMALLINT | mặc định 0 |

Dữ liệu: Bát đĩa, Ấm chén, Bình lọ, Đồ thờ cúng, Gốm trang trí, Quà tặng in logo, Gạch gốm.

### category_workshop (bảng nối N–N)

`workshop_id`, `category_id`, khóa chính kép, không có `id` và timestamps. Dùng để chọn "hộ phù hợp" khi gửi yêu cầu báo giá (B03).

### certificates

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop_id | FK workshops | xóa theo |
| title | VARCHAR(200) | |
| issuer | VARCHAR(200) | null |
| issued_on | DATE | null |
| file_path | VARCHAR(255) | PDF hoặc ảnh, ≤ 5 MB |

## 7.2. Sản phẩm, lô sản xuất, truy xuất

### production_lots (lô sản phẩm)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop_id | FK workshops | |
| code | VARCHAR(20) | duy nhất, tự sinh `BT-2026-0001` |
| name | VARCHAR(150) | ví dụ "Lô bình men lam tháng 11" |
| story | TEXT | câu chuyện sản xuất lô (A05) |
| quantity | INT | số sản phẩm trong lô |
| started_on, finished_on | DATE | `finished_on` null khi đang làm |
| status | ENUM('in_progress','completed') | |
| is_public | BOOLEAN | chỉ bật được khi đủ điều kiện C04 |
| qr_token | CHAR(10) | duy nhất, ngẫu nhiên `Str::random(10)`, dùng trong URL QR |
| hidden_by_admin | BOOLEAN | Admin ẩn lô vi phạm |

### lot_milestones (mảng mốc thời gian của lô, T01)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| production_lot_id | FK, xóa theo | |
| stage | ENUM('chon_dat','nhao_dat','tao_hinh','phoi_say','ve_hoa_van','trang_men','nung','hoan_thien','khac') | công đoạn gốm |
| title | VARCHAR(150) | ví dụ "Nung lò gas 1.250°C" |
| happened_on | DATE | không sớm hơn mốc trước, không sau hôm nay |
| description | TEXT | |
| sort_order | SMALLINT | thứ tự hiển thị |

### material_batches (lô nguyên liệu, A06)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop_id | FK workshops | |
| code | VARCHAR(20) | duy nhất, `NL-2026-0001` |
| material_type | ENUM('dat_set','cao_lanh','men','chat_dot','mau_ve','khac') | |
| source_location | VARCHAR(255) | đất lấy ở đâu |
| supplier | VARCHAR(150) | null |
| received_on | DATE | |
| quantity_note | VARCHAR(100) | null |
| description | TEXT | null |
| qr_token | CHAR(10) | duy nhất |

### lot_material (bảng nối N–N)

`production_lot_id`, `material_batch_id`, khóa chính kép, không có `id` và timestamps; xóa theo cả hai phía.

### products

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop_id, category_id | FK | |
| production_lot_id | FK production_lots | bắt buộc (A02: sản phẩm phải có nhật ký; cùng lô cùng QR – T02) |
| name, slug | VARCHAR(150) | slug duy nhất |
| description | TEXT | |
| price | DECIMAL(12,0) | ≥ 0, VNĐ |
| unit | VARCHAR(20) | mặc định "chiếc" |
| dimensions, glaze | VARCHAR(100) | kích thước, loại men; null |
| is_unique | BOOLEAN | sản phẩm độc bản (G05) |
| stock | INT | mặc định 1 |
| status | ENUM('published','hidden') | |
| hidden_by_admin | BOOLEAN | |
| view_count | INT | đếm lượt xem |

**Chỉ mục:** `(category_id, status)`, `(workshop_id)`, `FULLTEXT(name, description)` cho tìm kiếm.

### images (ảnh đa hình – một bảng cho mọi loại ảnh)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| imageable_type, imageable_id | VARCHAR, BIGINT | thuộc Workshop, Product, ProductionLot, LotMilestone, MaterialBatch, Post, News; có chỉ mục |
| path_thumb, path_medium, path_large | VARCHAR(255) | 400px / 800px / 1600px (T08) |
| width, height, size_kb | INT | của bản large |
| alt | VARCHAR(200) | văn bản thay thế |
| sort_order | SMALLINT | ảnh đầu tiên = ảnh đại diện |

### posts (bài kể chuyện của hộ, A04)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop_id | FK workshops | |
| title | VARCHAR(200) | |
| slug | VARCHAR(220) | duy nhất |
| excerpt | VARCHAR(300) | null |
| body | TEXT | |
| published_at | DATETIME | null |

## 7.3. Báo giá và điều phối đơn

### quote_requests

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| code | VARCHAR(20) | duy nhất `YC-2026-0001` |
| buyer_id | FK users | |
| type | ENUM('open','direct') | chung (B03) hoặc đặt thẳng 1 hộ (B04) |
| target_workshop_id | FK workshops | bắt buộc khi `direct` |
| category_id | FK categories | dùng để lọc hộ phù hợp |
| title | VARCHAR(200) | "5.000 cốc in logo Trường ĐH Công nghệ" |
| description | TEXT | yêu cầu kỹ thuật (văn bản, có thể kèm link ảnh mẫu – D23) |
| quantity | INT | ≥ 1 |
| unit | VARCHAR(20) | |
| budget_per_unit | DECIMAL(12,0) | null |
| needed_by | DATE | hạn giao hàng, sau hôm nay |
| bidding_deadline | DATETIME | hạn nhận chào giá, trước `needed_by` |
| delivery_address, contact_phone | TEXT | mã hóa bằng cast `encrypted` (GT 8.2.4) |
| status | ENUM('draft','sent','bidding','accepted','in_production','delivered','cancelled') | chỉ đổi qua `QuoteStateMachine` |
| sent_at, accepted_at, production_started_at, delivered_at, cancelled_at | DATETIME | null |
| cancel_reason | VARCHAR(255) | null |

### quote_invitations (bảng nối N–N yêu cầu ↔ hộ được mời; có `id` và timestamps, xóa theo)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| quote_request_id | FK quote_requests | duy nhất theo cặp `(quote_request_id, workshop_id)` |
| workshop_id | FK workshops | |
| invited_by | FK users | null = hệ thống tự mời; có giá trị = Admin mời thêm (C05) |
| seen_at | DATETIME | null |

### bids (chào giá)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| quote_request_id, workshop_id | FK | duy nhất theo cặp: mỗi hộ 1 chào giá/yêu cầu (sửa được khi còn mở) |
| unit_price | DECIMAL(12,0) | > 0 |
| quantity_offered | INT | 1 ≤ x ≤ `quantity` của yêu cầu (hộ nhận làm một phần – G06) |
| total_price | DECIMAL(14,0) | = `unit_price × quantity_offered`, tính ở server |
| delivery_date | DATE | ≤ `needed_by` được đánh dấu "kịp hạn" |
| note | TEXT | lời chào: uy tín, ưu đãi, giao sớm (A03) |
| status | ENUM('submitted','withdrawn','accepted','rejected') | |
| allocated_quantity | INT | số lượng người mua giao cho hộ khi chốt; null |
| production_lot_id | FK production_lots | lô sản xuất cho đơn này → người mua quét QR được; null |
| confirmed_at | DATETIME | hộ xác nhận bắt đầu sản xuất |

### quote_status_logs

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| quote_request_id | FK quote_requests | xóa theo (xóa yêu cầu nháp thì xóa luôn log) |
| from_status | ENUM giống `quote_requests.status` | null khi tạo nháp |
| to_status | ENUM giống `quote_requests.status` | |
| actor_id | FK users | null = hệ thống |
| note | VARCHAR(255) | null |
| created_at | TIMESTAMP | mặc định thời điểm hiện tại; bảng không có updated_at |

Hiển thị dòng thời gian trạng thái cho người mua.

## 7.4. Tin tức, nhật ký, linh thú

### news (C02, C03)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| author_id | FK users | |
| category | ENUM('gia_nguyen_lieu','lich_cat_dien','chinh_sach','xuc_tien') | |
| title | VARCHAR(200) | |
| slug | VARCHAR(220) | duy nhất |
| summary | VARCHAR(300) | null |
| body | TEXT | |
| is_featured | BOOLEAN | mặc định false |
| published_at | DATETIME | null = bản nháp |

### activity_logs (C06, GT 8.2.3)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| user_id | FK users | null; người gửi request (D24). Việc do hệ thống chịu trách nhiệm vẫn ghi người gửi request, kèm `meta.by = "system"` |
| action | VARCHAR(50) | `login_success`, `login_failed`, `logout`, `artisan_approved`, `artisan_rejected`, `user_locked`, `user_unlocked`, `bid_submitted`, `bid_withdrawn`, `bid_accepted`, `quote_status_changed`, `workshop_invited` (Admin mời thêm hộ, meta `workshop_ids` – D26), `forbidden_access`, `content_hidden`, `content_unhidden` (Admin ẩn/hiện sản phẩm, lô – D27) |
| subject_type, subject_id | VARCHAR(255), BIGINT (`nullableMorphs`) | null |
| ip | VARCHAR(45) | |
| user_agent | VARCHAR(255) | |
| meta | JSON | null |
| created_at | TIMESTAMP | mặc định thời điểm hiện tại; bảng không có updated_at |

### quiz_questions (B11)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| question | TEXT | |
| options | JSON | 4 phần tử |
| correct_index | TINYINT | 0–3 |
| hints | JSON | tối đa 4 gợi ý |
| explanation | TEXT | null |
| source_url | VARCHAR(255) | null |
| sort_order | SMALLINT | mặc định 0 |
| is_active | BOOLEAN | mặc định true |

## 7.5. Quan hệ Eloquent (GT 10.2.6)

| Quan hệ | Kiểu | Khai báo |
| --- | --- | --- |
| User – Workshop | 1–1 | `User::workshop()` hasOne; `Workshop::user()` belongsTo |
| Workshop – Product, ProductionLot, MaterialBatch, Certificate, Post, Bid | 1–N | hasMany / belongsTo |
| Workshop – Category | N–N | belongsToMany qua `category_workshop` |
| ProductionLot – LotMilestone | 1–N | `milestones()` hasMany, `orderBy('happened_on')` |
| ProductionLot – Product | 1–N | sản phẩm cùng lô dùng chung QR |
| ProductionLot – MaterialBatch | N–N | belongsToMany qua `lot_material` |
| QuoteRequest – Bid, QuoteStatusLog | 1–N | hasMany |
| QuoteRequest – Workshop (được mời) | N–N | `invitedWorkshops()` belongsToMany qua `quote_invitations`, `withPivot('seen_at','invited_by')` |
| QuoteRequest – User (buyer), Category, Workshop (target) | N–1 | belongsTo |
| Image – mọi model có ảnh | đa hình | `images()` morphMany; `Image::imageable()` morphTo |
| News – User | N–1 | `author()` belongsTo |

## 7.6. Dữ liệu mẫu (seeder) phải có để demo

| Seeder | Số lượng | Ghi chú |
| --- | --- | --- |
| UserSeeder | 1 admin, 10 artisan, 3 buyer | + 1 artisan `pending` để demo duyệt |
| WorkshopSeeder | 10 hộ | 2 hộ chính nội dung thật (Mục 6.6), 8 hộ phụ; tọa độ trong làng; 7 hộ mở cửa (D11) |
| CategorySeeder | 7 | |
| LotSeeder | 20 lô, ~120 mốc, 10 lô nguyên liệu | 2 lô của hộ chính có ảnh thật từng mốc |
| ProductSeeder | 300 (factory) | chứng minh T09; ảnh mẫu dùng chung đã resize sẵn; ≥ 100 sản phẩm danh mục Bình lọ để TC27 bấm "Xem thêm" 3 lần (cần > 72) |
| QuoteSeeder | 4 yêu cầu | 1 `draft`, 1 `bidding` có 3 chào giá, 1 `in_production`, 1 `delivered` |
| NewsSeeder | 12 tin | đủ 4 chuyên mục |
| PostSeeder | 6 bài | |
| QuizSeeder | 30 câu | từ `docs/08-noi-dung-mau.md` |
