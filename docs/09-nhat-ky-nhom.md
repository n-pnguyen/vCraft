# 09 – Nhật ký nhóm

## 2. Quyết định thay đổi thiết kế

| # | Ngày | Quyết định | Lý do | Tài liệu / tệp bị ảnh hưởng | Người chốt |
| --- | --- | --- | --- | --- | --- |
| D01 | 29/11/2026 | Dự án nằm trong repo git hiện có (`D:\[class]\web\btl\vCraft`), không đặt ở `C:\xampp\htdocs\vcraft` như GT 10.2.2 | Repo đã gắn remote GitHub; vhost Apache trỏ thẳng vào `public/` của repo. Đã thử: `npm run build` chạy được dù đường dẫn có `[ ]` | Mục 11 HD (vhost) | TV1 |
| D02 | 29/11/2026 | Ghim `config.platform.php = 8.2.0` trong `composer.json` | Máy TV1 có XAMPP PHP 8.5; ghim để `composer.lock` vẫn cài được trên PHP 8.2 của các máy khác | `composer.json`, `composer.lock` | TV1 |
| D03 | 29/11/2026 | Dùng `@vitejs/plugin-react@^5`, không dùng bản 6 | Bản 6 yêu cầu Vite 8, Laravel 12 đi kèm Vite 7 | `package.json` | TV1 |
| D04 | 29/11/2026 | Tách `routes/web.php` thành `public.php`, `auth.php`, `artisan.php`, `buyer.php`, `admin.php`, `ajax.php`; `web.php` chỉ `require` | Tránh xung đột Git khi 3 người cùng sửa một tệp (HD 16.1) | docs/02, docs/05 | TV1 |
| D05 | 29/11/2026 | Nhóm `/xuong`, `/tai-khoan`, `/quan-tri` tạm chỉ có middleware `auth`; thêm `role:*` khi có `EnsureRole` (S1-1) | Ghi `role:*` trước khi có middleware thì route đầu tiên được thêm sẽ lỗi | `routes/artisan.php`, `buyer.php`, `admin.php` | TV1 |
| D06 | 29/11/2026 | Bỏ axios (và `resources/js/bootstrap.js`), gọi AJAX bằng `fetch` | Thống nhất một cách gọi AJAX, AI không bị lẫn | `package.json`, `resources/js/app.js` | TV1 |
| D07 | 29/11/2026 | Xóa script `composer dev` và gói `concurrently` | Script chạy `artisan serve` + queue, trái AGENTS.md (chạy qua vhost, không dùng queue) | `composer.json`, `package.json` | TV1 |
| D08 | 29/11/2026 | Thay `welcome.blade.php` mặc định bằng trang tạm dùng `@vite` | Trang mặc định nhúng sẵn Tailwind đã biên dịch, vi phạm quy định không dùng Tailwind | `resources/views/welcome.blade.php` | TV1 |
| D09 | 01/12/2026 | Ảnh giấy xác nhận hội viên của hộ lưu ở disk `local` (`storage/app/private/proofs/...`), chỉ Admin xem qua route riêng có `role:admin` (ví dụ `GET /quan-tri/duyet-ho/{user}/giay-xac-nhan`, trả bằng `Storage::disk('local')->response()`) – làm ở S1-1/S1-2. Ảnh mẫu trong seeder tạm để disk `public` vì là dữ liệu giả | Giấy tờ cá nhân, không được công khai (GT 8.2.5, kiểm soát truy cập; A08, C01) | `database/seeders/WorkshopSeeder.php`, đơn đăng ký hộ, trang duyệt hộ | TV1 |
| D10 | 01/12/2026 | Giữ `laravel/sanctum` và bảng `personal_access_tokens` (do `php artisan install:api` tạo, HD 3.2) dù docs/03 không liệt kê; xóa route mặc định `GET /api/user` | API `/api/v1` công khai, chỉ đọc, không dùng token; route mặc định không có tên và không có trong docs/05 | `routes/api.php` | TV1 |
| D11 | 01/12/2026 | Chốt **7 hộ mở cửa** (2 hộ chính + 5 hộ phụ), không phải 6 | Seeder và docs/08 đã thống nhất 7; TC05/TC26 chỉ cần có cả hộ mở lẫn hộ đóng (7/3 vẫn đạt) | docs/03 mục 7.6 | TV1 |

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
