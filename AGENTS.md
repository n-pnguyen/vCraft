# vCraft – Luật cho AI (đọc trước khi viết code)

## Dự án
Nền tảng "Triển lãm số" cho làng gốm Bát Tràng (bài tập lớn INT3306).
Vai trò: guest (khách du lịch, không đăng nhập), buyer (người mua),
artisan (hộ/nghệ nhân, do Admin duyệt), admin (Ban quản lý làng nghề).
Yêu cầu có ID trong docs/01-yeu-cau.md. Luôn ghi ID khi trả lời.

## Công nghệ (KHÔNG được thay đổi)
- Laravel 12, PHP 8.2, MySQL (XAMPP), Apache, Vite, Node 20+.
- Trang công khai + khu nghệ nhân + khu người mua: Blade + CSS THUẦN
  (resources/css) + JavaScript THUẦN dạng ES module (resources/js).
- Khu Admin (/quan-tri): Bootstrap 5 + jQuery, entry riêng:
  resources/js/admin.js, resources/css/admin.css.
- Bản đồ: Leaflet + OpenStreetMap. React CHỈ dùng cho widget linh thú
  trong resources/js/mascot/.
- Ảnh: App\Services\ImageService (Intervention Image v3, driver GD).
- QR: App\Services\QrService (simplesoftwareio/simple-qrcode, xuất SVG).

## CẤM
- Tailwind, Bootstrap ngoài /quan-tri, Livewire, Inertia, Vue, Breeze,
  starter kit, Docker, queue/Redis.
- Cài thêm gói composer/npm khi chưa được nhóm đồng ý.
- Sửa migration đã có trên main (hãy tạo migration mới).
- In dữ liệu người dùng bằng {!! !!}. Luôn dùng {{ }}.
- Viết SQL nối chuỗi với dữ liệu người dùng.
- Đổi trạng thái yêu cầu báo giá ngoài App\Services\QuoteStateMachine.
- Lưu ảnh upload mà không qua ImageService (trừ giấy xác nhận hội viên – D16).

## Quy ước
- Bảng/cột: đúng docs/03-co-so-du-lieu.md (tiếng Anh, snake_case).
- URL công khai tiếng Việt không dấu, kebab-case (/san-pham, /ho-san-xuat).
  API công khai: /api/v1/... tiếng Anh. AJAX nội bộ: /ajax/...
  Danh sách route đầy đủ: docs/05-route-api.md. Mọi route có ->name().
- Controller mỏng; nghiệp vụ ở app/Services; kiểm tra hợp lệ bằng
  Form Request (app/Http/Requests), thông báo lỗi tiếng Việt.
- Blade: layouts/public, layouts/workspace (nghệ nhân + người mua),
  layouts/admin. Thành phần dùng lại ở resources/views/components.
- Form luôn có @csrf; PUT/PATCH/DELETE dùng @method. AJAX gửi header
  X-CSRF-TOKEN lấy từ <meta name="csrf-token">.
- Danh sách dùng ->with() (tránh N+1) và ->paginate(24).
- CSS dùng biến trong resources/css/base.css (--color-*, --space-*,
  --radius-*), đặt tên class kiểu BEM: .card, .card__title, .card--featured.
- Comment tiếng Việt ngắn; khi áp dụng kiến thức giáo trình ghi // GT 8.2.1
- Giao diện phải responsive từ 375px; ảnh có alt, loading="lazy".

## Lệnh
- composer install && npm install
- npm run dev            (khi đang code)   | npm run build (trước demo)
- php artisan migrate:fresh --seed && php artisan storage:link
- Test: tạo CSDL vcraft_test (utf8mb4_unicode_ci) trong phpMyAdmin, rồi php artisan test
- Site chạy tại http://vcraft.test (Apache vhost), KHÔNG dùng artisan serve.

## Tài khoản mẫu (mật khẩu: password)
admin@vcraft.test | baxoan@vcraft.test | ongly@vcraft.test | buyer@vcraft.test

## Cách làm việc
1. Trước khi code: liệt kê kế hoạch (tệp sẽ tạo/sửa) và CHỜ xác nhận.
2. Chỉ sửa tệp trong phạm vi task. Không "tiện tay" refactor chỗ khác.
3. Sau khi code: nêu các bước kiểm thử thủ công + mục giáo trình áp dụng.
4. Không chắc thì hỏi, không tự đoán tên cột/route.
