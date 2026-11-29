# 09 – Nhật ký nhóm

TV1 ghi hằng ngày. Dùng khi cần nhớ **vì sao** một quyết định được đưa ra.

- Họp nhanh 15 phút mỗi tối (Zalo/Meet): hôm nay xong gì, mai làm gì, đang vướng gì (HD 4.1).
- Đổi thiết kế thì ghi vào bảng "Quyết định thay đổi thiết kế" **và** sửa tài liệu liên quan trước, rồi mới sửa code (HD 6.2).

## 1. Biên bản họp 15 phút

Mẫu (copy cho mỗi buổi, buổi mới nhất ở trên cùng):

```markdown
### DD/MM/YYYY – có mặt: TV1, TV2, TV3
- Xong: ...
- Mai làm: ...
- Vướng: ...
```

<!-- Ghi buổi họp mới ngay dưới dòng này -->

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

## 3. Việc còn mở

| # | Ngày ghi | Nội dung | Ai xử lý |
| --- | --- | --- | --- |
| O01 | 29/11/2026 | Chốt chữ ký hàm `ActivityLogger`, tham số `StatsRepository::incrementView()`, tên 4 hàm thống kê (docs/02 mục 3) | TV1 |
| O02 | 29/11/2026 | Chốt kiểu các cột chưa ghi kiểu trong docs/03 (`material_batches`, `quote_status_logs`, `news`, `activity_logs`, `quiz_questions`) | TV1 |
| O03 | 29/11/2026 | npm cài `jquery` 4.1; cân nhắc hạ về `jquery@3` nếu plugin Admin cần | TV1 |
| O04 | 29/11/2026 | Bật Branch protection cho `main`, thêm 2 Collaborator | TV1 |
