# Hướng dẫn thực hiện BTL vCraft – Gốm Bát Tràng

Nov 29, 2026 · @Nguyen

## 1. Tổng quan và cách dùng tài liệu

Nhóm xây dựng **vCraft – Làng gốm Bát Tràng** bằng Laravel + MySQL, giao diện công khai viết CSS thuần, theo quy trình 5 giai đoạn: *tài liệu trước, vibe code sau*. Thời gian dự kiến khoảng 3 tuần (30/11 – 20/12/2026), giả định thi vấn đáp tuần 16–17 theo lời giảng viên; nếu lịch thi thật muộn hơn, giãn Sprint 3.

### 1.1. Các quyết định đã chốt

| Hạng mục | Lựa chọn | Vì sao |
| --- | --- | --- |
| Nghề | Gốm Bát Tràng | Đã có ý tưởng (linh thú, trang tham khảo BandoLang). Quy trình gốm rõ ràng, dễ làm nhật ký: chọn đất → nhào đất → vuốt/tạo hình → phơi → vẽ → tráng men → nung → thành phẩm |
| Backend | Laravel 12 (PHP 8.2+) | Đúng Chương 10 giáo trình; có sẵn MVC, định tuyến, ORM, phiên, CSRF |
| CSDL | MySQL/MariaDB trong XAMPP | Chương 7; XAMPP có sẵn Apache để áp dụng mod\_rewrite (Chương 9) |
| Giao diện công khai | Blade + **CSS thuần tự viết** + JavaScript thuần | Giảng viên yêu cầu không dùng Bootstrap/thư viện CSS cho phần trưng bày |
| Trang quản trị (Admin) | Blade + Bootstrap 5 + jQuery | Áp dụng Mục 5.2, 5.3 ở khu vực nội bộ, không ảnh hưởng yêu cầu thẩm mỹ phần công khai |
| Linh thú hỏi đáp | Một "đảo" React gắn vào trang Blade, build bằng Vite | Áp dụng Mục 5.4, gọn và độc lập |
| Bản đồ | Leaflet + OpenStreetMap | Miễn phí, không cần API key, đúng gợi ý của đề |
| Xử lý ảnh | Intervention Image (driver GD) | Resize, nén ảnh ở backend |
| Mã QR | simple-qrcode (xuất SVG) | Không cần cài thêm extension |
| Công cụ AI | Cursor / Claude Code / GitHub Copilot (chọn 1, cả nhóm dùng chung) | Mọi công cụ đều đọc được tệp `AGENTS.md` và thư mục `docs/` |

### 1.2. Hai hộ gia đình chính (theo tài liệu ý tưởng)

| Hộ | Hướng đi | Điểm nhấn khi demo |
| --- | --- | --- |
| Lò gốm cổ **Bà Xoan** | Truyền thống: gốm men lam vẽ tay, sản phẩm độc bản, mở cửa đón khách trải nghiệm vuốt gốm | Câu chuyện 4 đời làm nghề, lô gốm có QR, ghim bản đồ "đang mở cửa" |
| Xưởng gốm **Ông Lý** | Hiện đại: gốm quà tặng, in logo doanh nghiệp, nhận đơn sỉ lớn | Chào giá cho đơn "5.000 cốc in logo Trường ĐH Công nghệ" |

Thêm 6–8 hộ phụ (dữ liệu mẫu) để bản đồ có nhiều ghim và luồng đấu giá có nhiều hộ cùng chào giá.

### 1.3. Ngoài phạm vi

VR/thực tế ảo dựng lại làng: giảng viên nói *"thôi chúng ta chưa đặt ở đây"*. Thanh toán trực tuyến: đề không yêu cầu. Chỉ nhắc như hướng phát triển khi vấn đáp.

### 1.4. Cách dùng tài liệu này

1. Cả nhóm đọc Mục 1–5 trong buổi họp đầu tiên.
2. Mục 6–10 là **nội dung các tệp trong thư mục `docs/`** của repo. Copy vào repo, chỉnh tên/ảnh theo nhóm, rồi mới bắt đầu code.
3. Mục 11–12 làm lần lượt theo từng bước, mỗi bước có prompt mẫu cho AI.
4. Mục 13 dùng để tự kiểm tra đã áp dụng đủ giáo trình. Mục 14–15 dùng trong tuần cuối; Mục 16 là rủi ro và prompt dự phòng.
5. Mỗi yêu cầu có **mã ID** (A01, T03…). Ghi ID vào tên nhánh, commit, prompt để truy vết.

Lưu ý: Claude không đọc được repo `github.com/n-pnguyen/vCraft` (không có quyền truy cập), nên hướng dẫn giả định dự án bắt đầu từ đầu. Nếu repo đã có code, giữ phần dùng được và đối chiếu với Mục 5.

## 2. Bảng truy vết yêu cầu (không bỏ sót)

Có **42 yêu cầu** gom từ 3 nguồn: **Đề** = tệp vCraft.pdf (kèm số mục), **GV** = lời giảng viên trong bản ghi âm, **YT** = tài liệu ý tưởng của nhóm. Thêm yêu cầu ngầm **GT** = áp dụng toàn bộ giáo trình. Bảng này cũng là nội dung tệp `docs/01-yeu-cau.md`; cột "Xong" dùng để tích khi kiểm thử (Mục 14).

### 2.1. Yêu cầu chung

| ID | Yêu cầu | Nguồn | Cách đáp ứng trong vCraft | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| G01 | Làm theo nhóm 3 sinh viên | Đề 1 | Phân công ở Mục 4 | Cả nhóm |  |
| G02 | Tự chọn công nghệ frontend/backend | Đề 1, GV | Laravel + MySQL + Blade/CSS thuần (Mục 3) | TV1 |  |
| G03 | Trình bày bằng demo trực tiếp, không cần slide/doc; thi đợt 2 (tuần 16–17) | Đề 1, GV | Kịch bản demo Mục 15; tài liệu chỉ dùng nội bộ để vibe code | Cả nhóm |  |
| G04 | Chọn một nghề truyền thống | Đề 2 | Gốm Bát Tràng | Cả nhóm |  |
| G05 | "Triển lãm số": mỗi hộ có không gian riêng kể chuyện, trưng bày sản phẩm độc bản, minh bạch quy trình | Đề 2 | Trang showroom `/ho-san-xuat/{slug}`; cờ "Độc bản" trên sản phẩm; truy xuất lô | TV2, TV3 |  |
| G06 | Hệ thống giúp BQL phân bổ đơn lớn cho **nhiều hộ cùng thực hiện** | Đề 2 | Người mua chấp nhận **nhiều chào giá**, mỗi hộ một phần số lượng; Admin mời thêm hộ vào yêu cầu (C05) | TV1 |  |
| GT | Áp dụng được toàn bộ nội dung giáo trình | Nhóm | Bảng ánh xạ Chương 1–10 ở Mục 13 | Cả nhóm |  |

### 2.2. Hộ gia đình / Nghệ nhân (Artisan)

| ID | Yêu cầu | Nguồn | Cách đáp ứng | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| A01 | Quản lý hồ sơ xưởng: lịch sử gia đình, hình ảnh xưởng, chứng nhận chất lượng | Đề 3 | Trang `/xuong/ho-so`: form hồ sơ, upload nhiều ảnh xưởng, bảng `certificates` (ảnh hoặc PDF) | TV3 |  |
| A02 | Đăng sản phẩm có giá bán **và** nhật ký sản xuất (nhào đất → vuốt → nung → thành phẩm) | Đề 3 | Sản phẩm bắt buộc thuộc một lô (`production_lot_id`); nhật ký nằm ở lô | TV3 |  |
| A03 | Nhận và phản hồi/chào giá Yêu cầu báo giá: giá, thời gian hoàn thành, kèm lời chào (uy tín lâu đời, khuyến mại, giao sớm…) | Đề 3, GV | Hộp thư `/xuong/bao-gia`; form chào giá: đơn giá, số lượng nhận làm, ngày giao, ghi chú ưu đãi | TV1 |  |
| A04 | Không gian riêng để đăng bài kể chuyện về sản phẩm | GV | Bảng `posts`, CRUD bài viết của hộ, hiển thị trên showroom | TV3 |  |
| A05 | Tạo lô sản phẩm: ảnh đại diện, câu chuyện sản xuất; hệ thống tự sinh QR | GV, Đề 4.1 | `/xuong/lo-san-xuat`: tạo lô → tự sinh `code` + `qr_token` + QR | TV3 |  |
| A06 | Khai báo nguồn nguyên liệu (đất sét lấy ở đâu…); mỗi lô nguyên liệu cũng có QR và liên kết với lô sản phẩm | GV | Bảng `material_batches` + bảng nối `lot_material`; trang `/nguyen-lieu/{token}` | TV3 |  |
| A07 | Khai báo tọa độ xưởng, trạng thái mở cửa đón khách, giờ mở cửa, hoạt động trải nghiệm | Đề 3 (ngầm) | Trường `latitude`, `longitude`, `is_open_for_visit`, `opening_hours`; chọn tọa độ bằng cách click trên bản đồ | TV3 |  |
| A08 | Tài khoản hộ do BQL cấp, không tự kích hoạt | GV | Đơn đăng ký hộ → `status = pending` → Admin duyệt mới đăng nhập được | TV1 |  |

### 2.3. Khách hàng (Buyer) / Khách du lịch (Tourist)

| ID | Yêu cầu | Nguồn | Cách đáp ứng | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| B01 | Xem danh mục sản phẩm theo hộ hoặc theo phân loại | Đề 3 | `/san-pham?danh-muc=&ho=`; trang danh mục; tab sản phẩm trong showroom | TV2 |  |
| B02 | Bản đồ làng nghề tương tác: biết xưởng nào đang mở cửa tham quan/trải nghiệm | Đề 3 | Ghim màu xanh = đang mở, xám = đóng; bộ lọc "Chỉ xưởng đang mở cửa" | TV2 |  |
| B03 | Tạo Yêu cầu báo giá chung; hệ thống gửi đến **hộ phù hợp** để chào giá | Đề 3, GV | Khi gửi, tạo lời mời cho mọi hộ đang hoạt động có cùng danh mục sản xuất | TV1 |  |
| B04 | Đặt hàng trực tiếp cho một hộ (khách quen, ví dụ "đặt hẳn nhà bà Xoan 5.000 cái") | GV | Yêu cầu loại `direct` có `target_workshop_id`, đi cùng máy trạng thái | TV1 |  |
| B05 | Xem lại, so sánh các chào giá và quyết định làm việc với ai | GV | Bảng so sánh chào giá (giá, tổng tiền, ngày giao, ghi chú, hồ sơ hộ), sắp xếp, chấp nhận | TV1 |  |
| B06 | Khách du lịch xem mọi thứ không cần tài khoản; muốn đặt hàng thì phải tự đăng ký | GV | Trang công khai không cần đăng nhập; nút "Yêu cầu báo giá" chuyển tới đăng nhập/đăng ký (buyer tự kích hoạt) | TV1 |  |
| B07 | Quét QR của lô → Landing Page kể lại toàn bộ câu chuyện, quy trình từ ngày đầu tiên | Đề 4.1 | `/truy-xuat/{qr_token}`: dòng thời gian các mốc + ảnh, nguyên liệu, hộ sản xuất, sản phẩm cùng lô | TV2 |  |
| B08 | Tìm kiếm theo sản phẩm, theo hộ, đặt cạnh bản đồ | GV | Ô tìm kiếm có 2 chế độ trên trang chủ, gợi ý tức thì bằng AJAX | TV2 |  |
| B09 | Trang chủ: thấy bản đồ làng ngay đầu; bên dưới là câu chuyện về làng, ông tổ nghề | GV | Hero = bản đồ toàn màn hình; các section: Câu chuyện làng, Ông tổ nghề, Hộ tiêu biểu, Sản phẩm, Tin tức | TV2 |  |
| B10 | Bấm ghim → popup thông tin vắn tắt → mở showroom của hộ | Đề 4.3, GV | Popup: ảnh nhỏ, tên, trạng thái mở cửa, giờ mở, nút "Vào showroom" | TV2 |  |
| B11 | Linh thú dễ thương hỏi đáp khám phá câu chuyện làng nghề, có nút xin gợi ý | YT | Widget React nổi góc phải: câu hỏi, 4 lựa chọn, gợi ý 1/4…4/4, giải thích, điểm | TV2 |  |
| B12 | Hai hộ chính theo 2 hướng khác nhau, đủ bán hàng, giới thiệu, sản phẩm, câu chuyện | YT | Dữ liệu mẫu đầy đủ cho Bà Xoan và Ông Lý (Mục 1.2) | TV3 |  |
| B13 | Bản đồ cấp làng: vào làng trước, phóng to thấy các nhà như showroom | YT, GV | Đường bao làng (polygon) + zoom mặc định cấp làng; click làng thì bay tới các ghim hộ | TV2 |  |

### 2.4. Quản trị viên (Admin – Chủ tịch xã / Hội làng nghề)

| ID | Yêu cầu | Nguồn | Cách đáp ứng | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| C01 | Kiểm duyệt và cấp tài khoản hộ (đúng người trong làng, tránh hàng nhái) | Đề 3, GV | Danh sách đơn chờ duyệt kèm ảnh giấy xác nhận hội viên; Duyệt/Từ chối (có lý do); Admin cũng tạo trực tiếp được tài khoản hộ; khóa/mở khóa | TV1 |  |
| C02 | Quản lý tin tức cộng đồng: giá nguyên vật liệu, lịch cúp điện, chính sách hỗ trợ | Đề 3 | CRUD `news` với 4 chuyên mục, có ảnh bìa, bật/tắt công bố | TV1 |  |
| C03 | Quảng bá, xúc tiến đầu tư | GV | Chuyên mục tin "Xúc tiến – quảng bá"; tin nổi bật lên trang chủ | TV1 |  |
| C04 | BQL yêu cầu mỗi lô phải có thông tin truy xuất | GV | Lô chỉ được công khai khi có ≥ 3 mốc, mỗi mốc ≥ 1 ảnh và có ít nhất 1 lô nguyên liệu; Admin ẩn được lô/sản phẩm vi phạm | TV3 (+TV1) |  |
| C05 | Hỗ trợ phân bổ đơn lớn | Đề 2 | Trang giám sát mọi yêu cầu báo giá; nút "Mời thêm hộ"; hủy yêu cầu vi phạm | TV1 |  |
| C06 | Thống kê, nhật ký hoạt động | GT (Mục 8.2.3) | Dashboard số liệu + bảng `activity_logs` (đăng nhập, duyệt, chấp nhận chào giá, truy cập trái phép) | TV1 |  |

### 2.5. Yêu cầu kỹ thuật

| ID | Yêu cầu | Nguồn | Cách đáp ứng | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| T01 | Lưu vòng đời của lô: mảng các mốc thời gian, mỗi mốc có ảnh chứng minh | Đề 4.1 | Bảng `lot_milestones` (1 lô – nhiều mốc) + ảnh đa hình `images` | TV3 |  |
| T02 | Tự động sinh QR cho mỗi lô; quét ra landing page; sản phẩm cùng lô dùng chung QR của lô | Đề 4.1 | Backend sinh SVG từ URL ngắn `/qr/{token}`; trang sản phẩm hiển thị QR của lô cha | TV3 |  |
| T03 | Máy trạng thái báo giá: Draft Request → Sent to Artisans → Artisans Bidding → Buyer Accepted → In Production → Delivered | Đề 4.2 | Lớp `QuoteStateMachine` + bảng chuyển trạng thái hợp lệ (Mục 8) | TV1 |  |
| T04 | Logic khóa bản ghi và cập nhật trạng thái | Đề 4.2 | Giao tác + `lockForUpdate()`; khóa sửa khi đã gửi; khóa chào giá khi đã chốt; trả 409 khi xung đột | TV1 |  |
| T05 | Tích hợp API bản đồ; ghim theo (lat, lng); click ghim xem popup | Đề 4.3 | Leaflet, dữ liệu ghim từ `GET /api/v1/workshops/map` | TV2 |  |
| T06 | Giao diện đẹp, tập trung hình ảnh; CSS tự làm, không Bootstrap | Đề 4.4, GV | Design system riêng (Mục 10), lưới ảnh lớn, typography có chân | TV2 |  |
| T07 | Upload nhiều ảnh | Đề 4.4 | `<input type="file" multiple>`, xem trước, thanh tiến trình (XMLHttpRequest) | TV3 |  |
| T08 | Tối ưu/resize ảnh ở backend (ảnh điện thoại 2000×2000 → 300–500px, JPEG/PNG nhẹ) | Đề 4.4, GV | `ImageService` sinh 3 cỡ: thumb 400px, medium 800px, large 1600px, JPEG chất lượng 80, xoá ảnh gốc | TV3 |  |
| T09 | Không chậm khi tải danh sách hàng trăm sản phẩm | Đề 4.4 | Phân trang 24/trang, ảnh thumb + `loading="lazy"`, eager loading tránh N+1, nút "Xem thêm" AJAX; seed 300 sản phẩm để chứng minh | TV2, TV3 |  |

### 2.6. Ngoài phạm vi (ghi nhận để không bị hỏi là bỏ sót)

| ID | Nội dung | Nguồn | Xử lý |
| --- | --- | --- | --- |
| X01 | VR dựng làng, bấm vào nhà bà Xoan thấy khung cảnh thật | GV | GV nói chưa đặt ra. Có thể nhúng 1 video/ảnh 360 bằng `iframe` làm "bản xem trước" nếu dư thời gian |
| X02 | Thanh toán trực tuyến | – | Không làm; giao dịch kết thúc ở trạng thái Delivered |

## 3. Công nghệ, công cụ và kiến trúc

Toàn bộ hệ thống là **một ứng dụng Laravel duy nhất** (monolith) chạy trên XAMPP. Không tách frontend/backend thành 2 dự án, không dùng Docker, không dùng token SPA: ít cấu hình nhất, AI sinh code Laravel/Blade rất ổn định.

&#91;embedded content: kiến trúc vCraft · 3 tầng\]

Mỗi yêu cầu đi từ trình duyệt qua Apache, bị `.htaccess` viết lại về `public/index.php`, qua Router và Middleware tới Controller. Controller gọi Service/Model, rồi trả về trang Blade hoặc JSON. Ảnh nền bản đồ (tile OpenStreetMap) do trình duyệt tải thẳng, không qua server.

### 3.1. Phần mềm cần cài (cả 3 máy giống nhau)

| Công cụ | Phiên bản | Dùng để |
| --- | --- | --- |
| XAMPP | bản có PHP 8.2 | Apache + MySQL/MariaDB + PHP + phpMyAdmin |
| Composer | 2.x | Cài Laravel và gói PHP |
| Node.js | 20 hoặc 22 LTS | Vite build CSS/JS, React, Leaflet |
| Git + tài khoản GitHub | mới nhất | Quản lý mã nguồn, Pull Request |
| VS Code hoặc Cursor | mới nhất | Viết code; cài extension: Laravel Blade Snippets, PHP Intelephense |
| Trình duyệt Chrome + Firefox | mới nhất | DevTools (tab Network để xem HTTP), kiểm thử đa trình duyệt |
| Thunder Client (extension VS Code) | mới nhất | Gọi thử REST API |
| cloudflared (Cloudflare Tunnel) | mới nhất | Đưa localhost ra Internet có HTTPS để điện thoại quét QR khi demo |
| Excalidraw hoặc giấy bút | – | Vẽ wireframe, sơ đồ nhanh |

### 3.2. Gói thư viện được phép dùng

| Gói | Cài bằng | Dùng ở đâu |
| --- | --- | --- |
| `laravel/laravel:^12.0` | composer | Khung dự án |
| `laravel/sanctum` | `php artisan install:api` | Tạo `routes/api.php` cho API công khai |
| `intervention/image:^3` | composer | Resize, nén ảnh (T08) |
| `simplesoftwareio/simple-qrcode` | composer | Sinh QR dạng SVG (T02) |
| `leaflet` | npm | Bản đồ (T05) |
| `react`, `react-dom`, `@vitejs/plugin-react` | npm | Widget linh thú (B11) |
| `bootstrap`, `jquery` | npm | **Chỉ** trong khu vực `/quan-tri` |

### 3.3. Không dùng (ghi vào `AGENTS.md` để AI không tự thêm)

- **Tailwind CSS**: Laravel 12 cài sẵn Tailwind trong `resources/css/app.css` và `package.json`. Phải gỡ bỏ ngay khi tạo dự án (Mục 11, bước 4).
- **Bootstrap trên trang công khai**: vi phạm yêu cầu của giảng viên.
- **Starter kit / Breeze / Jetstream**: kéo theo Tailwind và nhiều code khó giải thích. Tự viết đăng nhập bằng `Auth::attempt()` (đúng Mục 8.2.2 giáo trình).
- **Livewire, Inertia, Vue, Next.js, Docker, Redis, hàng đợi (queue)**: vượt mức cơ bản.
- **Google Maps API**: cần thẻ thanh toán; Leaflet đủ dùng.

## 4. Phân công 3 thành viên

Chia theo **khu vực chức năng (vertical slice)**, không chia "người làm frontend, người làm backend": mỗi người làm trọn từ CSDL đến giao diện của khu vực mình, nên khi vấn đáp ai cũng giải thích được đủ MVC. Điền tên thật vào cột đầu.

| Vai | Khu vực phụ trách | Yêu cầu chính | Tài liệu viết (Mục 6) | Chương giáo trình để trả lời vấn đáp |
| --- | --- | --- | --- | --- |
| **TV1 – Trưởng nhóm, nghiệp vụ & quản trị** | Khởi tạo dự án, CSDL (migration, model, seeder khung), đăng nhập/đăng ký/phân quyền, luồng báo giá + máy trạng thái + khóa bản ghi, toàn bộ khu Admin (Bootstrap + jQuery), bảo mật, nhật ký hoạt động, script MySQLi/PDO, cấu hình Apache/.htaccess/vhost | G02, G06, A03, A08, B03–B06, C01–C03, C05, C06, T03, T04 | `AGENTS.md`, `03-co-so-du-lieu.md`, `02-kien-truc.md` (kèm quy ước code), `04-luong-nghiep-vu.md`, phần nội bộ của `05-route-api.md`, `09-nhat-ky-nhom.md` | 1, 6, 7, 8, 9, 10; 5.2–5.3 |
| **TV2 – Giao diện công khai & trải nghiệm** | Design system CSS, layout Blade chung, trang chủ + bản đồ Leaflet, danh mục/tìm kiếm/lọc (AJAX), showroom hộ, landing page truy xuất, tin tức, widget linh thú React, responsive, kiểm thử đa trình duyệt | G05, B01, B02, B07–B11, B13, T05, T06, T09 | `06-giao-dien.md` (sitemap, wireframe, design token), phần API công khai trong `05-route-api.md` | 2, 3, 4, 5.4; 1.8–1.10 |
| **TV3 – Nghệ nhân, truy xuất & dữ liệu** | Khu `/xuong` của nghệ nhân: hồ sơ, ảnh xưởng, chứng nhận, sản phẩm, lô sản xuất + mốc nhật ký, nguyên liệu, bài kể chuyện; `ImageService` (upload nhiều ảnh, resize); `QrService` + trang in QR; nội dung và dữ liệu mẫu (2 hộ chính, 300 sản phẩm, câu hỏi linh thú) | A01, A02, A04–A07, B12, C04, T01, T02, T07, T08 | `01-yeu-cau.md`, `07-kiem-thu.md`, `08-noi-dung-mau.md` | 2.14, 2.16, 4.4–4.6, 6.2, 7.4, 8.2.1, 10.2.5–10.2.6 |

### 4.1. Việc chung, luân phiên

- **Review chéo**: mỗi Pull Request phải có 1 người khác đọc và bấm Approve. Người review phải chạy thử trên máy mình.
- **Họp nhanh 15 phút mỗi tối** (Zalo/Meet): hôm nay xong gì, mai làm gì, đang vướng gì. TV1 ghi 3 dòng vào `docs/09-nhat-ky-nhom.md`.
- **Điểm giao nhau cần thống nhất sớm**: TV1 chốt migration trước ngày 2 (cả nhóm dùng chung); TV2 chốt layout + CSS token trước ngày 3 (TV3 dùng cho trang nghệ nhân); TV3 chốt `ImageService` trước ngày 5 (TV1 dùng cho ảnh tin tức).
- **Mỗi người tự giải thích được code của mình**: sau mỗi task viết 3–5 dòng "đoạn code này làm gì, ứng với mục nào trong giáo trình" vào mô tả Pull Request. Đây là tài liệu ôn thi vấn đáp.

### 4.2. Phần trình bày khi demo

| Thứ tự | Người | Nội dung | Thời lượng |
| --- | --- | --- | --- |
| 1 | TV2 | Trang chủ, bản đồ, showroom, linh thú, tìm kiếm, responsive | 4 phút |
| 2 | TV3 | Đăng nhập nghệ nhân, tạo lô + mốc + upload ảnh, in QR, quét QR bằng điện thoại | 4 phút |
| 3 | TV1 | Người mua tạo yêu cầu → 2 hộ chào giá → chốt → sản xuất → giao; Admin duyệt hộ, tin tức | 5 phút |

## 5. Quy trình phát triển và lịch làm việc

Nhóm dùng quy trình **lặp theo sprint ngắn (Scrum rút gọn)**: phân tích và thiết kế một lần thật kỹ ở Sprint 0, sau đó mỗi sprint 5–6 ngày giao một phiên bản chạy được, cuối mỗi sprint demo nội bộ. Code đóng băng ngày **17/12**; từ đó chỉ sửa lỗi và tập demo.

### 5.1. Năm giai đoạn

1. **Phân tích yêu cầu** – đọc đề + lời giảng viên, lập bảng yêu cầu có ID (Mục 2). Đầu ra: `docs/01-yeu-cau.md`.
2. **Thiết kế** – kiến trúc, CSDL, luồng nghiệp vụ, route/API, giao diện (Mục 6–10). Đầu ra: `docs/02` → `docs/06` + `AGENTS.md`.
3. **Thiết lập môi trường** – cài đặt, tạo dự án, repo, nhánh (Mục 11). Đầu ra: dự án trống chạy được ở `http://vcraft.test` trên cả 3 máy.
4. **Phát triển lặp (vibe code)** – 3 sprint, mỗi task đi qua vòng 8 bước ở Mục 5.3 (Mục 12 có prompt từng task).
5. **Kiểm thử, hoàn thiện, chuẩn bị demo** – chạy checklist Mục 14, tập kịch bản Mục 15.

### 5.2. Lịch theo sprint

Giả định thi khoảng tuần 21/12. Nếu lịch thi muộn hơn, kéo dài Sprint 3, không thêm tính năng mới.

| Sprint | Ngày | TV1 – Nghiệp vụ & Admin | TV2 – Giao diện công khai | TV3 – Nghệ nhân & truy xuất | Demo nội bộ cuối sprint |
| --- | --- | --- | --- | --- | --- |
| 0 – Tài liệu & nền | 30/11 – 02/12 | Repo, dự án Laravel, vhost, `AGENTS.md`, `02`, `03`, `04`, migration + model toàn bộ | `06-giao-dien.md`: sitemap, wireframe 8 trang chính, bảng màu, font | `01-yeu-cau.md`, `07-kiem-thu.md` khung, `08-noi-dung-mau.md`; sưu tầm ảnh, viết câu chuyện 2 hộ | `php artisan migrate --seed` chạy trên 3 máy |
| 1 – Nền tảng | 03/12 – 08/12 | Đăng nhập/đăng ký/đăng xuất, middleware vai trò, đơn đăng ký hộ + Admin duyệt, layout Admin | `base.css`, layout công khai, trang chủ có bản đồ + ghim + popup, danh sách hộ | `ImageService`, hồ sơ xưởng, chứng nhận, CRUD sản phẩm, CRUD lô + mốc | Nghệ nhân được duyệt, đăng lô có ảnh, hộ hiện trên bản đồ |
| 2 – Nghiệp vụ chính | 09/12 – 13/12 | Yêu cầu báo giá (chung + trực tiếp), hộp thư báo giá + chào giá phía nghệ nhân, so sánh, chốt nhiều hộ, máy trạng thái + khóa, Admin CRUD tin tức, giám sát báo giá | Showroom, danh mục + lọc + "Xem thêm" AJAX, tìm kiếm gợi ý, landing truy xuất, trang tin tức công khai | QR + trang in nhãn, nguyên liệu + QR, bài kể chuyện, điều kiện công khai lô | Chạy trọn luồng báo giá Draft → Delivered; quét QR ra landing |
| 3 – Hoàn thiện | 14/12 – 17/12 | Nhật ký hoạt động, thống kê (PDO), script nhập hộ (MySQLi), trang lỗi, rate limit, `.htaccess` | Widget linh thú React, responsive, hiệu ứng CSS, kiểm thử Chrome/Firefox/điện thoại | Seed 300 sản phẩm + 30 câu hỏi linh thú, chạy checklist Mục 14, quay video dự phòng | Bản đóng băng 17/12 |
| Thi | 18/12 → ngày thi | Sửa lỗi, tập demo 2 lần | Tập demo | Chuẩn bị máy demo + điện thoại + tunnel | Diễn tập đúng kịch bản Mục 15 |

### 5.3. Vòng vibe code cho mỗi task (8 bước)

1. **Chọn task** trên GitHub Projects (cột To do), task ghi rõ ID yêu cầu, ví dụ `[T03] Chuyển trạng thái báo giá`.
2. **Tạo nhánh**: `git checkout -b feature/T03-quote-state-machine` từ `main` mới nhất.
3. **Nạp ngữ cảnh cho AI**: mở chat mới, đính kèm `AGENTS.md` + đúng 1–2 tệp `docs/` liên quan. Không dán cả repo.
4. **Yêu cầu AI lập kế hoạch trước** (danh sách tệp sẽ tạo/sửa), đọc và duyệt rồi mới cho viết code. Prompt theo khuôn 5 phần ở Mục 12.
5. **Chạy thử ngay**: `php artisan migrate:fresh --seed`, mở trình duyệt, làm theo tiêu chí chấp nhận của task. Lỗi thì dán nguyên thông báo lỗi cho AI.
6. **Đọc hiểu diff**: đọc từng tệp AI đã sửa; chỗ nào không hiểu thì hỏi AI "giải thích dòng này, ứng với mục nào trong giáo trình". Không commit code mình không giải thích được.
7. **Commit + Pull Request**: commit nhỏ, thông điệp dạng `feat(T03): khóa bản ghi khi chốt chào giá`. PR mô tả: làm gì, cách thử, ảnh chụp, mục giáo trình áp dụng.
8. **Review + merge + cập nhật tài liệu**: người review chạy thử rồi Approve. Nếu thiết kế đổi (thêm cột, đổi route) thì sửa `docs/` trong cùng PR, đánh dấu "Xong" trong bảng yêu cầu.

### 5.4. Quy tắc Git tối thiểu

- Nhánh `main` luôn chạy được. Bật *Branch protection*: cấm push thẳng, bắt buộc 1 Approve.
- Tên nhánh: `feature/<ID>-<mo-ta>`, `fix/<ID>-<mo-ta>`, `docs/<mo-ta>`.
- Mỗi sáng: `git checkout main && git pull`, rồi `git merge main` vào nhánh đang làm để tránh xung đột dồn.
- **Migration đã merge thì không sửa**; muốn đổi bảng thì tạo migration mới. Ngoại lệ duy nhất: trước ngày 02/12 được sửa thoải mái.
- Không commit `.env`, `vendor/`, `node_modules/`, `storage/app/public/uploads/` (đã có trong `.gitignore`).

### 5.5. Định nghĩa "Xong" (Definition of Done)

- [ ] Chạy đúng tiêu chí chấp nhận ghi trong task.
- [ ] Có kiểm tra hợp lệ cả phía trình duyệt (HTML5/JS) và phía server (Form Request).
- [ ] Người không đủ quyền truy cập thì nhận 403 hoặc bị chuyển về đăng nhập.
- [ ] Giao diện không vỡ ở bề rộng 375px và 1440px.
- [ ] Không còn lỗi đỏ trong Console của DevTools.
- [ ] Người viết giải thích được code, mô tả PR ghi mục giáo trình áp dụng.

## 6. Giai đoạn 1 – Bộ tài liệu phục vụ vibe code

AI viết code tốt khi nó được đưa **đúng, đủ, ngắn** thông tin. Vì vậy nhóm tạo 10 tệp Markdown trong repo trước khi viết dòng code đầu tiên; mỗi lần prompt chỉ đính kèm `AGENTS.md` + tệp liên quan. Nội dung cụ thể của các tệp 03–06 nằm ở Mục 7–10, chỉ cần copy.

### 6.1. Danh mục tệp

| Tệp | Người viết | Xong trước | Nội dung bắt buộc | Dùng khi prompt task nào |
| --- | --- | --- | --- | --- |
| `AGENTS.md` (gốc repo) | TV1 | 01/12 | Luật chung cho AI: công nghệ, điều cấm, cấu trúc, quy ước, lệnh, tài khoản mẫu (mẫu đầy đủ ở 6.3) | Mọi task |
| `docs/01-yeu-cau.md` | TV3 | 01/12 | Bảng yêu cầu Mục 2 + tiêu chí chấp nhận từng ID | Khi tạo task, khi kiểm thử |
| `docs/02-kien-truc.md` | TV1 | 01/12 | Sơ đồ Mục 3, cây thư mục (6.4), danh sách Service và chữ ký hàm, middleware | Task tạo tệp mới |
| `docs/03-co-so-du-lieu.md` | TV1 | 02/12 | Bảng, cột, kiểu, ràng buộc, quan hệ, giá trị enum (Mục 7) | Task có migration/model/truy vấn |
| `docs/04-luong-nghiep-vu.md` | TV1 | 02/12 | Máy trạng thái, quy tắc khóa, luồng duyệt hộ, luồng tạo lô + QR (Mục 8) | Task báo giá, duyệt, lô |
| `docs/05-route-api.md` | TV1 + TV2 | 02/12 | Bảng route web, API với mẫu JSON request/response, mã trạng thái (Mục 9) | Task controller, AJAX |
| `docs/06-giao-dien.md` | TV2 | 02/12 | Sitemap, wireframe chữ từng trang, design token, thành phần UI (Mục 10) | Task giao diện |
| `docs/07-kiem-thu.md` | TV3 | khung 02/12, đủ 15/12 | Ca kiểm thử theo ID yêu cầu (Mục 14) | Cuối mỗi task, tuần cuối |
| `docs/08-noi-dung-mau.md` | TV3 | 05/12 | Nội dung thật cho 2 hộ chính, làng, câu hỏi linh thú, nguồn ảnh (mẫu 6.6) | Task seeder |
| `docs/09-nhat-ky-nhom.md` | TV1 | hằng ngày | Biên bản họp 15 phút, quyết định thay đổi thiết kế | Khi cần nhớ lý do |

### 6.2. Nguyên tắc viết tài liệu cho AI đọc

- **Cụ thể thay vì chung chung**: viết `price DECIMAL(12,0) ≥ 0, đơn vị VNĐ` thay vì "giá sản phẩm".
- **Có ID**: mọi yêu cầu, bảng, route đều có tên/ID cố định để prompt trỏ tới.
- **Có ví dụ dữ liệu**: mỗi API có 1 mẫu JSON; mỗi bảng có 1 dòng ví dụ.
- **Có tiêu chí chấp nhận** dạng "Khi… thì…": *Khi yêu cầu đã Accepted, nghệ nhân gửi chào giá thì nhận thông báo lỗi 409.*
- **Ghi điều cấm rõ ràng**: AI hay tự thêm Tailwind, Bootstrap, gói lạ; phải cấm bằng chữ.
- **Ngắn**: mỗi tệp dưới \~300 dòng; bảng thay cho đoạn văn.
- **Một nguồn sự thật**: sửa thiết kế thì sửa tài liệu trước, rồi mới sửa code.

### 6.3. Mẫu `AGENTS.md` (copy nguyên, sửa tên)

Cursor, Codex, Copilot đọc được `AGENTS.md`. Dùng Claude Code thì tạo thêm `CLAUDE.md` chỉ có 1 dòng `@AGENTS.md`; dùng Copilot thì tạo `.github/copilot-instructions.md` với câu "Đọc và tuân theo AGENTS.md".

```markdown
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
- Lưu ảnh upload mà không qua ImageService.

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
- Site chạy tại http://vcraft.test (Apache vhost), KHÔNG dùng artisan serve.

## Tài khoản mẫu (mật khẩu: password)
admin@vcraft.test | baxoan@vcraft.test | ongly@vcraft.test | buyer@vcraft.test

## Cách làm việc
1. Trước khi code: liệt kê kế hoạch (tệp sẽ tạo/sửa) và CHỜ xác nhận.
2. Chỉ sửa tệp trong phạm vi task. Không "tiện tay" refactor chỗ khác.
3. Sau khi code: nêu các bước kiểm thử thủ công + mục giáo trình áp dụng.
4. Không chắc thì hỏi, không tự đoán tên cột/route.
```

### 6.4. Mẫu `docs/02-kien-truc.md` – cây thư mục cần giữ đúng

```markdown
app/
  Http/Controllers/
    Public/   HomeController, MapController, WorkshopController, ProductController,
              TraceController, MaterialController, NewsController, PostController,
              SearchController
    Auth/     LoginController, BuyerRegisterController, ArtisanApplicationController
    Artisan/  DashboardController, ProfileController, GalleryController,
              CertificateController, ProductController, LotController,
              MilestoneController, MaterialBatchController, PostController,
              QuoteInboxController, BidController, QrPrintController
    Buyer/    QuoteRequestController, BidDecisionController
    Admin/    DashboardController, ArtisanApprovalController, UserController,
              NewsController, CategoryController, QuoteMonitorController,
              ModerationController, ActivityLogController, QuizQuestionController
    Api/V1/   WorkshopMapController, ProductApiController, QuizController,
              LotApiController
  Http/Middleware/EnsureRole.php        (role:artisan, role:buyer, role:admin)
  Http/Requests/                        (mỗi form một lớp: StoreProductRequest...)
  Models/        User, Workshop, Category, Product, ProductionLot, LotMilestone,
                 MaterialBatch, Image, Certificate, Post, News, QuoteRequest,
                 Bid, QuoteStatusLog, ActivityLog, QuizQuestion
  Services/      ImageProcessor (interface), ImageService, QrService,
                 QuoteStateMachine, ActivityLogger
  Repositories/  StatsRepository (PDO thuần, prepared statement)
  Exceptions/    InvalidQuoteTransition
resources/
  css/   base.css (biến, reset) layout.css components.css print.css
         pages/home.css pages/showroom.css pages/trace.css ... admin.css
  js/    app.js pages/home.js catalog.js search.js upload.js lot-form.js
         quote-compare.js qr-print.js admin.js
         mascot/main.jsx Mascot.jsx QuestionCard.jsx HintBubble.jsx
  views/ layouts/ components/ partials/ public/ auth/ artisan/ buyer/
         admin/ errors/
routes/  web.php (chỉ require public.php, auth.php, artisan.php, buyer.php, admin.php, ajax.php)  api.php
database/ migrations/ seeders/ factories/
tools/   import_workshops.php (MySQLi)  data/workshops.csv
docs/    01 → 09
```

### 6.5. Mẫu task trên GitHub (Issue)

Mỗi task là một Issue; nội dung Issue chính là phần "Mục tiêu + Tiêu chí" của prompt.

```markdown
### [B10] Popup ghim bản đồ mở showroom
Người làm: TV2 | Sprint: 1 | Tài liệu: docs/05-route-api.md (GET /api/v1/workshops/map), docs/06-giao-dien.md (Trang chủ)
Mục tiêu: click ghim hiện popup thông tin vắn tắt, có nút vào showroom.
Tiêu chí chấp nhận:
- [ ] Popup có ảnh thumb, tên hộ, trạng thái mở cửa (xanh/xám), giờ mở cửa
- [ ] Nút "Vào showroom" dẫn tới /ho-san-xuat/{slug}
- [ ] Trên điện thoại popup không tràn màn hình
Giáo trình: 4.4.4 sự kiện, 4.5 AJAX, 4.6 JSON
```

### 6.6. Mẫu `docs/08-noi-dung-mau.md`

Nội dung thật giúp demo "có hồn". Ảnh phải do nhóm tự chụp hoặc có giấy phép tự do (Unsplash, Pexels, Wikimedia Commons), ghi nguồn; không lấy ảnh báo chí. Kiến thức về làng (lịch sử, ông tổ nghề, ca dao) phải tra cứu và ghi link nguồn.

```markdown
## Làng
- Giới thiệu làng (150–200 từ) + nguồn
- Ông tổ nghề / truyền thuyết (100–150 từ) + nguồn
- Tọa độ tâm làng; 6–10 điểm tạo đường bao làng (lat, lng)

## Hộ: Lò gốm cổ Bà Xoan (hướng truyền thống)
- Chủ hộ, năm bắt đầu, số đời làm nghề
- Lịch sử gia đình (200–300 từ)
- Địa chỉ, lat, lng, giờ mở cửa, hoạt động trải nghiệm + giá vé
- 8 ảnh xưởng (tên tệp | mô tả | nguồn)
- 2 chứng nhận (tên, nơi cấp, ngày, tệp PDF/ảnh)
- 10 sản phẩm (tên | danh mục | giá | độc bản? | mô tả | lô)
- 2 lô sản xuất, mỗi lô 6–8 mốc (công đoạn | ngày | mô tả | ảnh)
- 2 lô nguyên liệu (loại | nguồn gốc | nhà cung cấp | ngày nhận)
- 2 bài kể chuyện (tiêu đề + 300 từ)

## Hộ: Xưởng gốm Ông Lý (hướng hiện đại, quà tặng, đơn sỉ) – cùng khuôn trên

## 6–8 hộ phụ: tên, tọa độ, danh mục, mở cửa?, 1 ảnh

## Câu hỏi linh thú (30 câu)
| # | Câu hỏi | A | B | C | D | Đáp án | Gợi ý 1–4 | Giải thích | Nguồn |
```

## 7. Thiết kế cơ sở dữ liệu (`docs/03-co-so-du-lieu.md`)

CSDL `vcraft` có **19 bảng nghiệp vụ** + các bảng mặc định của Laravel (`sessions`, `cache`, `jobs`, `password_reset_tokens`). Mọi bảng có `id` BIGINT tự tăng và `created_at`/`updated_at` trừ khi ghi khác. Collation `utf8mb4_unicode_ci` để lưu tiếng Việt. TV1 tạo toàn bộ migration trong Sprint 0 để cả nhóm dùng chung.

### 7.1. Người dùng và hộ sản xuất

**users**

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| name | VARCHAR(100) | bắt buộc |
| email | VARCHAR(150) | duy nhất, dùng đăng nhập |
| phone | VARCHAR(20) | null |
| password | VARCHAR(255) | băm bcrypt bằng `Hash::make` (GT 8.2.4) |
| role | ENUM('admin','artisan','buyer') | mặc định `buyer` |
| status | ENUM('pending','active','locked','rejected') | buyer tự đăng ký = `active`; artisan = `pending` chờ duyệt |
| failed\_logins | TINYINT | mặc định 0; ≥ 5 lần thì khóa 15 phút |
| locked\_until | DATETIME | null |
| remember\_token | VARCHAR(100) | cookie "Ghi nhớ đăng nhập" |

**workshops** (hồ sơ xưởng; 1 user artisan ↔ 1 workshop)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| user\_id | FK users | duy nhất (quan hệ 1–1) |
| name, slug | VARCHAR(150) | slug duy nhất, ví dụ `lo-gom-co-ba-xoan` |
| owner\_name | VARCHAR(100) | tên nghệ nhân/chủ hộ |
| style | ENUM('traditional','modern','mixed') | hướng đi của hộ (B12) |
| short\_intro | VARCHAR(300) | hiện trong popup bản đồ |
| family\_history | TEXT | lịch sử gia đình (A01) |
| founded\_year, generations | SMALLINT, TINYINT | null |
| address | VARCHAR(255) |  |
| latitude, longitude | DECIMAL(10,7) | bắt buộc khi duyệt; trong vùng làng (A07, T05) |
| is\_open\_for\_visit | BOOLEAN | đang mở cửa đón khách (B02) |
| opening\_hours | VARCHAR(100) | ví dụ "8:00–17:00, T2–CN" |
| experience\_info | TEXT | hoạt động trải nghiệm, giá vé; null |
| video\_url | VARCHAR(255) | link YouTube để nhúng `iframe`; null |
| membership\_proof\_path | VARCHAR(255) | ảnh giấy xác nhận hội viên làng nghề, dùng khi duyệt (C01) |
| approved\_by, approved\_at | FK users, DATETIME | null cho đến khi duyệt |
| reject\_reason | VARCHAR(255) | null |
| is\_featured | BOOLEAN | hộ tiêu biểu trên trang chủ |

**categories**: `name`, `slug` (duy nhất), `description`, `sort_order`. Dữ liệu: Bát đĩa, Ấm chén, Bình lọ, Đồ thờ cúng, Gốm trang trí, Quà tặng in logo, Gạch gốm.

**category\_workshop** (bảng nối N–N): `workshop_id`, `category_id`, khóa chính kép. Dùng để chọn "hộ phù hợp" khi gửi yêu cầu báo giá (B03).

**certificates**: `workshop_id` (FK, xóa theo), `title`, `issuer`, `issued_on` DATE, `file_path` (PDF hoặc ảnh, ≤ 5 MB).

### 7.2. Sản phẩm, lô sản xuất, truy xuất

**production\_lots** (lô sản phẩm)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop\_id | FK workshops |  |
| code | VARCHAR(20) | duy nhất, tự sinh `BT-2026-0001` |
| name | VARCHAR(150) | ví dụ "Lô bình men lam tháng 11" |
| story | TEXT | câu chuyện sản xuất lô (A05) |
| quantity | INT | số sản phẩm trong lô |
| started\_on, finished\_on | DATE | finished\_on null khi đang làm |
| status | ENUM('in\_progress','completed') |  |
| is\_public | BOOLEAN | chỉ bật được khi đủ điều kiện C04 |
| qr\_token | CHAR(10) | duy nhất, ngẫu nhiên `Str::random(10)`, dùng trong URL QR |
| hidden\_by\_admin | BOOLEAN | Admin ẩn lô vi phạm |

**lot\_milestones** (mảng mốc thời gian của lô, T01)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| production\_lot\_id | FK, xóa theo |  |
| stage | ENUM('chon\_dat','nhao\_dat','tao\_hinh','phoi\_say','ve\_hoa\_van','trang\_men','nung','hoan\_thien','khac') | công đoạn gốm |
| title | VARCHAR(150) | ví dụ "Nung lò gas 1.250°C" |
| happened\_on | DATE | không sớm hơn mốc trước, không sau hôm nay |
| description | TEXT |  |
| sort\_order | SMALLINT | thứ tự hiển thị |

**material\_batches** (lô nguyên liệu, A06): `workshop_id`, `code` duy nhất `NL-2026-0001`, `material_type` ENUM('dat\_set','cao\_lanh','men','chat\_dot','mau\_ve','khac'), `source_location` (đất lấy ở đâu), `supplier`, `received_on` DATE, `quantity_note`, `description`, `qr_token` CHAR(10) duy nhất.

**lot\_material** (bảng nối N–N): `production_lot_id`, `material_batch_id`.

**products**

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| workshop\_id, category\_id | FK |  |
| production\_lot\_id | FK production\_lots | **bắt buộc** (A02: sản phẩm phải có nhật ký; cùng lô cùng QR – T02) |
| name, slug | VARCHAR(150) | slug duy nhất |
| description | TEXT |  |
| price | DECIMAL(12,0) | ≥ 0, VNĐ |
| unit | VARCHAR(20) | mặc định "chiếc" |
| dimensions, glaze | VARCHAR(100) | kích thước, loại men; null |
| is\_unique | BOOLEAN | sản phẩm độc bản (G05) |
| stock | INT | mặc định 1 |
| status | ENUM('published','hidden') |  |
| hidden\_by\_admin | BOOLEAN |  |
| view\_count | INT | đếm lượt xem |
| Chỉ mục |  | (category\_id, status), (workshop\_id), FULLTEXT(name, description) cho tìm kiếm |

**images** (ảnh đa hình – một bảng cho mọi loại ảnh)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| imageable\_type, imageable\_id | VARCHAR, BIGINT | thuộc Workshop, Product, ProductionLot, LotMilestone, MaterialBatch, Post, News; có chỉ mục |
| path\_thumb, path\_medium, path\_large | VARCHAR(255) | 400px / 800px / 1600px (T08) |
| width, height, size\_kb | INT | của bản large |
| alt | VARCHAR(200) | văn bản thay thế |
| sort\_order | SMALLINT | ảnh đầu tiên = ảnh đại diện |

**posts** (bài kể chuyện của hộ, A04): `workshop_id`, `title`, `slug` duy nhất, `excerpt`, `body` TEXT, `published_at` DATETIME null.

### 7.3. Báo giá và điều phối đơn

**quote\_requests**

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| code | VARCHAR(20) | duy nhất `YC-2026-0001` |
| buyer\_id | FK users |  |
| type | ENUM('open','direct') | chung (B03) hoặc đặt thẳng 1 hộ (B04) |
| target\_workshop\_id | FK workshops | bắt buộc khi `direct` |
| category\_id | FK categories | dùng để lọc hộ phù hợp |
| title | VARCHAR(200) | "5.000 cốc in logo Trường ĐH Công nghệ" |
| description | TEXT | yêu cầu kỹ thuật, ảnh mẫu |
| quantity | INT | ≥ 1 |
| unit | VARCHAR(20) |  |
| budget\_per\_unit | DECIMAL(12,0) | null |
| needed\_by | DATE | hạn giao hàng, sau hôm nay |
| bidding\_deadline | DATETIME | hạn nhận chào giá, trước `needed_by` |
| delivery\_address, contact\_phone | TEXT | **mã hóa** bằng cast `encrypted` (GT 8.2.4) |
| status | ENUM('draft','sent','bidding','accepted','in\_production','delivered','cancelled') | chỉ đổi qua `QuoteStateMachine` |
| sent\_at, accepted\_at, production\_started\_at, delivered\_at, cancelled\_at | DATETIME | null |
| cancel\_reason | VARCHAR(255) | null |

**quote\_invitations** (bảng nối N–N yêu cầu ↔ hộ được mời): `quote_request_id`, `workshop_id`, `invited_by` (FK users, null = hệ thống tự mời, có giá trị = Admin mời thêm – C05), `seen_at` DATETIME null; duy nhất theo cặp.

**bids** (chào giá)

| Cột | Kiểu | Ràng buộc / ghi chú |
| --- | --- | --- |
| quote\_request\_id, workshop\_id | FK | **duy nhất theo cặp**: mỗi hộ 1 chào giá/yêu cầu (sửa được khi còn mở) |
| unit\_price | DECIMAL(12,0) | > 0 |
| quantity\_offered | INT | 1 ≤ x ≤ quantity của yêu cầu (hộ nhận làm một phần – G06) |
| total\_price | DECIMAL(14,0) | = unit\_price × quantity\_offered, tính ở server |
| delivery\_date | DATE | ≤ needed\_by được đánh dấu "kịp hạn" |
| note | TEXT | lời chào: uy tín, ưu đãi, giao sớm (A03) |
| status | ENUM('submitted','withdrawn','accepted','rejected') |  |
| allocated\_quantity | INT | số lượng người mua giao cho hộ khi chốt; null |
| production\_lot\_id | FK production\_lots | lô sản xuất cho đơn này → người mua quét QR được; null |
| confirmed\_at | DATETIME | hộ xác nhận bắt đầu sản xuất |

**quote\_status\_logs**: `quote_request_id` (FK, xóa theo), `from_status`, `to_status`, `actor_id` (FK users, null = hệ thống), `note`, `created_at`. Hiển thị dòng thời gian trạng thái cho người mua.

### 7.4. Tin tức, nhật ký, linh thú

**news** (C02, C03): `author_id` FK users, `category` ENUM('gia\_nguyen\_lieu','lich\_cat\_dien','chinh\_sach','xuc\_tien'), `title`, `slug` duy nhất, `summary`, `body` TEXT, `is_featured`, `published_at` null = bản nháp.

**activity\_logs** (C06, GT 8.2.3): `user_id` null, `action` VARCHAR(50) (login\_success, login\_failed, logout, artisan\_approved, artisan\_rejected, user\_locked, bid\_submitted, bid\_accepted, quote\_status\_changed, forbidden\_access), `subject_type`/`subject_id` null, `ip` VARCHAR(45), `user_agent` VARCHAR(255), `meta` JSON null, `created_at`.

**quiz\_questions** (B11): `question`, `options` JSON (4 phần tử), `correct_index` TINYINT 0–3, `hints` JSON (tối đa 4 gợi ý), `explanation`, `source_url`, `sort_order`, `is_active`.

### 7.5. Quan hệ Eloquent (GT 10.2.6)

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

### 7.6. Dữ liệu mẫu (seeder) phải có để demo

| Seeder | Số lượng | Ghi chú |
| --- | --- | --- |
| UserSeeder | 1 admin, 10 artisan, 3 buyer | + **1 artisan `pending`** để demo duyệt |
| WorkshopSeeder | 10 hộ | 2 hộ chính nội dung thật (Mục 6.6), 8 hộ phụ; tọa độ trong làng; 7 hộ mở cửa (D11) |
| CategorySeeder | 7 |  |
| LotSeeder | 20 lô, \~120 mốc, 10 lô nguyên liệu | 2 lô của hộ chính có ảnh thật từng mốc |
| ProductSeeder | **300** (factory) | chứng minh T09; ảnh mẫu dùng chung đã resize sẵn; ≥ 100 sản phẩm danh mục Bình lọ để TC27 bấm "Xem thêm" 3 lần (cần > 72) |
| QuoteSeeder | 4 yêu cầu | 1 `draft`, 1 `bidding` có 3 chào giá, 1 `in_production`, 1 `delivered` |
| NewsSeeder | 12 tin | đủ 4 chuyên mục |
| PostSeeder | 6 bài |  |
| QuizSeeder | 30 câu | từ `docs/08-noi-dung-mau.md` |

## 8. Luồng nghiệp vụ (`docs/04-luong-nghiep-vu.md`)

Phần khó nhất của đề là T03–T04. Quy tắc vàng: **mọi thay đổi trạng thái đi qua một hàm duy nhất** `QuoteStateMachine::transition()`, chạy trong giao tác và khóa dòng `quote_requests` bằng `lockForUpdate()`.

&#91;embedded content: máy trạng thái báo giá · 6 trạng thái + hủy\]

Đường đứt đỏ là hủy: chỉ được hủy khi chưa chốt. Từ Buyer Accepted trở đi yêu cầu và các chào giá bị khóa, không ai sửa được.

### 8.1. Bảng chuyển trạng thái hợp lệ

| Từ | Sang | Ai thực hiện | Điều kiện (sai thì báo lỗi) | Tác động phụ |
| --- | --- | --- | --- | --- |
| draft | sent | Người mua (chủ yêu cầu) | Đủ trường bắt buộc; `bidding_deadline` > bây giờ; với `open` phải tìm được ≥ 1 hộ phù hợp | Tạo `quote_invitations`: `open` = mọi hộ `active` có cùng `category_id`; `direct` = chỉ `target_workshop_id`. Ghi `sent_at` |
| sent | bidding | Hệ thống | Chào giá đầu tiên được lưu | – |
| sent, bidding | (giữ nguyên) | Admin | Yêu cầu chưa chốt | "Mời thêm hộ" (C05): thêm dòng `quote_invitations` có `invited_by` |
| bidding | accepted | Người mua | Chọn ≥ 1 chào giá `submitted`; nhập `allocated_quantity` cho từng cái (≤ `quantity_offered`); **tổng = `quantity`** của yêu cầu | Chào giá được chọn → `accepted`, còn lại → `rejected`; ghi `accepted_at` |
| accepted | in\_production | Hệ thống | Mọi chào giá `accepted` đều có `confirmed_at` (hộ bấm "Nhận đơn, bắt đầu sản xuất" và chọn lô) | Ghi `production_started_at` |
| in\_production | delivered | Người mua | – | Ghi `delivered_at`; hiện QR của các lô gắn với đơn |
| draft, sent, bidding | cancelled | Người mua hoặc Admin | Nhập lý do | Chào giá đang mở → `rejected` |

Mọi lần chuyển đều ghi một dòng `quote_status_logs` và một dòng `activity_logs`. Chuyển không có trong bảng → ném `InvalidQuoteTransition` → trả **HTTP 409** (AJAX) hoặc quay lại trang với thông báo lỗi.

### 8.2. Quy tắc khóa bản ghi (T04)

| Hành động | Chỉ được khi | Cách khóa |
| --- | --- | --- |
| Người mua sửa/xóa yêu cầu | `status = draft` | Kiểm tra trong Form Request + Controller |
| Hộ gửi/sửa/rút chào giá | Hộ nằm trong `quote_invitations`; `status` ∈ {sent, bidding}; trước `bidding_deadline` | Giao tác, `lockForUpdate()` dòng yêu cầu rồi mới kiểm tra trạng thái |
| Người mua chốt chào giá | `status = bidding` | Giao tác, `lockForUpdate()`; nếu người mua bấm 2 lần thì lần 2 thấy `accepted` → 409 |
| Mọi thay đổi sau khi chốt | Không bao giờ (trừ xác nhận sản xuất, giao hàng) | Nút bị ẩn phía giao diện **và** chặn phía server |

Vì sao cần khóa: nếu nghệ nhân đang sửa giá đúng lúc người mua bấm chốt, không có khóa thì người mua chốt theo giá cũ nhưng lưu giá mới. `lockForUpdate()` sinh câu `SELECT … FOR UPDATE`, bắt giao tác thứ hai chờ giao tác thứ nhất xong (GT 7.2.6, 7.3.7).

Mẫu code (đưa vào tài liệu để AI viết đúng khuôn):

```php
// app/Services/QuoteStateMachine.php  (GT 6.2.7 lớp, 6.2.10 ngoại lệ, 7.3.7 giao tác)
class QuoteStateMachine
{
    public const TRANSITIONS = [
        'draft'         => ['sent', 'cancelled'],
        'sent'          => ['bidding', 'cancelled'],
        'bidding'       => ['accepted', 'cancelled'],
        'accepted'      => ['in_production'],
        'in_production' => ['delivered'],
    ];

    public function transition(int $quoteId, string $to, ?User $actor, ?callable $work = null): QuoteRequest
    {
        return DB::transaction(function () use ($quoteId, $to, $actor, $work) {
            $quote = QuoteRequest::whereKey($quoteId)->lockForUpdate()->firstOrFail();
            $from  = $quote->status;
            if (! in_array($to, self::TRANSITIONS[$from] ?? [], true)) {
                throw new InvalidQuoteTransition("Không thể chuyển từ $from sang $to");
            }
            if ($work) { $work($quote); }          // việc riêng: tạo lời mời, chốt chào giá...
            $quote->status = $to;
            $quote->save();
            $quote->statusLogs()->create(['from_status' => $from, 'to_status' => $to, 'actor_id' => $actor?->id]);
            return $quote;
        });
    }
}
```

### 8.3. Luồng cấp tài khoản hộ (A08, C01)

1. Hộ vào `/dang-ky-ho-san-xuat`, điền thông tin hộ, tọa độ (click bản đồ), danh mục sản xuất, tải ảnh giấy xác nhận hội viên.
2. Hệ thống tạo `users` (role `artisan`, status `pending`) + `workshops` (chưa `approved_at`). Hộ chưa đăng nhập được, thấy thông báo "Đang chờ Ban quản lý duyệt".
3. Admin mở `/quan-tri/duyet-ho`, xem hồ sơ + ảnh giấy xác nhận + vị trí trên bản đồ nhỏ.
4. Duyệt → `status = active`, ghi `approved_by/approved_at`, ghi nhật ký. Từ chối → `status = rejected` + lý do.
5. Cách thứ hai: Admin tạo thẳng tài khoản hộ tại `/quan-tri/nguoi-dung/tao` ("BQL cấp tài khoản"), mật khẩu tạm hiện 1 lần.
6. Admin khóa/mở khóa bất kỳ tài khoản nào; tài khoản `locked` bị đăng xuất ở lần yêu cầu kế tiếp.

### 8.4. Luồng lô sản xuất và QR (A05, A06, T01, T02, C04)

1. Nghệ nhân tạo lô nguyên liệu (loại, nguồn, nhà cung cấp, ngày nhận, ảnh) → hệ thống sinh `code` + `qr_token`.
2. Tạo lô sản xuất: tên, câu chuyện, số lượng, ngày bắt đầu, chọn các lô nguyên liệu → sinh `code` `BT-2026-0001` + `qr_token`.
3. Thêm mốc theo thời gian (công đoạn, ngày, mô tả, nhiều ảnh). Thêm/sửa/xóa mốc bằng AJAX, không tải lại trang.
4. Bật "Công khai" chỉ được khi: ≥ 3 mốc, mỗi mốc ≥ 1 ảnh, có ≥ 1 lô nguyên liệu (C04). Thiếu thì hiện danh sách còn thiếu.
5. QR mã hóa URL ngắn `https://<tên-miền>/qr/{qr_token}`; Apache viết lại thành `/truy-xuat/{qr_token}` (GT 9.2). URL ngắn → QR ít ô → dễ quét.
6. Gắn sản phẩm vào lô khi đăng sản phẩm (bắt buộc). Trang sản phẩm hiện QR và link "Xem hành trình lô hàng".
7. Trang in nhãn mở bằng `window.open`, lưới 12 nhãn QR/trang A4, nút In gọi `window.print()` (GT 4.4.6–4.4.7, CSS `@media print`).

## 9. Route web và REST API (`docs/05-route-api.md`)

Có 3 loại đường dẫn: **trang web** (trả HTML, `routes/web.php`), **AJAX nội bộ** `/ajax/...` (trả JSON hoặc mẩu HTML, dùng phiên + CSRF, `routes/web.php`) và **API công khai** `/api/v1/...` (chỉ đọc, không cần đăng nhập, `routes/api.php`). Mọi route có tên (`->name()`), dùng route model binding theo `slug` hoặc `qr_token`.

### 9.1. Trang công khai (không cần đăng nhập – B06)

| Phương thức + URL | Tên route | Controller@hàm | ID |
| --- | --- | --- | --- |
| GET `/` | home | Public\\HomeController@index | B09, B13 |
| GET `/ban-do` | map | Public\\MapController@index | B02 |
| GET `/ho-san-xuat` | workshops.index | Public\\WorkshopController@index | B01 |
| GET `/ho-san-xuat/{workshop:slug}` | workshops.show | Public\\WorkshopController@show | G05, A01 |
| GET `/san-pham?danh-muc=&ho=&gia-tu=&gia-den=&sap-xep=&page=` | products.index | Public\\ProductController@index | B01, T09 |
| GET `/danh-muc/{category:slug}` | categories.show | Public\\ProductController@byCategory | B01 |
| GET `/san-pham/{product:slug}` | products.show | Public\\ProductController@show | A02, T02 |
| GET `/truy-xuat/{lot:qr_token}` | trace.lot | Public\\TraceController@lot | B07 |
| GET `/nguyen-lieu/{material:qr_token}` | trace.material | Public\\MaterialController@show | A06 |
| GET `/qr/{token}` | (không cần) | Apache viết lại 301 → `/truy-xuat/{token}` | T02, GT 9.2 |
| GET `/tin-tuc`, `/tin-tuc/{news:slug}` | news.index/show | Public\\NewsController | C02 |
| GET `/cau-chuyen/{post:slug}` | posts.show | Public\\PostController@show | A04 |
| GET `/tim-kiem?q=&loai=san-pham\|ho` | search | Public\\SearchController@index | B08 |
| GET `/kham-pha` | explore | trang toàn màn hình của widget linh thú | B11 |

### 9.2. Xác thực

| Phương thức + URL | Tên route | Ghi chú |
| --- | --- | --- |
| GET/POST `/dang-nhap` | login | `throttle:5,1`; sai 5 lần khóa 15 phút; "Ghi nhớ" tạo cookie |
| POST `/dang-xuat` | logout | hủy phiên, `session()->invalidate()` |
| GET/POST `/dang-ky` | register.buyer | buyer tự kích hoạt |
| GET/POST `/dang-ky-ho-san-xuat` | register.artisan | tạo tài khoản `pending` (A08) |

### 9.3. Khu nghệ nhân `/xuong` (middleware `auth`, `role:artisan`)

| Phương thức + URL | Tên route | ID |
| --- | --- | --- |
| GET `/xuong` | artisan.dashboard | – |
| GET/PUT `/xuong/ho-so` | artisan.profile.edit/update | A01, A07 |
| POST/DELETE `/xuong/anh-xuong`, `/xuong/anh-xuong/{image}` | artisan.gallery.store/destroy | A01, T07 |
| resource `/xuong/chung-nhan` | artisan.certificates.\* | A01 |
| resource `/xuong/san-pham` | artisan.products.\* (index, create, store, edit, update, destroy) | A02 |
| resource `/xuong/lo-san-xuat` | artisan.lots.\* | A05 |
| PATCH `/xuong/lo-san-xuat/{lot}/cong-khai` | artisan.lots.publish | C04 |
| GET `/xuong/lo-san-xuat/{lot}/in-qr` | artisan.lots.print | T02 |
| resource `/xuong/nguyen-lieu` | artisan.materials.\* | A06 |
| resource `/xuong/bai-viet` | artisan.posts.\* | A04 |
| GET `/xuong/bao-gia` | artisan.quotes.index | A03 |
| GET `/xuong/bao-gia/{quote}` | artisan.quotes.show | A03 |
| POST/PUT/DELETE `/xuong/bao-gia/{quote}/chao-gia` | artisan.bids.store/update/destroy | A03, T04 |
| PATCH `/xuong/chao-gia/{bid}/xac-nhan` | artisan.bids.confirm (chọn lô, bắt đầu sản xuất) | T03 |

### 9.4. Khu người mua `/tai-khoan` (middleware `auth`, `role:buyer`)

| Phương thức + URL | Tên route | ID |
| --- | --- | --- |
| resource `/tai-khoan/yeu-cau-bao-gia` | buyer.quotes.\* (sửa/xóa chỉ khi `draft`) | B03 |
| GET `/tai-khoan/yeu-cau-bao-gia/tao?ho={slug}` | buyer.quotes.create (đặt thẳng, type `direct`) | B04 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/gui` | buyer.quotes.send | T03 |
| POST `/tai-khoan/yeu-cau-bao-gia/{quote}/chot` | buyer.quotes.accept (danh sách bid + allocated\_quantity) | B05, T04 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/da-nhan` | buyer.quotes.delivered | T03 |
| PATCH `/tai-khoan/yeu-cau-bao-gia/{quote}/huy` | buyer.quotes.cancel | T03 |

### 9.5. Khu quản trị `/quan-tri` (middleware `auth`, `role:admin`)

| URL | Tên route | ID |
| --- | --- | --- |
| GET `/quan-tri` | admin.dashboard (số liệu từ StatsRepository – PDO) | C06 |
| GET `/quan-tri/duyet-ho`; PATCH `/quan-tri/duyet-ho/{user}/duyet` \| `/tu-choi` | admin.approvals.\* | C01 |
| resource `/quan-tri/nguoi-dung`; PATCH `/{user}/khoa` \| `/mo-khoa` | admin.users.\* | C01 |
| resource `/quan-tri/tin-tuc` | admin.news.\* | C02, C03 |
| resource `/quan-tri/danh-muc` | admin.categories.\* | B01 |
| GET `/quan-tri/bao-gia`; POST `/quan-tri/bao-gia/{quote}/moi-them`; PATCH `/{quote}/huy` | admin.quotes.\* | C05 |
| PATCH `/quan-tri/kiem-duyet/{type}/{id}/an` \| `/hien` | admin.moderation.\* (ẩn sản phẩm/lô) | C04 |
| GET `/quan-tri/nhat-ky` | admin.logs.index | C06 |
| resource `/quan-tri/cau-hoi-linh-thu` | admin.quiz.\* | B11 |

### 9.6. AJAX nội bộ (phiên + header `X-CSRF-TOKEN`)

| Phương thức + URL | Trả về | Dùng ở |
| --- | --- | --- |
| GET `/ajax/san-pham?page=2&...` | **mẩu HTML** `partials/product-grid` (GT 6.5) | Nút "Xem thêm" trang danh mục |
| GET `/ajax/goi-y?q=men+lam` | JSON 8 gợi ý (sản phẩm + hộ) | Ô tìm kiếm |
| POST `/ajax/anh` (multipart, nhiều tệp) | 201 + JSON danh sách ảnh đã resize | Upload nhiều ảnh, thanh tiến trình |
| POST/PUT/DELETE `/ajax/lo/{lot}/moc`, `/ajax/moc/{milestone}` | 201 / 200 / 204 | Thêm/sửa/xóa mốc không tải lại trang |
| GET `/ajax/yeu-cau/{quote}/chao-gia` | JSON danh sách chào giá | Bảng so sánh tự làm mới 15 giây |
| PATCH `/ajax/quan-tri/duyet-ho/{user}` | JSON | Admin duyệt bằng jQuery `$.ajax` |

### 9.7. API công khai `/api/v1` (GT 6.6, 9.4)

| Phương thức + URL | Mô tả | Mã trạng thái |
| --- | --- | --- |
| GET `/api/v1/workshops/map?open=1` | Ghim bản đồ | 200 |
| GET `/api/v1/workshops/{slug}` | Thông tin vắn tắt 1 hộ | 200, 404 |
| GET `/api/v1/products?category=&workshop=&q=&page=` | Danh sách sản phẩm phân trang | 200 |
| GET `/api/v1/lots/{qr_token}` | Toàn bộ hành trình lô (mốc, ảnh, nguyên liệu) | 200, 404 |
| GET `/api/v1/quiz?limit=10` | Câu hỏi linh thú (không kèm đáp án) | 200 |
| POST `/api/v1/quiz/{id}/answer` | Kiểm tra đáp án, trả giải thích | 200, 422 |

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

(Tọa độ trên chỉ là ví dụ; TV3 lấy tọa độ thật trong làng trên OpenStreetMap.)

Mẫu phản hồi lỗi chung (mọi JSON lỗi theo khuôn này):

```json
{ "message": "Yêu cầu đã chốt, không thể gửi chào giá.", "code": "QUOTE_LOCKED" }
```

### 9.8. Quy ước mã trạng thái HTTP (GT 1.9.5)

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

## 10. Thiết kế giao diện (`docs/06-giao-dien.md`)

Phong cách: **"phòng trưng bày gốm"** – nền ngà ấm, ảnh lớn chiếm ít nhất 60% diện tích mỗi trang, chữ tiêu đề có chân, màu nhấn lấy từ men lam và đất nung. Toàn bộ CSS tự viết (T06). TV2 vẽ wireframe trên giấy/Excalidraw, chụp ảnh đặt vào `docs/wireframes/`, và viết mô tả chữ như dưới đây để AI đọc được.

### 10.1. Design token – đặt trong `resources/css/base.css`

```css
/* base.css – biến dùng chung (GT 3.11.2 màu, 3.11.3 phông chữ) */
:root {
  --color-bg: #F7F1E6;        /* ngà – nền trang */
  --color-surface: #FFFDF8;   /* thẻ, hộp */
  --color-ink: #2A2420;       /* chữ chính */
  --color-muted: #6E6259;     /* chữ phụ */
  --color-primary: #1F4E8C;   /* men lam – nút chính, liên kết */
  --color-accent: #B5562F;    /* đất nung – nhấn, nhãn "Độc bản" */
  --color-celadon: #8FB9A8;   /* men ngọc – trạng thái "đang mở cửa" */
  --color-line: #E4D8C6;      /* đường kẻ */
  --color-danger: #B3261E;
  --font-heading: "Playfair Display", Georgia, serif;
  --font-body: "Be Vietnam Pro", system-ui, sans-serif;
  --space-1: 4px; --space-2: 8px; --space-3: 16px; --space-4: 24px;
  --space-5: 40px; --space-6: 64px;
  --radius-sm: 6px; --radius-md: 12px; --radius-lg: 24px;
  --shadow-card: 0 2px 12px rgba(42, 36, 32, .08);
  --container: 1200px;
}
*, *::before, *::after { box-sizing: border-box; }   /* GT 3.2.6, 3.7 */
```

Quy tắc: chỉ dùng biến, không viết mã màu rời trong tệp khác. Điểm ngắt responsive: 600px, 900px, 1200px (thiết kế mobile-first bằng `@media (min-width: ...)`). Hai phông Google Fonts đều có bộ ký tự tiếng Việt.

### 10.2. Cấu trúc tệp CSS

| Tệp | Nội dung |
| --- | --- |
| `base.css` | Biến, reset, kiểu mặc định cho thẻ (h1–h6, a, img, table, form) |
| `layout.css` | `.container`, header, footer, lưới (Grid/Flex), sidebar khu nghệ nhân |
| `components.css` | Nút, thẻ sản phẩm, thẻ hộ, nhãn (badge), form, bảng, tab, toast, modal tự viết, dòng thời gian |
| `pages/*.css` | Riêng từng trang: home, map, showroom, catalog, product, trace, quote, workspace |
| `print.css` | `@media print` cho trang in nhãn QR và trang truy xuất |
| `admin.css` | Chỉ vài dòng chỉnh thêm cho Bootstrap trong khu Admin |

### 10.3. Sitemap

```markdown
Công khai: Trang chủ (bản đồ) ─ Bản đồ ─ Hộ sản xuất ─ Showroom hộ ─ Sản phẩm ─ Danh mục
           ─ Chi tiết sản phẩm ─ Truy xuất lô ─ Nguyên liệu ─ Tin tức ─ Câu chuyện
           ─ Tìm kiếm ─ Khám phá (linh thú) ─ Đăng nhập ─ Đăng ký ─ Đăng ký hộ
Nghệ nhân (/xuong): Tổng quan ─ Hồ sơ ─ Ảnh xưởng ─ Chứng nhận ─ Sản phẩm ─ Lô sản xuất
           (+ mốc, in QR) ─ Nguyên liệu ─ Bài viết ─ Báo giá ─ Đơn đang làm
Người mua (/tai-khoan): Yêu cầu của tôi ─ Tạo yêu cầu ─ Chi tiết + so sánh chào giá
Admin (/quan-tri): Dashboard ─ Duyệt hộ ─ Người dùng ─ Tin tức ─ Danh mục ─ Báo giá
           ─ Kiểm duyệt nội dung ─ Nhật ký ─ Câu hỏi linh thú
```

### 10.4. Mô tả các trang chính (wireframe bằng chữ)

| Trang | Bố cục từ trên xuống | Kỹ thuật CSS/JS nổi bật |
| --- | --- | --- |
| **Trang chủ** `/` | (1) Header trong suốt đè lên bản đồ. (2) Bản đồ cao 80vh: đường bao làng, ghim hộ; cột nổi bên trái 360px: ô tìm kiếm 2 chế độ (Sản phẩm / Hộ), bộ lọc "Đang mở cửa", danh sách hộ rút gọn. (3) "Câu chuyện làng Bát Tràng" – ảnh trái, chữ phải. (4) "Ông tổ nghề" – trích dẫn lớn `blockquote`. (5) "Hai xưởng tiêu biểu" – 2 thẻ lớn ảnh nền. (6) Lưới 8 sản phẩm nổi bật. (7) 3 tin tức. (8) Footer. Linh thú nổi góc phải dưới. | `position: absolute` cho cột nổi, `position: fixed` cho linh thú, Leaflet, `fetch` ghim, gợi ý tìm kiếm AJAX có trễ 300ms |
| **Showroom hộ** `/ho-san-xuat/{slug}` | Ảnh bìa toàn chiều ngang + tên hộ + nhãn "Đang mở cửa". Thanh tab neo: Câu chuyện · Xưởng · Sản phẩm · Lô sản xuất · Chứng nhận · Trải nghiệm · Đường đi. Lịch sử gia đình có ảnh `float` và chữ cái đầu to. Lưới ảnh xưởng bấm phóng to (lightbox tự viết). Video `iframe` YouTube, âm thanh `audio` lời kể nghệ nhân. Chứng nhận PDF hiển thị bằng `object`. Bản đồ nhỏ + nút "Chỉ đường" (geolocation). Nút "Đặt hàng trực tiếp với hộ này" (B04). | `position: sticky` thanh tab, `float` + `::first-letter`, CSS Grid, `transform: scale` khi hover |
| **Danh mục sản phẩm** `/san-pham` | Cột trái bộ lọc (danh mục `radio`, hộ `select`, giá từ–đến `number`, chỉ độc bản `checkbox`); phải lưới thẻ ảnh 4 cột (2 cột trên điện thoại). Nút "Xem thêm" tải thêm 24 sản phẩm. | `grid-template-columns: repeat(auto-fill, minmax(220px, 1fr))`, ảnh `loading="lazy"`, AJAX mẩu HTML |
| **Chi tiết sản phẩm** | Trái: ảnh lớn + dãy ảnh nhỏ đổi ảnh khi click. Phải: tên, giá, nhãn Độc bản, `dl` thông số (kích thước, men, lô), thẻ hộ, QR của lô + "Xem hành trình lô hàng", nút "Yêu cầu báo giá số lượng lớn". Dưới: sản phẩm cùng lô. | `srcset` 3 cỡ ảnh, đổi `src` bằng JS |
| **Landing truy xuất** `/truy-xuat/{token}` | Tối ưu điện thoại (người quét QR). Ảnh bìa lô + mã lô + hộ. Dòng thời gian dọc: mỗi mốc = chấm tròn, ngày, công đoạn, mô tả, ảnh trượt ngang. Khối "Nguyên liệu" (link sang QR nguyên liệu). Khối "Sản phẩm cùng lô". Nút chia sẻ. | `ol` + `::before` vẽ chấm và vạch, `scroll-snap` cho ảnh, hiệu ứng hiện dần khi cuộn (IntersectionObserver), thẻ `meta` Open Graph |
| **Form lô sản xuất** (nghệ nhân) | Thông tin lô + chọn lô nguyên liệu (`checkbox`). Danh sách mốc; nút "+ Thêm mốc" chèn form mới; mỗi mốc có ô chọn nhiều ảnh, xem trước, thanh tiến trình. Khối "Điều kiện công khai" liệt kê các mục còn thiếu. Nút "In nhãn QR". | Thêm/xóa phần tử DOM, `URL.createObjectURL`, XMLHttpRequest `upload.onprogress`, `window.open` |
| **So sánh chào giá** (người mua) | Đầu trang: thông tin yêu cầu + thanh trạng thái 6 bước. Bảng `table`: hộ (link showroom), đơn giá, số lượng nhận, tổng, ngày giao (nhãn "kịp hạn"), lời chào, ô "Giao số lượng". Sắp xếp khi bấm tiêu đề cột. Dòng tổng "Đã phân bổ x/y". Nút "Chốt" chỉ bật khi đủ số lượng; hỏi `confirm()` trước khi gửi. | Sắp xếp mảng JS, tự làm mới `setInterval` 15s, bắt lỗi 409 |
| **Admin dashboard** | Bootstrap: navbar, sidebar, 4 thẻ số liệu (hộ chờ duyệt, yêu cầu đang đấu giá, sản phẩm, đăng nhập sai 24h), bảng 10 nhật ký mới nhất, bảng hộ chờ duyệt có nút Duyệt (jQuery AJAX, dòng mờ dần khi xong), modal từ chối nhập lý do. | Bootstrap grid, card, table, badge, modal, toast; jQuery `.on`, `.closest`, `$.ajax`, `.fadeOut` |

### 10.5. Thành phần Blade dùng chung (`resources/views/components`)

`<x-product-card>`, `<x-workshop-card>`, `<x-badge type="open|unique|status">`, `<x-image :image="$img" size="medium">` (tự in `srcset`, `alt`, `loading`), `<x-timeline :milestones>`, `<x-quote-status :status>`, `<x-flash>` (thông báo từ session), `<x-form.input>`, `<x-form.error>`, `<x-empty-state>`.

### 10.6. Quy tắc hình ảnh và trải nghiệm

- Thẻ danh sách dùng ảnh **thumb 400px**, trang chi tiết dùng **medium 800px**, phóng to dùng **large 1600px**. Không bao giờ tải ảnh gốc.
- Ảnh luôn có khung tỷ lệ cố định (`aspect-ratio: 4/5` cho sản phẩm, `16/9` cho ảnh bìa) để trang không nhảy khi ảnh tải xong.
- Mọi nút/liên kết có trạng thái `:hover` và `:focus-visible`; vùng bấm trên điện thoại ≥ 44px.
- Thông báo lỗi form hiện ngay dưới ô nhập, màu `--color-danger`, giữ lại dữ liệu đã nhập (`old()`).
- Trạng thái rỗng có hình minh họa + lời gợi ý ("Chưa có lô nào. Tạo lô đầu tiên").
- Linh thú: nhân vật gốc do nhóm tự vẽ (SVG/PNG), ví dụ "bé Bình Gốm" – không dùng nhân vật có bản quyền. Có hiệu ứng nhún nhảy bằng `@keyframes`.

## 11. Giai đoạn 2 – Thiết lập môi trường từng bước

Mục tiêu cuối ngày 02/12: cả 3 máy mở `http://vcraft.test` thấy trang Laravel, `php artisan migrate:fresh --seed` chạy không lỗi. Hướng dẫn viết cho Windows; dùng macOS thì đường dẫn XAMPP là `/Applications/XAMPP/xamppfiles/`.

### 11.1. Cài đặt (cả 3 người)

1. Cài **XAMPP** bản có PHP 8.2 vào `C:\xampp`. Mở XAMPP Control Panel, Start **Apache** và **MySQL**.
2. Mở `C:\xampp\php\php.ini`, bỏ dấu `;` ở đầu các dòng: `extension=gd`, `extension=zip`, `extension=intl`, `extension=fileinfo`. Sửa `upload_max_filesize = 20M`, `post_max_size = 60M`, `max_file_uploads = 30` (để upload nhiều ảnh điện thoại). Restart Apache.
3. Thêm `C:\xampp\php` vào biến môi trường PATH. Mở Terminal mới, gõ `php -v` phải thấy 8.2.x.
4. Cài **Composer** (chọn `C:\xampp\php\php.exe` khi được hỏi), **Node.js LTS**, **Git**. Kiểm tra: `composer -V`, `node -v`, `npm -v`, `git --version`.
5. Mở `C:\xampp\apache\conf\httpd.conf`, kiểm tra 2 dòng **không** có dấu `#`: `LoadModule rewrite_module modules/mod_rewrite.so` và `Include conf/extra/httpd-vhosts.conf` (GT 9.2.2).

### 11.2. Khởi tạo dự án (chỉ TV1 làm)

1. Tạo dự án đúng lệnh trong GT 10.2.2, ghim bản 12 để khớp PHP 8.2:

```bash
cd C:\xampp\htdocs
composer create-project laravel/laravel:^12.0 vcraft
cd vcraft
composer require intervention/image:^3 simplesoftwareio/simple-qrcode
php artisan install:api          # tạo routes/api.php (trả lời "no" nếu hỏi chạy migrate)
npm install
npm install leaflet react react-dom @vitejs/plugin-react bootstrap jquery
```

2. Trong phpMyAdmin (`http://localhost/phpmyadmin`) tạo CSDL `vcraft`, collation `utf8mb4_unicode_ci`.
3. Sửa `.env` (các dòng còn lại giữ nguyên):

```bash
APP_NAME=vCraft
APP_URL=http://vcraft.test
APP_LOCALE=vi
APP_DEBUG=true            # đổi thành false trước khi demo (GT 8.2.3)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vcraft
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
SESSION_LIFETIME=60       # phiên hết hạn sau 60 phút không hoạt động (GT 8.2.2)
FILESYSTEM_DISK=public
```

Cập nhật `.env.example` giống hệt (không có `APP_KEY`) và commit tệp này. Trong `config/app.php` đặt `'timezone' => 'Asia/Ho_Chi_Minh'`.

4. **Gỡ Tailwind** (bắt buộc, vì giảng viên cấm thư viện CSS): `npm uninstall tailwindcss @tailwindcss/vite`; xóa dòng import và plugin `tailwindcss()` trong `vite.config.js`; thay toàn bộ `resources/css/app.css` bằng các dòng `@import` tới `base.css`, `layout.css`, `components.css`.
5. Sửa `vite.config.js`:

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app.css', 'resources/js/app.js',       // trang công khai + nghệ nhân + người mua
        'resources/css/admin.css', 'resources/js/admin.js',   // khu Admin (Bootstrap + jQuery)
        'resources/js/mascot/main.jsx',                       // đảo React linh thú
      ],
      refresh: true,
    }),
    react(),
  ],
});
```

6. Tiếng Việt cho thông báo lỗi: `php artisan lang:publish`, copy `lang/en` thành `lang/vi`, nhờ AI dịch `lang/vi/validation.php` và thêm mảng `attributes` (ví dụ `'unit_price' => 'đơn giá'`).
7. Cho phép chạy sau proxy HTTPS (dùng khi demo qua tunnel): trong `bootstrap/app.php`, phần `withMiddleware`, thêm `$middleware->trustProxies(at: '*');` (GT 1.12).
8. `php artisan storage:link` → tạo `public/storage` trỏ tới `storage/app/public` (nơi lưu ảnh đã resize).
9. Tạo `AGENTS.md`, thư mục `docs/` (Mục 6), rồi commit đầu tiên và push lên GitHub (`n-pnguyen/vCraft`). Thêm 2 thành viên làm Collaborator, bật Branch protection cho `main`.

### 11.3. Virtual host `vcraft.test` (cả 3 người – GT 1.3, 1.7)

1. Mở `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, thêm cuối tệp:

```apache
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
</VirtualHost>

<VirtualHost *:80>
    ServerName vcraft.test
    DocumentRoot "C:/xampp/htdocs/vcraft/public"
    <Directory "C:/xampp/htdocs/vcraft/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. Mở Notepad bằng quyền Administrator, sửa `C:\Windows\System32\drivers\etc\hosts`, thêm dòng `127.0.0.1  vcraft.test`.
3. Restart Apache. Mở `http://vcraft.test` phải thấy trang chào của Laravel. `DocumentRoot` trỏ vào `public/` nên người ngoài không tải được `.env` hay mã nguồn (GT 8.2).

### 11.4. TV2 và TV3 lấy dự án về

```bash
cd C:\xampp\htdocs
git clone https://github.com/n-pnguyen/vCraft.git vcraft
cd vcraft
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run dev                     # để cửa sổ này chạy suốt khi code
```

Sau đó làm 11.3 trên máy mình.

### 11.5. Quản lý công việc trên GitHub

1. Tab **Projects** → tạo board "vCraft" kiểu Board, cột: To do · In progress · Review · Done.
2. Tạo **Labels**: `sprint-1`, `sprint-2`, `sprint-3`, `TV1`, `TV2`, `TV3`, `bug`, `docs`.
3. Tạo mỗi task trong Mục 12 thành 1 Issue theo mẫu 6.5, gán người làm + sprint.

### 11.6. Công cụ AI

1. Cả nhóm dùng chung một công cụ (Cursor, Claude Code hoặc Copilot) để cách prompt và cách đọc `AGENTS.md` giống nhau.
2. Mở cả thư mục `vcraft` làm workspace để AI đọc được code thật, không dán code rời vào cửa sổ chat.
3. Bật chế độ "hỏi trước khi sửa tệp" (ask/plan mode) để luôn duyệt kế hoạch trước.
4. Mỗi task mở một hội thoại mới; hội thoại quá dài khiến AI quên luật.

### 11.7. Chuẩn bị cho demo quét QR (TV3, làm thử từ Sprint 2)

Trên máy demo, điện thoại không mở được `vcraft.test`. Dùng Cloudflare Tunnel (proxy ngược miễn phí, có sẵn HTTPS):

```bash
npm run build                                   # điện thoại không truy cập được Vite dev server
cloudflared tunnel --url http://localhost:80 --http-host-header vcraft.test
# lệnh in ra địa chỉ dạng https://xxxx.trycloudflare.com
```

Gán `APP_URL` bằng địa chỉ đó, chạy `php artisan config:clear`. `QrService` sinh QR **tại thời điểm hiển thị** từ `config('app.url')`, nên đổi tên miền không cần sinh lại QR. Phương án dự phòng khi mạng phòng thi kém: điện thoại phát Wi-Fi cho laptop, hoặc video quay sẵn cảnh quét QR.

## 12. Giai đoạn 3 – Vibe code từng module

Có **26 task** chia vào 4 sprint. Mỗi task là một Issue, làm theo vòng 8 bước (Mục 5.3) và khuôn prompt 5 phần dưới đây. Làm đúng thứ tự trong bảng: task sau dựa vào task trước.

### 12.1. Khuôn prompt 5 phần

```markdown
[1. Bối cảnh]  Đọc AGENTS.md và <tệp docs liên quan>. Code hiện có liên quan: <tệp/thư mục>.
[2. Mục tiêu]  Task <mã task> – yêu cầu <ID>: <mô tả 1–2 câu>.
[3. Ràng buộc] Chỉ tạo/sửa các tệp: <danh sách>. Dùng <kỹ thuật bắt buộc>. Không dùng <điều cấm>.
[4. Tiêu chí]   Xong khi: <3–6 điều kiện kiểm tra được bằng tay>.
[5. Cách làm]  Trước tiên chỉ trả lời kế hoạch (tệp + việc từng tệp) rồi dừng lại chờ tôi duyệt.
                Sau khi code: liệt kê bước kiểm thử thủ công và mục giáo trình đã áp dụng.
```

Mẹo: một prompt chỉ nên sinh 3–8 tệp. Task lớn hơn thì tách: ví dụ "migration + model" trước, "controller + route" sau, "view + CSS" cuối.

### 12.2. Danh sách task theo sprint

**Sprint 0 (30/11 – 02/12)**

| Mã | Người | Việc | Đính kèm cho AI | Xong khi | GT |
| --- | --- | --- | --- | --- | --- |
| S0-1 | TV1 | Migration 19 bảng + Model + quan hệ + hằng số trạng thái | 03 | `migrate:fresh` không lỗi; gọi thử quan hệ trong `tinker` | 7.4, 10.2.5–10.2.6 |
| S0-2 | TV1 | Seeder khung: 4 tài khoản mẫu, 7 danh mục, 10 hộ giữ chỗ; factory cho Product, Lot, Milestone | 03 (7.6) | `migrate:fresh --seed` tạo đủ dữ liệu | 6.2.6 mảng |
| S0-3 | TV2 | `base.css`, `layout.css`, `layouts/public.blade.php` (header, menu, footer), trang lỗi 403/404/419/500 | 06 | Trang trống có header/footer đẹp ở 375px và 1440px | 2.4–2.10, 3.1–3.6, 10.2.7 |
| S0-4 | TV3 | Viết `01`, khung `07`, `08`; sưu tầm ảnh + nội dung 2 hộ | – | Nhóm duyệt nội dung | – |

**Sprint 1 (03/12 – 08/12)**

| Mã | Người | Việc | Đính kèm | Xong khi | GT |
| --- | --- | --- | --- | --- | --- |
| S1-1 | TV1 | Đăng nhập/đăng xuất, đăng ký buyer, đơn đăng ký hộ (pending), middleware `role`, khóa sau 5 lần sai, "Ghi nhớ", ghi nhật ký | 03, 04 (8.3), 05 (9.2) | Kiểm tra đủ 4 vai trò; artisan pending không vào được; sai 5 lần bị khóa | 2.16, 8.1, 8.2.1–8.2.4 |
| S1-2 | TV1 | Layout Admin (Bootstrap), trang duyệt hộ (jQuery AJAX), quản lý người dùng (tạo hộ, khóa/mở) | 04, 05 (9.5), 06 | Duyệt 1 hộ không tải lại trang; hộ đăng nhập được ngay | 5.2, 5.3 |
| S1-3 | TV2 | Trang chủ + bản đồ Leaflet + API ghim + popup + đường bao làng + lọc "đang mở" | 05 (9.7), 06 (Trang chủ) | B10, B13 chạy; JSON đúng mẫu | 4.2–4.6, 6.6 |
| S1-4 | TV2 | Danh sách hộ + khung trang showroom + thành phần `x-workshop-card`, `x-image` | 06 | Danh sách 10 hộ có ảnh, bấm vào ra showroom | 6.5, 10.2.7 |
| S1-5 | TV3 | `ImageProcessor` (interface) + `ImageService` + endpoint upload nhiều ảnh + `upload.js` (xem trước, thanh tiến trình) | 03 (images), 05 (9.6) | Ảnh 4000px/6MB → 3 cỡ ≤ 400KB; tệp không phải ảnh bị từ chối | 1.10, 2.16, 4.4.5, 4.5, 6.2.8 |
| S1-6 | TV3 | Hồ sơ xưởng (chọn tọa độ bằng click bản đồ), ảnh xưởng, chứng nhận PDF/ảnh | 03, 06 | A01, A07 đạt | 2.14.1, 2.16 |
| S1-7 | TV3 | CRUD sản phẩm (bắt buộc chọn lô, nhiều ảnh, chỉ sửa sản phẩm của mình) | 03, 05 (9.3) | Nghệ nhân A sửa sản phẩm của B → 403 | 9.4, 8.2.2 |
| S1-8 | TV3 | CRUD lô + mốc (AJAX) + lô nguyên liệu + liên kết N–N | 03, 04 (8.4), 05 (9.6) | Thêm/sửa/xóa mốc không tải lại trang; ngày mốc sai thứ tự bị báo lỗi | 4.4.4–4.4.5, 4.5–4.6 |

**Sprint 2 (09/12 – 13/12)**

| Mã | Người | Việc | Đính kèm | Xong khi | GT |
| --- | --- | --- | --- | --- | --- |
| S2-1 | TV1 | `QuoteStateMachine` + tạo/sửa/gửi yêu cầu (open + direct), tự mời hộ phù hợp | 03, 04 (8.1–8.2) | Chuyển sai bảng → 409; gửi xong không sửa được | 6.2.4, 6.2.7, 6.2.10 |
| S2-2 | TV1 | Hộp thư báo giá của nghệ nhân + gửi/sửa/rút chào giá có khóa | 04, 05 (9.3) | Hộ không được mời → 403; quá hạn/đã chốt → 409 | 7.3.7 |
| S2-3 | TV1 | So sánh chào giá (AJAX tự làm mới), chốt nhiều hộ, hộ xác nhận + chọn lô, người mua xác nhận đã nhận | 04, 05, 06 (So sánh) | Chạy đủ Draft → Delivered; bấm chốt 2 lần không tạo dữ liệu sai | 2.13.4, 4.4.7, 7.2.6 |
| S2-4 | TV1 | Admin: CRUD tin tức + ảnh, giám sát báo giá, mời thêm hộ, hủy (trang tin tức công khai thuộc S2-7 – D18) | 03, 05 | C02, C03, C05 đạt | 5.3.4 |
| S2-5 | TV2 | Showroom đầy đủ: tab neo, lịch sử, lightbox, video, audio, chứng nhận `object`, lô, bài viết, bản đồ nhỏ, chỉ đường, nút đặt trực tiếp | 06 (Showroom) | G05 đạt | 2.11–2.15, 3.9, 4.3 |
| S2-6 | TV2 | Danh mục + lọc (query string) + "Xem thêm" trả mẩu HTML + tìm kiếm gợi ý + trang chi tiết sản phẩm + cookie "đã xem gần đây" | 05, 06 | 300 sản phẩm tải trang đầu < 1,5 giây; lọc giữ được khi F5 | 1.8, 6.5, 8.1.1 |
| S2-7 | TV2 | Landing truy xuất + trang nguyên liệu + Open Graph; trang tin tức công khai `news.index`/`news.show` (D18) | 05, 06 (Landing) | B07 đạt trên điện thoại; `/tin-tuc` chỉ hiện tin có `published_at` khác null (C02) | 2.7, 2.13.1, 3.2.7 |
| S2-8 | TV3 | `QrService`, QR trên trang lô/sản phẩm, `.htaccess` viết lại `/qr/{token}`, trang in nhãn (`window.open`, `@media print`) | 04 (8.4), 05 | Quét QR bằng điện thoại ra landing | 9.2, 4.4.6–4.4.7, 3.10 |
| S2-9 | TV3 | Bài kể chuyện (A04); điều kiện công khai lô (C04); Admin ẩn sản phẩm/lô (phối hợp TV1) | 03, 04 | Lô thiếu ảnh không bật công khai được | 8.2.1 |

**Sprint 3 (14/12 – 17/12)**

| Mã | Người | Việc | Đính kèm | Xong khi | GT |
| --- | --- | --- | --- | --- | --- |
| S3-1 | TV2 | Widget linh thú React + API quiz + cookie lưu tiến độ | 05 (9.7), 06 | B11 đạt, bản build không lỗi | 5.4, 8.1.1 |
| S3-2 | TV2 | Responsive toàn bộ, hiệu ứng (transition, 2D/3D), `@supports`, kiểm thử Chrome/Firefox/Safari điện thoại | 06 | DoD (Mục 5.5) đạt mọi trang | 3.10, 3.11.6, 4.7 |
| S3-3 | TV1 | Dashboard thống kê (`StatsRepository` dùng PDO), trang nhật ký hoạt động, cảnh báo đăng nhập sai, script `tools/import_workshops.php` (MySQLi) | 03, 05 | Số liệu khớp phpMyAdmin; import CSV 5 hộ thành công | 7.2, 7.3, 8.2.3 |
| S3-4 | TV1 | Rà soát bảo mật: `APP_DEBUG=false`, trang lỗi, `.htaccess` (cache ảnh, chặn liệt kê thư mục), cookie `secure`/`httponly`/`samesite`, kiểm tra quyền sở hữu mọi route | Mục 14.2 | Mọi mục bảo mật Mục 14.2 đạt | 8.2, 9.2, 1.9.4 |
| S3-5 | TV3 | Seeder nội dung thật + 300 sản phẩm + 30 câu hỏi; chạy toàn bộ `07-kiem-thu.md`; quay video dự phòng | 07, 08 | 100% ca kiểm thử đạt hoặc có ghi chú | – |

### 12.3. Prompt mẫu cho 13 task khó nhất

Copy, thay phần trong `< >` nếu cần. Các task còn lại viết theo khuôn 12.1, lấy cột "Việc" và "Xong khi" trong bảng 12.2.

**S0-1 – Migration và Model (TV1)**

```markdown
Đọc AGENTS.md và docs/03-co-so-du-lieu.md.
Task S0-1: tạo migration cho đúng 19 bảng trong tài liệu và Model Eloquent tương ứng.
Ràng buộc:
- Không thêm/bớt cột so với tài liệu. Khóa ngoại dùng foreignId()->constrained();
  cascadeOnDelete cho lot_milestones, certificates, quote_status_logs, bảng nối.
- Sắp thứ tự migration để khóa ngoại không lỗi.
- Model có $fillable, $casts (encrypted cho delivery_address, contact_phone; array cho
  options, hints, meta; date/datetime cho cột ngày), đủ quan hệ ở mục 7.5
  (hasOne, hasMany, belongsTo, belongsToMany có withPivot, morphMany/morphTo).
- QuoteRequest có hằng số STATUS_DRAFT ... STATUS_CANCELLED; Bid có hằng số trạng thái.
Xong khi: php artisan migrate:fresh không lỗi; trong tinker các lệnh
User::first()->workshop, ProductionLot::first()->materialBatches, QuoteRequest::first()->invitedWorkshops chạy được.
Trước tiên liệt kê tên các tệp migration theo thứ tự, chờ tôi duyệt.
```

**S0-3 – Layout và CSS nền (TV2)**

```markdown
Đọc AGENTS.md và docs/06-giao-dien.md (mục 10.1, 10.2, 10.6).
Task S0-3: tạo resources/css/base.css (đúng token), layout.css, components.css (nút, badge, form),
resources/views/layouts/public.blade.php và errors/403, 404, 419, 500.blade.php.
Ràng buộc: HTML5 ngữ nghĩa (header, nav, main, footer), <html lang="vi">, meta charset/viewport/description,
@yield('title') riêng từng trang, <meta name="csrf-token">, @vite. Menu thu gọn thành nút ☰ dưới 900px
(JS thuần toggle class). Mobile-first. KHÔNG Tailwind/Bootstrap.
Xong khi: header/footer đẹp ở 375px và 1440px; trang 404 có nút về trang chủ.
```

**S1-1 – Xác thực và phân quyền (TV1)**

```markdown
Đọc AGENTS.md, docs/04-luong-nghiep-vu.md (mục 8.3), docs/05-route-api.md (mục 9.2).
Task S1-1 (A08, B06): tự viết đăng nhập bằng Auth::attempt, đăng xuất, đăng ký buyer, đơn đăng ký hộ.
Ràng buộc:
- KHÔNG dùng Breeze/starter kit. Form Request kiểm tra hợp lệ, thông báo tiếng Việt.
- Mật khẩu Hash::make; đăng nhập xong session()->regenerate(); đăng xuất invalidate + regenerateToken.
- Chặn đăng nhập nếu status ≠ active (báo rõ "đang chờ duyệt"/"bị khóa").
- Sai 5 lần: tăng failed_logins, đặt locked_until = now()+15 phút; route có throttle:5,1.
- Checkbox "Ghi nhớ" truyền vào Auth::attempt($cred, $remember).
- Middleware EnsureRole dùng dạng role:artisan; sai vai trò trả 403 và ghi activity_logs (forbidden_access).
- Đơn đăng ký hộ tạo user (artisan, pending) + workshop trong DB::transaction, có upload ảnh giấy xác nhận.
- Ghi activity_logs: login_success, login_failed, logout (qua App\Services\ActivityLogger).
Xong khi: đăng nhập được 4 tài khoản mẫu và vào đúng khu; artisan pending bị chặn;
sai 5 lần bị khóa; buyer vào /quan-tri nhận 403.
```

**S1-2 – Admin duyệt hộ bằng Bootstrap + jQuery (TV1)**

```markdown
Đọc AGENTS.md, docs/04 (mục 8.3), docs/05 (mục 9.5, 9.6), docs/06 (Admin dashboard).
Task S1-2 (C01): layouts/admin.blade.php dùng Bootstrap 5 (navbar, sidebar, container-fluid, grid),
trang /quan-tri/duyet-ho liệt kê hộ pending (bảng .table, badge, ảnh giấy xác nhận mở trong modal).
Ràng buộc: resources/js/admin.js import bootstrap và jquery (gán window.$).
Nút Duyệt: $('.js-approve').on('click') → $.ajax PATCH /ajax/quan-tri/duyet-ho/{id} kèm header X-CSRF-TOKEN,
thành công thì $(this).closest('tr').fadeOut() và hiện Bootstrap Toast bằng JS API (new bootstrap.Toast).
Nút Từ chối mở Bootstrap Modal nhập lý do (bắt buộc). Trang người dùng: tạo tài khoản hộ, khóa/mở khóa.
Xong khi: duyệt/từ chối không tải lại trang; hộ vừa duyệt đăng nhập được; Bootstrap không xuất hiện ở trang công khai.
```

**S1-3 – Trang chủ và bản đồ (TV2)**

```markdown
Đọc AGENTS.md, docs/05 (mục 9.7 mẫu JSON), docs/06 (Trang chủ).
Task S1-3 (B02, B09, B10, B13, T05):
- Api\V1\WorkshopMapController trả đúng mẫu JSON, lọc ?open=1, chỉ hộ active.
- resources/js/pages/home.js (ES module, import L from 'leaflet' + CSS của leaflet): khởi tạo bản đồ ở zoom cấp làng,
  vẽ polygon đường bao làng từ mảng tọa độ trong docs/08, fetch API rồi tạo marker cho từng hộ
  (icon xanh men ngọc = đang mở, xám = đóng). Popup dựng bằng template string: ảnh thumb, tên,
  trạng thái, giờ mở, nút "Vào showroom". Click polygon thì flyToBounds vào các ghim.
- Checkbox "Chỉ xưởng đang mở cửa" lọc marker phía client (Array.filter).
- Escape dữ liệu trước khi chèn vào popup (hàm escapeHtml) để chống XSS.
- Các section còn lại của trang chủ theo docs/06, dữ liệu từ HomeController.
Xong khi: mở / thấy bản đồ đầu trang, 10 ghim, popup mở đúng showroom, không lỗi Console.
```

**S1-5 – ImageService và upload nhiều ảnh (TV3)**

```markdown
Đọc AGENTS.md, docs/03 (bảng images), docs/05 (POST /ajax/anh).
Task S1-5 (T07, T08):
- app/Services/ImageProcessor.php: interface với hàm store(UploadedFile $file, Model $owner, string $folder): Image.
- app/Services/ImageService.php implements ImageProcessor, dùng Intervention Image v3 driver GD:
  đọc ảnh, xoay theo EXIF, scaleDown về 1600/800/400px cạnh dài, encode JPEG quality 80,
  lưu storage/app/public/uploads/{folder}/{id}/{uuid}_{size}.jpg, KHÔNG lưu ảnh gốc,
  tạo bản ghi images (morph). Bọc try/catch, lỗi thì ném exception thân thiện.
- Bind interface → class trong AppServiceProvider.
- Validation: image, mimes:jpeg,png,webp, max:10240 (KB), tối đa 20 tệp/lần.
- resources/js/upload.js: input file multiple, xem trước bằng URL.createObjectURL, nút xóa từng ảnh
  trước khi gửi, gửi bằng XMLHttpRequest + FormData để có upload.onprogress (thanh tiến trình),
  nhận JSON 201 rồi chèn ảnh thumb vào lưới.
Xong khi: ảnh điện thoại ~6MB sinh 3 tệp, bản thumb < 60KB; tệp .pdf đổi đuôi .jpg bị từ chối (422).
```

**S1-8 – Lô sản xuất và mốc nhật ký (TV3)**

```markdown
Đọc AGENTS.md, docs/03 (production_lots, lot_milestones, material_batches, lot_material),
docs/04 (mục 8.4), docs/05 (mục 9.3, 9.6), docs/06 (Form lô sản xuất).
Task S1-8 (A05, A06, T01):
- Resource controller lô và nguyên liệu; khi tạo tự sinh code BT-YYYY-0001 / NL-YYYY-0001 và qr_token Str::random(10).
- Chỉ chủ xưởng xem/sửa lô của mình (403 nếu không).
- Mốc: MilestoneController trả JSON; POST 201, PUT 200, DELETE 204; happened_on không sớm hơn mốc trước,
  không sau hôm nay (422 kèm lỗi tiếng Việt). Ảnh mốc đi qua ImageService.
- resources/js/lot-form.js: nút "+ Thêm mốc" clone <template>, gửi fetch với header X-CSRF-TOKEN và
  Accept: application/json, hiển thị lỗi 422 dưới từng ô, xóa mốc hỏi confirm().
Xong khi: tạo lô có 6 mốc đủ ảnh mà không tải lại trang; lô gắn được 2 lô nguyên liệu.
```

**S2-1 – Máy trạng thái và gửi yêu cầu (TV1)**

```markdown
Đọc AGENTS.md, docs/03 (quote_requests, quote_invitations, quote_status_logs), docs/04 (mục 8.1, 8.2 và mẫu code).
Task S2-1 (B03, B04, T03):
- app/Services/QuoteStateMachine.php đúng mẫu trong docs/04; app/Exceptions/InvalidQuoteTransition.php,
  render ra 409 (JSON) hoặc back()->withErrors (web) trong bootstrap/app.php.
- Buyer\QuoteRequestController resource; tạo ở status draft; edit/update/destroy chỉ khi draft.
  ?ho={slug} thì type=direct, target_workshop_id cố định.
- PATCH /gui: gọi transition(..., 'sent', ..., work: tạo quote_invitations): open = workshop active có
  category trùng; direct = target. Không có hộ phù hợp thì báo lỗi, giữ draft.
- Trang chi tiết hiển thị dòng thời gian quote_status_logs (component x-quote-status).
Xong khi: gửi xong nút Sửa biến mất VÀ gọi thẳng PUT bằng Thunder Client vẫn bị chặn.
```

**S2-3 – Chốt chào giá cho nhiều hộ (TV1)**

```markdown
Đọc AGENTS.md, docs/04 (mục 8.1, 8.2), docs/06 (So sánh chào giá).
Task S2-3 (B05, G06, T03, T04):
- Buyer\BidDecisionController@accept nhận mảng [{bid_id, allocated_quantity}].
  Trong QuoteStateMachine::transition(..., 'accepted', work: ...): lockForUpdate cả các bid liên quan,
  kiểm tra mọi bid thuộc yêu cầu và đang submitted, allocated_quantity ≤ quantity_offered,
  tổng = quantity; cập nhật accepted/rejected; ghi activity_logs bid_accepted.
- Artisan\BidController@confirm: hộ chọn production_lot_id, đặt confirmed_at; nếu mọi bid accepted đã confirm
  thì transition sang in_production. Người mua PATCH /da-nhan → delivered.
- resources/js/api-client.js: class ApiClient (get/post/patch, tự gắn X-CSRF-TOKEN, ném lỗi kèm status)
  và class QuoteApi extends ApiClient (getBids, accept) – GT 4.1.4.
- resources/js/quote-compare.js (dùng QuoteApi, Number() khi cộng, reduce tính tổng): fetch GET /ajax/yeu-cau/{id}/chao-gia mỗi 15 giây khi status = bidding,
  vẽ lại tbody, sắp xếp khi bấm tiêu đề cột, tính "Đã phân bổ x/y" tức thì, nút Chốt chỉ bật khi x = y,
  hỏi confirm() rồi gửi; nhận 409 thì thông báo "Yêu cầu đã thay đổi, tải lại trang".
Xong khi: mở 2 tab cùng bấm Chốt → 1 tab thành công, tab kia nhận 409; dữ liệu không bị ghi đôi.
```

**S2-6 – Danh mục, lọc, "Xem thêm" (TV2)**

```markdown
Đọc AGENTS.md, docs/05 (mục 9.1, 9.6), docs/06 (Danh mục, Chi tiết sản phẩm).
Task S2-6 (B01, B08, T09):
- ProductController@index đọc query string (danh-muc, ho, gia-tu, gia-den, doc-ban, sap-xep), dùng
  with(['workshop', 'images']) + paginate(24)->withQueryString(); chỉ lấy published, không hidden_by_admin.
- Partial partials/product-grid.blade.php dùng chung cho trang và cho GET /ajax/san-pham (trả HTML).
- catalog.js: nút "Xem thêm" fetch trang kế, insertAdjacentHTML vào lưới, ẩn nút khi hết.
  Bộ lọc đổi thì cập nhật URL bằng history.replaceState.
- search.js: gõ ô tìm kiếm → chờ 300ms → fetch /ajax/goi-y → danh sách gợi ý (encodeURIComponent).
- Trang chi tiết tăng view_count bằng app/Repositories/StatsRepository::incrementView() viết bằng PDO
  ($pdo->prepare('UPDATE products SET view_count = view_count + 1 WHERE id = ?')) – GT 7.3.4; lưu 6 id sản phẩm xem gần nhất vào cookie vc_recent (30 ngày) để hiện "Đã xem gần đây".
Xong khi: với 300 sản phẩm, trang đầu chỉ chạy ≤ 5 truy vấn SQL (xem bằng DB::listen hoặc log), F5 giữ bộ lọc.
```

**S2-8 – QR, viết lại URL, in nhãn (TV3)**

```markdown
Đọc AGENTS.md, docs/04 (mục 8.4), docs/05 (/qr/{token}, artisan.lots.print).
Task S2-8 (T02):
- app/Services/QrService.php: svgForLot(ProductionLot $lot, int $size = 200): string, nội dung
  = rtrim(config('app.url'), '/') . '/qr/' . $lot->qr_token. Tương tự svgForMaterial.
- Thêm vào public/.htaccess, TRƯỚC khối chuyển về index.php của Laravel:
  RewriteRule ^qr/([A-Za-z0-9]{10})$ /truy-xuat/$1 [R=301,L]
- QR hiện trên trang lô (nghệ nhân), trang sản phẩm (QR của lô cha), landing.
- Nút "In nhãn QR" gọi window.open(url, 'inqr', 'width=900,height=700'); trang in có lưới 12 nhãn
  (QR + mã lô + tên hộ), nút In gọi window.print(), in xong gọi window.opener.postMessage để trang
  cha hiện "Đã gửi lệnh in". CSS @media print ẩn nút, dùng @page { size: A4; margin: 10mm }.
Xong khi: quét QR bằng điện thoại (qua tunnel) ra đúng landing; sản phẩm cùng lô hiện cùng QR.
```

**S3-1 – Widget linh thú React (TV2)**

```markdown
Đọc AGENTS.md, docs/05 (GET /api/v1/quiz, POST /api/v1/quiz/{id}/answer), docs/06 (mục 10.6), docs/08 (câu hỏi).
Task S3-1 (B11): đảo React trong resources/js/mascot/, gắn vào <div id="mascot-root"> của layout công khai
(widget nổi position: fixed) và trang toàn màn hình Route::view('/kham-pha', 'public.explore').
Cấu trúc component (dữ liệu chảy một chiều trên xuống, con báo ngược lên bằng callback):
- Mascot (state: open, questions, index, score, hintLevel, result) – fetch câu hỏi khi mở lần đầu.
- MascotAvatar (props: mood) – ảnh linh thú SVG của nhóm, CSS @keyframes nhún nhảy.
- HintBubble (props: text, level, total) – "Gợi ý 1/4".
- QuestionCard (props: question, onAnswer) – 4 nút đáp án, gọi onAnswer(index).
- ScoreBar (props: score, total).
Lưu tiến độ (index, score) vào cookie vc_mascot bằng document.cookie, 7 ngày. CSS riêng mascot.css, không thư viện UI.
Xong khi: trả lời đúng/sai có giải thích; xin gợi ý tăng dần 1→4; tải lại trang vẫn nhớ tiến độ; npm run build không lỗi.
```

**S3-3 – Thống kê PDO, nhật ký, nhập hộ bằng MySQLi (TV1)**

```markdown
Đọc AGENTS.md, docs/03 (activity_logs, workshops, users).
Task S3-3 (C06):
- app/Repositories/StatsRepository.php dùng $pdo = DB::connection()->getPdo(); viết 4 truy vấn bằng
  $pdo->prepare() + execute([...]) + fetch(PDO::FETCH_ASSOC): số hộ theo trạng thái, yêu cầu theo trạng thái,
  sản phẩm theo danh mục, đăng nhập sai 24h. Không dùng Eloquent trong lớp này (GT 7.3).
- Trang /quan-tri/nhat-ky: lọc theo action, ngày; phân trang. Dashboard hiện cảnh báo đỏ nếu
  đăng nhập sai 24h > 20 (cảnh báo quản trị viên – GT 8.2.3).
- tools/import_workshops.php: script PHP thuần chạy bằng dòng lệnh, đọc tools/data/workshops.csv,
  kết nối bằng new mysqli(...) lấy thông số từ .env, set_charset('utf8mb4'), begin_transaction(),
  prepare INSERT users + INSERT workshops, bind_param, execute từng dòng; lỗi thì rollback(), xong commit(),
  close(). Mật khẩu tạm băm bằng password_hash().
Xong khi: số liệu dashboard khớp phpMyAdmin; import 5 hộ mẫu thành công, CSV có dòng lỗi thì không hộ nào được thêm.
```

## 13. Áp dụng toàn bộ giáo trình (Chương 1–10)

Mỗi mục của giáo trình được gắn vào một chỗ cụ thể trong vCraft, có mã task để biết ai làm. Hai chỗ duy nhất có xung đột với yêu cầu giảng viên đã được xử lý: **Bootstrap** chỉ dùng trong khu Admin; **MySQLi** dùng trong script nhập dữ liệu riêng vì Laravel chạy trên PDO. Khi vấn đáp, mở đúng tệp/màn hình ghi trong cột "Áp dụng".

### Chương 1 – Kiến trúc ứng dụng web

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 1.1 Ứng dụng web và thành phần | Sơ đồ kiến trúc Mục 3: trình duyệt – Apache – PHP/Laravel – MySQL | S0 |
| 1.2 Trình khách web | Chrome, Firefox, Safari trên điện thoại; DevTools | S3-2 |
| 1.3 Trình phục vụ web | Apache của XAMPP, virtual host `vcraft.test` | 11.3 |
| 1.4 Trình phục vụ ứng dụng | PHP 8.2 (module của Apache) chạy Laravel | 11.1 |
| 1.5 Hệ quản trị CSDL | MySQL/MariaDB + phpMyAdmin | S0-1 |
| 1.6 Khung nhìn chung | Kiến trúc 3 tầng: trình diễn / nghiệp vụ / dữ liệu | Mục 3 |
| 1.7 Định danh ứng dụng web | Tên miền `vcraft.test` (vhost + tệp hosts); tên miền `*.trycloudflare.com` khi demo | 11.3, 11.7 |
| 1.8 Định vị tài nguyên | URL tiếng Việt không dấu, query string bộ lọc `?danh-muc=binh-lo&page=2`, `encodeURIComponent` từ khóa, fragment `#san-pham` | S2-6 |
| 1.9.1–1.9.2 Yêu cầu, đáp ứng HTTP | Mở DevTools → Network khi demo, chỉ dòng yêu cầu, tiêu đề, thân JSON | S3-2 |
| 1.9.3 Phương thức HTTP | GET/POST/PUT/PATCH/DELETE theo bảng Mục 9; `@method('PUT')` trong form | Mọi task |
| 1.9.4 Tiêu đề HTTP | `Content-Type`, `Accept: application/json`, `X-CSRF-TOKEN`, `Location`, `Set-Cookie`, `Cache-Control` cho ảnh | S3-4 |
| 1.9.5 Mã trạng thái | Bảng Mục 9.8 + trang lỗi 403/404/419/500 riêng | S0-3, S2-1 |
| 1.9.6 Kết nối liên tục, dẫn ống | Apache bật KeepAlive; chỉ tiêu đề `Connection: keep-alive` khi tải lưới 24 ảnh | S3-2 |
| 1.10 Kiểu MIME | Kiểm tra MIME khi upload (`image/jpeg`, `image/png`, `image/webp`, `application/pdf`); trả `application/json`, `image/svg+xml` | S1-5, S2-8 |
| 1.11 Web tĩnh, web động | Tĩnh: CSS/JS đã build, ảnh đã resize do Apache phục vụ trực tiếp; động: trang Blade sinh từ CSDL | Mục 3 |
| 1.12 Web proxy | Cloudflare Tunnel là proxy ngược; `trustProxies` để sinh URL https đúng | 11.7 |
| 1.13 Lịch sử phát triển web | Trình bày: vCraft là web động, nội dung do người dùng (hộ) tự đăng | Mục 15 |

### Chương 2 – HTML

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 2.1 Mã nguồn, đối tượng tài liệu | So sánh View Source (HTML Blade sinh ra) với tab Elements (DOM sau khi JS chạy) | S1-3 |
| 2.2 Thẻ, 2.3 Chú thích | Thẻ ngữ nghĩa; `<!-- -->` (gửi về trình duyệt) khác `{{-- --}}` của Blade (không gửi) | S0-3 |
| 2.4–2.5 Cấu trúc, DOCTYPE | `layouts/public.blade.php`: `<!DOCTYPE html>`, `<html lang="vi">`, head, body | S0-3 |
| 2.6 Tiêu đề trang | `@yield('title')`, ví dụ "Lò gốm cổ Bà Xoan – vCraft" | S0-3 |
| 2.7 Thông tin về trang | `meta` charset, viewport, description, csrf-token; Open Graph trên trang truy xuất | S0-3, S2-7 |
| 2.8 Liên kết tài nguyên | `link` stylesheet (Vite), favicon, Google Fonts `preconnect` | S0-3 |
| 2.9 Kịch bản | `script type="module"` do `@vite` sinh | S0-3 |
| 2.10 Kiểu trình diễn | CSS ngoài (chính), `<style>` trong trang in QR, `style=""` cho độ rộng thanh tiến trình | S2-8 |
| 2.11.1–2.11.7 Nội dung văn bản | h1–h3 phân cấp; `p`; `blockquote` lời ông tổ nghề/nghệ nhân; `article` tin tức, bài viết; `header`/`nav`/`main`/`section`/`aside`/`footer`; `hr` ngăn các chương câu chuyện | S1-3, S2-5 |
| 2.11.8–2.11.9 Tham chiếu ký tự, bảng mã | `&copy;`, `&ndash;`, `&nbsp;` trong footer; UTF-8 cho tiếng Việt | S0-3 |
| 2.12 Siêu liên kết, điểm đánh dấu | Tab neo `#cau-chuyen`, `#san-pham` trong showroom; `tel:`, `mailto:`; link ngoài `target="_blank" rel="noopener"` | S2-5 |
| 2.13.1 Danh sách có thứ tự | `ol` dòng thời gian các mốc sản xuất | S2-7 |
| 2.13.2 Danh sách không thứ tự | `ul` menu, danh sách hộ | S0-3 |
| 2.13.3 Danh sách mô tả | `dl` thông số sản phẩm (kích thước, men, lô, hộ) | S2-6 |
| 2.13.4 Bảng biểu | `table` so sánh chào giá có `caption`, `thead`, `th scope`, `tfoot` dòng tổng | S2-3 |
| 2.14.1 Đối tượng nhúng | `object` hiển thị PDF chứng nhận chất lượng | S1-6 |
| 2.14.2 Hình ảnh | `img` có `srcset`, `sizes`, `alt`, `loading="lazy"`, `width`/`height` | S1-4 |
| 2.14.3 Âm thanh, phim | `audio` lời kể nghệ nhân, `video` clip vuốt gốm trong showroom | S2-5 |
| 2.14.4 Khung nội tuyến | `iframe` YouTube phóng sự về xưởng | S2-5 |
| 2.15 Trình bày, nhóm gộp | `br` trong địa chỉ; `div`/`span` nhóm gộp, `figure`/`figcaption` cho ảnh | S2-5 |
| 2.16.1 Dữ liệu văn bản | `textarea` lịch sử gia đình, câu chuyện lô | S1-6 |
| 2.16.2 Dữ liệu kiểu liệt kê | `select` danh mục, `radio` bộ lọc, `checkbox` chọn lô nguyên liệu | S1-8, S2-6 |
| 2.16.3 Dữ liệu tùy biến | `input` type: text, email, tel, password, number (giá), date (hạn giao), file multiple, hidden (lat/lng), search, range (thanh giá) | S1-1, S1-5, S2-6 |
| 2.16.4 Đệ trình dữ liệu | `form method="post" enctype="multipart/form-data"`, nút submit | S1-7 |
| 2.16.5 Hỗ trợ nhập liệu | `label for`, `placeholder`, `required`, `pattern` số điện thoại, `datalist` gợi ý đơn vị, `fieldset`/`legend` | S1-1, S2-1 |
| 2.17 Cập nhật HTML | Thẻ HTML5 ngữ nghĩa, thuộc tính kiểm tra hợp lệ của HTML5, `template` | S1-8 |

### Chương 3 – CSS (toàn bộ tự viết)

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 3.1 Bảng định dạng | Các tệp trong `resources/css` (Mục 10.2) | S0-3 |
| 3.2.1–3.2.4 Bộ chọn phần tử, thuộc tính, id, lớp | `body`, `img`; `input[type="file"]`, `a[target="_blank"]`; `#map`, `#mascot-root`; `.card`, `.card__title` | S0-3 |
| 3.2.5 Bộ chọn nội tuyến | `style="width: 45%"` thanh tiến trình, `style="--pin-color: ..."` | S1-5 |
| 3.2.6 Bộ chọn tất cả | `*, *::before, *::after { box-sizing: border-box }` | S0-3 |
| 3.2.7 Lớp giả, phần tử giả | `:hover`, `:focus-visible`, `:nth-child`, `:checked`; `::before`/`::after` vẽ chấm và vạch dòng thời gian; `::first-letter` chữ đầu câu chuyện | S2-5, S2-7 |
| 3.2.8–3.2.9 Kết hợp, viết gộp bộ chọn | `.card > img`, `.nav a`, `h1, h2, h3 { font-family: var(--font-heading) }` | S0-3 |
| 3.3–3.4 Khai báo, chú thích | Chú thích đầu mỗi tệp CSS, ghi mục giáo trình | Mọi task |
| 3.5 Kế thừa, mặc định | Font, màu khai báo ở `body` để kế thừa; reset margin mặc định | S0-3 |
| 3.6 Thứ tự ưu tiên | Nạp base → layout → components → pages; không dùng `!important` | S0-3 |
| 3.7 Mô hình hộp | padding/border/margin của thẻ sản phẩm; giải thích `box-sizing` | S1-4 |
| 3.8 Hiển thị theo dòng/khối | `inline-block` cho badge; `flex` header; `grid` lưới sản phẩm | S1-4 |
| 3.9.1–3.9.2 Vị trí tĩnh, tương đối | Thẻ sản phẩm `position: relative` làm gốc cho badge | S1-4 |
| 3.9.3 Vị trí tuyệt đối | Badge "Độc bản" góc ảnh; cột tìm kiếm nổi trên bản đồ | S1-3 |
| 3.9.4 Vị trí cố định | Widget linh thú, nút "Lên đầu trang" | S3-1 |
| 3.9.5 Trôi | Ảnh chèn trong lịch sử gia đình `float: left`, chữ bao quanh | S2-5 |
| 3.9.6 Cao độ | `z-index`: header trên bản đồ, lightbox, linh thú | S2-5 |
| 3.10 CSS có điều kiện | `@media (min-width)` mobile-first; `@media print` nhãn QR; `@supports (backdrop-filter: blur())` cho header kính mờ, có phương án dự phòng | S3-2, S2-8 |
| 3.11.1 Dàn trang | Grid + Flex, `.container` max 1200px | S0-3 |
| 3.11.2 Giá trị màu | Biến màu men lam, đất nung; `rgba` cho lớp phủ | S0-3 |
| 3.11.3 Văn bản, phông | Playfair Display + Be Vietnam Pro, `line-height`, `letter-spacing` | S0-3 |
| 3.11.4 Nền | Ảnh nền hero showroom + `linear-gradient` phủ tối để chữ dễ đọc | S2-5 |
| 3.11.5 Viền | `border-radius`, viền men lam cho thẻ nổi bật | S1-4 |
| 3.11.6 Biến đổi 2D, 3D | 2D: `scale` khi hover thẻ; 3D: thẻ sản phẩm lật (`perspective`, `rotateY`) mặt sau hiện thông tin lô | S3-2 |
| 3.12 Cập nhật CSS | Biến CSS, `transition`, `@keyframes`, `aspect-ratio`, `clamp()`, `scroll-snap` | S3-2 |

### Chương 4 – JavaScript

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 4.1.1 Định kiểu không tường minh | `Number(input.value)` khi cộng số lượng phân bổ (tránh lỗi nối chuỗi "10"+"5") | S2-3 |
| 4.1.2 Biến, hàm | `const`/`let`; hàm `escapeHtml`, `debounce`, `formatVnd` | S1-3, S2-6 |
| 4.1.3 Mảng | `filter` ghim đang mở, `map` tạo marker, `sort` chào giá, `reduce` tổng phân bổ | S1-3, S2-3 |
| 4.1.4 Đối tượng, kế thừa | `class ApiClient` (get/post/patch có CSRF) và `class QuoteApi extends ApiClient` | S2-3 |
| 4.1.5 Xâu ký tự | Template string dựng popup; `toLocaleString('vi-VN')` định dạng tiền; `trim` | S1-3 |
| 4.2 Mô hình đối tượng tài liệu | Duyệt và sửa cây DOM trong mọi tệp JS | Mọi task |
| 4.3 Mô hình đối tượng trình duyệt | `window.location`, `history.replaceState` (giữ bộ lọc), `navigator.geolocation` (Chỉ đường), `setInterval`, `document.cookie` | S2-5, S2-6 |
| 4.4.1–4.4.3 Tham chiếu, thuộc tính, kiểu | `querySelector(All)`, `dataset.lat`, `classList.toggle('is-open')`, `style.width` | S0-3, S1-5 |
| 4.4.4 Xử lý sự kiện | `addEventListener` click/input/change/submit, ủy quyền sự kiện (event delegation), `preventDefault` | S1-8 |
| 4.4.5 Thêm, loại bỏ đối tượng | Clone `<template>` thêm mốc; xóa ảnh xem trước; chèn thẻ "Xem thêm" | S1-8, S2-6 |
| 4.4.6 Mở cửa sổ mới, tương tác giữa cửa sổ | `window.open` trang in nhãn QR; cửa sổ con báo về qua `window.opener.postMessage` | S2-8 |
| 4.4.7 Hộp thoại, in ấn | `confirm()` trước khi chốt/xóa; `window.print()` in nhãn QR | S2-3, S2-8 |
| 4.5 AJAX | `XMLHttpRequest` upload có tiến trình; `fetch` cho ghim, mốc, chào giá, gợi ý tìm kiếm | S1-5, S1-8 |
| 4.6 JSON | Mọi API trả JSON; `JSON.parse/stringify`; cột `options`, `hints`, `meta` kiểu JSON | S1-3, S3-1 |
| 4.7 Vấn đề của trình duyệt | Kiểm thử Chrome/Firefox/Safari; `input type="date"` hiển thị khác nhau; kiểm tra tính năng `'IntersectionObserver' in window` trước khi dùng | S3-2 |
| 4.8 Cập nhật JavaScript | ES module `import`/`export`, arrow function, `async/await` | Mọi task |

### Chương 5 – Thư viện mặt trước

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 5.1 Giới thiệu | Lý do chọn: CSS thuần cho phần trưng bày, Bootstrap + jQuery cho Admin, React cho widget | Mục 3 |
| 5.2.1–5.2.2 Bao hàm jQuery, cú pháp | `npm i jquery`, `window.$ = $` trong `admin.js`; `$(selector).action()` | S1-2 |
| 5.2.3–5.2.5 Thuộc tính, kiểu, thêm/xóa | `.data('id')`, `.val()`, `.addClass('table-success')`, `.append()` dòng nhật ký mới, `.remove()` | S1-2 |
| 5.2.6 Duyệt DOM | `$(this).closest('tr').find('.badge')` | S1-2 |
| 5.2.7 Sự kiện | `.on('click', '.js-approve', ...)` | S1-2 |
| 5.2.8 Hiệu ứng | `.fadeOut()` dòng đã duyệt, `.slideToggle()` chi tiết hồ sơ | S1-2 |
| 5.2.9 jQuery AJAX | `$.ajax({ method: 'PATCH', headers: { 'X-CSRF-TOKEN': ... } })` | S1-2 |
| 5.3.1–5.3.2 Bao hàm Bootstrap, hệ thống kiểu | `npm i bootstrap`, chỉ import trong `admin.js`/`admin.css`; lớp tiện ích `mt-3`, `text-muted` | S1-2 |
| 5.3.3 Hệ thống lưới | Dashboard `row` / `col-md-3` cho 4 thẻ số liệu | S3-3 |
| 5.3.4 Thành phần giao diện | navbar, card, table, badge, alert, pagination, form-control, modal | S1-2, S2-4 |
| 5.3.5 JavaScript API | `new bootstrap.Modal(el).show()`, `new bootstrap.Toast(el).show()` | S1-2 |
| 5.4.1–5.4.2 Thành phần React, cập nhật giao diện, sự kiện | Component `Mascot`, `useState`, `onClick` | S3-1 |
| 5.4.3 Buộc dữ liệu một chiều | `Mascot` truyền `question` xuống `QuestionCard` qua props | S3-1 |
| 5.4.4 Chuyển dữ liệu ngược lên bằng callback | `QuestionCard` gọi `onAnswer(index)` do cha truyền xuống | S3-1 |
| 5.4.5 JSX | Toàn bộ tệp `.jsx` trong `resources/js/mascot` | S3-1 |
| 5.4.6 Thiết lập môi trường React | Build bằng Vite + `@vitejs/plugin-react` (đúng khuyến nghị build sẵn thay vì Babel trên trình duyệt) | 11.2 |

### Chương 6 – Công nghệ web động

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 6.1.1 Tiếp nhận, phân tích yêu cầu | `Request`: tham số route, `query()`, `input()`, `file()` | Mọi task |
| 6.1.2 Xử lý nghiệp vụ, tạo đáp ứng | Controller → Service → trả view hoặc `response()->json()` | Mọi task |
| 6.1.3 Trạng thái làm việc | Phiên đăng nhập, flash message | S1-1 |
| 6.1.4 Lưu dữ liệu bền vững | MySQL + ảnh trong `storage/app/public` | S0-1, S1-5 |
| 6.1.5 Đảm bảo an ninh | Xem Chương 8 | S3-4 |
| 6.2.1 Tệp/trang PHP | `.php` (controller, service) và `.blade.php` (view) | Mọi task |
| 6.2.2 Kiểu, biến, hàm | Khai báo kiểu tham số `int $quoteId, ?User $actor`; helper `format_vnd()` trong `app/helpers.php` | S2-1 |
| 6.2.3 Phép toán, biểu thức | `total_price = unit_price * quantity_offered`; toán tử `??`, `?->` | S2-2 |
| 6.2.4 Cấu trúc điều khiển | `if`, `foreach`, `match ($status)` để đổi trạng thái ra nhãn tiếng Việt | S2-1 |
| 6.2.5 Xâu | `Str::slug`, `sprintf('BT-%d-%04d', ...)` sinh mã lô | S1-8 |
| 6.2.6 Mảng | Mảng `TRANSITIONS`, mảng quy tắc kiểm tra hợp lệ, mảng cấu hình cỡ ảnh | S2-1, S1-5 |
| 6.2.7 Lớp và đối tượng | `QuoteStateMachine`, `ImageService`, `QrService`, `ActivityLogger` | S1-5, S2-1 |
| 6.2.8 Giao diện (interface) | `ImageProcessor` do `ImageService` cài đặt, bind trong `AppServiceProvider` | S1-5 |
| 6.2.9 Không gian tên | `App\Services`, `App\Http\Controllers\Artisan`, `App\Exceptions` | Mọi task |
| 6.2.10 Xử lý ngoại lệ | Ném `InvalidQuoteTransition`; `try/catch` khi xử lý ảnh | S2-1, S1-5 |
| 6.3 Phát triển web với PHP | Script PHP thuần `tools/import_workshops.php`; so sánh `$_POST` với `$request->input()` | S3-3 |
| 6.4 Mẫu thiết kế MVC | Toàn bộ Laravel: Model – View (Blade) – Controller | Mọi task |
| 6.5 Giao diện cấu phần | Blade component (`x-product-card`) và partial `product-grid` trả về qua AJAX cho "Xem thêm" | S1-4, S2-6 |
| 6.6 Web API | `/api/v1/...` trả JSON cho bản đồ, linh thú, truy xuất | S1-3, S3-1 |

### Chương 7 – Thao tác cơ sở dữ liệu

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 7.1 Tổng quan | So sánh 3 cách vào CSDL dùng trong dự án: MySQLi, PDO, Eloquent | Mục 15 |
| 7.2.1–7.2.2 MySQLi: cài đặt, mở/đóng kết nối | `extension=mysqli` (bật sẵn trong XAMPP); `new mysqli(...)`, `set_charset`, `close()` | S3-3 |
| 7.2.3–7.2.4 Cập nhật, truy vấn | `INSERT` hộ mới; `SELECT` kiểm tra email trùng + `fetch_assoc()` | S3-3 |
| 7.2.5 Câu lệnh chuẩn bị trước | `prepare()` + `bind_param('sss', ...)` | S3-3 |
| 7.2.6 Giao tác | `begin_transaction()` / `commit()` / `rollback()` khi nhập CSV | S3-3 |
| 7.3.1–7.3.3 PDO: giao diện, cài đặt, kết nối | Laravel kết nối MySQL bằng PDO (`config/database.php`); `DB::connection()->getPdo()` | S3-3 |
| 7.3.4 Cập nhật | `UPDATE products SET view_count = view_count + 1 WHERE id = ?` trong `StatsRepository` | S2-6, S3-3 |
| 7.3.5–7.3.6 Truy vấn, câu lệnh chuẩn bị | 4 truy vấn thống kê bằng `prepare/execute/fetchAll` | S3-3 |
| 7.3.7 Giao tác | `DB::transaction` (bên dưới là `PDO::beginTransaction`) khi chốt chào giá, tạo đơn đăng ký hộ | S2-3, S1-1 |
| 7.4 Ánh xạ thực thể đối tượng | Eloquent (Active Record): 19 model | S0-1 |

### Chương 8 – Lưu trạng thái và an ninh

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 8.1.1 Cookie | Cookie "Ghi nhớ đăng nhập"; `vc_recent` (sản phẩm đã xem); `vc_mascot` (tiến độ linh thú); cấu hình `http_only`, `same_site=lax`, `secure` khi HTTPS | S1-1, S2-6, S3-1 |
| 8.1.2 Phiên | `SESSION_DRIVER=database`, hết hạn 60 phút, `regenerate()` khi đăng nhập, flash message | S1-1 |
| 8.2.1 Xử lý dữ liệu vào | 3 bước: bắt buộc → đúng định dạng/miền giá trị → làm sạch/chuẩn hóa (trim, viết hoa tên chủ hộ, chuẩn hóa số điện thoại trong `prepareForValidation`). Kiểm tra cả phía trình duyệt (HTML5, regex JS) và server (Form Request). Chống SQL injection bằng tham số hóa; chống XSS bằng `{{ }}` và `escapeHtml` | Mọi task |
| 8.2.2 Quản lý truy cập | Xác thực bằng form; quản lý phiên (hết hạn, đăng xuất hủy phiên); điều khiển truy cập theo vai trò (`role:`) và theo quyền sở hữu (403) | S1-1, S1-7 |
| 8.2.3 Đối phó tấn công | Xử lý lỗi: trang lỗi thân thiện, `APP_DEBUG=false`; ghi nhật ký: `activity_logs` + `storage/logs`; cảnh báo quản trị viên: thẻ đỏ trên dashboard; phản ứng: khóa tài khoản 15 phút, `throttle` | S1-1, S3-3 |
| 8.2.4 Mật mã học | Băm mật khẩu bcrypt (`Hash::make`, `password_hash` trong script); mã hóa địa chỉ/số điện thoại giao hàng (cast `encrypted`); HTTPS qua tunnel | S0-1, S1-1 |
| 8.2.5 Rủi ro an ninh (OWASP) | Injection, XSS, CSRF (`@csrf`, lỗi 419), kiểm soát truy cập hỏng (IDOR → 403), upload độc hại (kiểm MIME, encode lại ảnh, đổi tên UUID) | S3-4 |

### Chương 9 – Viết lại và định tuyến URL

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 9.1 Giới thiệu | URL thân thiện `/ho-san-xuat/lo-gom-co-ba-xoan` thay cho `?id=3` | Mục 9 |
| 9.2.1–9.2.2 Viết lại với mod\_rewrite | `public/.htaccess` của Laravel: `RewriteCond %{REQUEST_FILENAME} !-f` → `index.php` (front controller) | 11.2 |
| 9.2.3 Ví dụ thực tế | `RewriteRule ^qr/([A-Za-z0-9]{10})$ /truy-xuat/$1 [R=301,L]`; `Options -Indexes`; cache ảnh 30 ngày bằng `mod_expires` | S2-8, S3-4 |
| 9.3.1–9.3.2 Định tuyến, cài đặt đơn giản | `Route::view('/kham-pha', 'public.explore')` | S3-1 |
| 9.3.3 Định tuyến theo MVC | Route → controller, nhóm `prefix`/`middleware`/`name`, binding theo `slug` | Mọi task |
| 9.4 RESTful URL, REST API | `Route::resource` cho sản phẩm/lô/tin tức; `/api/v1` dùng đúng phương thức và mã trạng thái | S1-7, S1-3 |

### Chương 10 – Khung phát triển mặt sau (Laravel)

| Mục | Áp dụng trong vCraft | Task |
| --- | --- | --- |
| 10.2.1 Cấu trúc ứng dụng | Giữ đúng cây thư mục Mục 6.4; front controller `public/index.php` | S0 |
| 10.2.2 Tạo ứng dụng mới | `composer create-project laravel/laravel:^12.0 vcraft` | 11.2 |
| 10.2.3 Định tuyến | `routes/web.php`, `routes/api.php` | Mọi task |
| 10.2.4 Lớp điều khiển | `php artisan make:controller Artisan/ProductController --resource` | S1-7 |
| 10.2.5 Lớp mô hình | `php artisan make:model ProductionLot -m` | S0-1 |
| 10.2.6 Quan hệ giữa các mô hình | 1–1 User–Workshop; 1–N Workshop–Product; N–N Workshop–Category, Lot–MaterialBatch, QuoteRequest–Workshop | S0-1 |
| 10.2.7 Lớp giao diện | Blade `@extends`, `@section`, `@yield`, `@include`, `@foreach`, component | S0-3 |

## 14. Kiểm thử và checklist trước demo (`docs/07-kiem-thu.md`)

Kiểm thử thủ công theo ca là đủ cho mức cơ bản. Người kiểm thử **khác** người viết code. Chạy toàn bộ sau mỗi sprint và lần cuối ngày 16/12 trên máy demo, sau `php artisan migrate:fresh --seed`.

### 14.1. Ca kiểm thử chính (mỗi ID yêu cầu ít nhất 1 ca)

| Mã ca | ID | Bước thực hiện | Kết quả mong đợi | Đạt? |
| --- | --- | --- | --- | --- |
| TC01 | B06 | Chưa đăng nhập, mở trang chủ, showroom, sản phẩm, truy xuất | Xem được hết; bấm "Yêu cầu báo giá" bị chuyển tới đăng nhập |  |
| TC02 | A08, C01 | Đăng ký hộ mới → thử đăng nhập → Admin duyệt → đăng nhập lại | Lần 1 báo "chờ duyệt"; sau duyệt vào được `/xuong` |  |
| TC03 | C01 | Admin từ chối 1 hộ không nhập lý do | Báo lỗi bắt buộc lý do |  |
| TC04 | C01 | Admin khóa tài khoản đang đăng nhập ở trình duyệt khác | Trình duyệt kia bị đăng xuất ở lần bấm kế tiếp |  |
| TC05 | A01, A07 | Nghệ nhân sửa lịch sử, click bản đồ chọn tọa độ, tắt "mở cửa" | Ghim trên trang chủ đổi vị trí và chuyển xám |  |
| TC06 | A01, T07, T08 | Upload 10 ảnh điện thoại (mỗi ảnh 4–8 MB) cùng lúc | Thấy thanh tiến trình; mỗi ảnh có 3 tệp, thumb < 60 KB |  |
| TC07 | T08 | Upload tệp `.exe` đổi tên thành `.jpg` | Bị từ chối, lỗi 422 tiếng Việt |  |
| TC08 | A01 | Tải chứng nhận PDF | Showroom hiển thị PDF trong khung `object` |  |
| TC09 | A05, A06, T01 | Tạo lô nguyên liệu, tạo lô sản xuất gắn nguyên liệu, thêm 6 mốc có ảnh | Không tải lại trang; mốc xếp đúng thứ tự ngày |  |
| TC10 | T01 | Thêm mốc có ngày sớm hơn mốc trước | Lỗi 422 hiện dưới ô ngày |  |
| TC11 | C04 | Bật công khai lô mới có 2 mốc | Bị chặn, hiện danh sách còn thiếu |  |
| TC12 | A02, T02 | Đăng 3 sản phẩm cùng 1 lô | Cả 3 trang sản phẩm hiện cùng một QR |  |
| TC13 | B07, T02 | Quét QR bằng điện thoại qua tunnel | Mở landing có đủ mốc, ảnh, nguyên liệu; hiển thị tốt trên màn nhỏ |  |
| TC14 | 8.2.2 | Nghệ nhân Bà Xoan mở URL sửa sản phẩm của Ông Lý | 403, có dòng `forbidden_access` trong nhật ký |  |
| TC15 | B03, T03 | Người mua tạo yêu cầu chung "Quà tặng in logo" 5.000 cốc → Gửi | Trạng thái Sent; các hộ có danh mục này thấy trong hộp thư, hộ khác không thấy |  |
| TC16 | T04 | Sau khi gửi, người mua gọi PUT sửa yêu cầu bằng Thunder Client | Bị từ chối |  |
| TC17 | A03 | 3 hộ chào giá cho yêu cầu 5.000 cốc: Ông Lý nhận 3.000, 2 hộ còn lại mỗi hộ nhận 2.000 (giá và ngày khác nhau) | Trạng thái Bidding; bảng so sánh tự hiện chào giá mới trong 15 giây |  |
| TC18 | G06, B05 | Phân bổ 3.000 cho Ông Lý + 2.000 cho 1 hộ khác (mỗi phần ≤ số lượng hộ đó chào), bấm Chốt | 2 chào giá accepted, 1 rejected; trạng thái Accepted |  |
| TC19 | T04 | Phân bổ tổng 4.000 | Nút Chốt bị khóa; gọi API thẳng thì 422 |  |
| TC20 | T04 | Mở 2 tab, cùng bấm Chốt | 1 tab thành công, tab kia nhận 409 |  |
| TC21 | T04 | Hộ sửa chào giá sau khi đã chốt | 409 "Yêu cầu đã chốt" |  |
| TC22 | T03 | 2 hộ được chọn lần lượt xác nhận + chọn lô; người mua xác nhận đã nhận | In Production sau hộ thứ 2; Delivered; dòng thời gian trạng thái đủ 6 mốc |  |
| TC23 | B04 | Từ showroom Bà Xoan bấm "Đặt hàng trực tiếp" | Chỉ Bà Xoan nhận được yêu cầu |  |
| TC24 | C05 | Admin mời thêm 1 hộ vào yêu cầu đang Bidding | Hộ đó thấy yêu cầu và chào giá được |  |
| TC25 | C02, C03 | Admin đăng tin "Lịch cắt điện" và tin "Xúc tiến" nổi bật | Tin hiện đúng chuyên mục; tin nổi bật lên trang chủ |  |
| TC26 | B02, B10, B13 | Trang chủ: click đường bao làng, bật lọc "đang mở", click ghim | Bay tới ghim; chỉ còn ghim xanh; popup mở showroom |  |
| TC27 | B01, B08, T09 | Lọc "Bình lọ" + "Xem thêm" 3 lần (seed ≥ 100 sản phẩm Bình lọ); thêm lọc giá; tìm "men lam" | Đúng kết quả; F5 giữ bộ lọc; gợi ý hiện sau khi ngừng gõ |  |
| TC28 | B11 | Chơi linh thú 3 câu, xin 2 gợi ý, tải lại trang | Nhớ tiến độ và điểm |  |
| TC29 | 8.2.3 | Đăng nhập sai 5 lần | Khóa 15 phút; dashboard Admin tăng số đăng nhập sai |  |
| TC30 | 7.2 | Chạy `php tools/import_workshops.php tools/data/workshops.csv` với 1 dòng lỗi | Không hộ nào được thêm (rollback) |  |

### 14.2. Checklist bảo mật (S3-4)

- [ ] `APP_DEBUG=false`, `APP_ENV=production` trên máy demo; lỗi 500 hiện trang thân thiện, không lộ đường dẫn tệp.
- [ ] Mọi form có `@csrf`; xóa token thủ công thì nhận 419.
- [ ] Tìm trong code không còn `{!!` nào in dữ liệu người dùng; nhập `<script>alert(1)</script>` vào tên sản phẩm thì hiển thị nguyên văn.
- [ ] Tìm trong code không có `DB::raw`/`whereRaw` nối chuỗi với dữ liệu người dùng; nhập `' OR 1=1 --` vào ô tìm kiếm không gây lỗi.
- [ ] Mọi route `/xuong/...` kiểm tra quyền sở hữu (TC14 lặp lại cho sản phẩm, lô, mốc, chào giá, bài viết).
- [ ] `public/.htaccess` có `Options -Indexes`; mở `http://vcraft.test/storage/uploads/` không liệt kê thư mục.
- [ ] `.env` không nằm trong Git; mở `http://vcraft.test/.env` không tải được.
- [ ] Cột `delivery_address` trong phpMyAdmin là chuỗi đã mã hóa; mật khẩu là chuỗi `$2y$...`.
- [ ] Cookie phiên có cờ `HttpOnly`, `SameSite=Lax` (xem DevTools → Application → Cookies).

### 14.3. Checklist hiệu năng và ảnh

- [ ] Trang `/san-pham` với 300 sản phẩm: ≤ 5 truy vấn SQL, tổng dung lượng ảnh trang đầu < 2 MB (xem tab Network).
- [ ] Không ảnh nào trên trang danh sách lớn hơn bản thumb 400px.
- [ ] Đã chạy `npm run build` (không dùng dev server khi demo).
- [ ] Chạy Lighthouse (DevTools) trang chủ và landing truy xuất chế độ Mobile, ghi điểm Performance vào `docs/07` để trả lời khi được hỏi.

### 14.4. Checklist giao diện và trình duyệt

- [ ] Mọi trang ở 375px, 768px, 1440px không có thanh cuộn ngang.
- [ ] Chrome, Firefox, Edge trên máy tính + Chrome/Safari trên điện thoại.
- [ ] Không có Bootstrap, jQuery trong mã nguồn trang công khai (xem tab Network).
- [ ] Mọi ảnh có `alt`; có thể dùng phím Tab đi qua menu và form.
- [ ] Trang in nhãn QR in thử ra PDF đúng 12 nhãn/trang A4.

### 14.5. Checklist ngày demo

- [ ] Máy demo đã `git pull` bản đóng băng, `composer install`, `npm run build`, `php artisan migrate:fresh --seed`, `php artisan optimize:clear`.
- [ ] Trước giờ thi 30 phút: bật XAMPP, mở tunnel, đổi `APP_URL`, quét thử QR bằng 2 điện thoại.
- [ ] Mở sẵn 4 cửa sổ trình duyệt (hoặc 4 profile): Khách, Người mua, Bà Xoan / Ông Lý, Admin.
- [ ] Giấy in sẵn 1 tờ nhãn QR lô của Bà Xoan để giảng viên tự quét.
- [ ] Video dự phòng (3–4 phút) toàn luồng, lưu trên máy + điện thoại.
- [ ] Sạc đầy laptop, mang cáp HDMI/USB-C, điện thoại phát Wi-Fi dự phòng.

## 15. Kịch bản demo vấn đáp

Demo khoảng **13 phút**, kể một câu chuyện liền mạch: *khách du lịch khám phá làng → nghệ nhân ghi nhật ký lô gốm → Trường ĐH Công nghệ đặt 5.000 cốc → nhiều hộ cùng làm → quét QR truy xuất*. Đề không yêu cầu slide, nên mọi thứ nói trên sản phẩm thật.

### 15.1. Trình tự

| Phút | Người | Thao tác | Yêu cầu chứng minh |
| --- | --- | --- | --- |
| 0:00 | TV1 | Giới thiệu 3 câu: nghề gốm Bát Tràng, 3 vai trò, công nghệ (Laravel + CSS thuần) | G02, G04 |
| 0:30 | TV2 | Trang chủ (chưa đăng nhập): bản đồ làng, click đường bao làng, lọc "đang mở cửa", click ghim Bà Xoan → popup | B02, B06, B09, B10, B13, T05 |
| 1:30 | TV2 | Showroom Bà Xoan: câu chuyện, ảnh xưởng, video, chứng nhận PDF, sản phẩm độc bản; so sánh nhanh với showroom Ông Lý (hướng hiện đại) | G05, A01, B12, T06 |
| 2:30 | TV2 | Danh mục 300 sản phẩm: lọc, "Xem thêm", tìm "men lam"; mở DevTools Network chỉ ảnh thumb nhẹ | B01, B08, T09 |
| 3:30 | TV2 | Linh thú: trả lời 1 câu, xin gợi ý; thu nhỏ cửa sổ cho xem responsive | B11 |
| 4:30 | TV3 | Đăng nhập Bà Xoan: tạo lô nguyên liệu "Đất sét trắng", tạo lô "Bình men lam tháng 12", thêm 2 mốc có upload 5 ảnh điện thoại (thanh tiến trình), mở thư mục chỉ 3 cỡ ảnh | A05, A06, T01, T07, T08 |
| 6:30 | TV3 | Thử bật công khai khi thiếu mốc → bị chặn; dùng lô có sẵn đủ mốc → In nhãn QR → **giảng viên dùng điện thoại quét** | C04, T02, B07 |
| 8:00 | TV1 | Người mua (Trường ĐH Công nghệ) tạo yêu cầu 5.000 cốc in logo → Gửi; chỉ hộ phù hợp nhận được | B03, T03 |
| 9:00 | TV1 | Ông Lý và 1 hộ khác chào giá (kèm lời chào "giao sớm 1 tuần"); bảng so sánh tự cập nhật | A03, B05 |
| 10:00 | TV1 | Phân bổ 3.000 + 2.000 → Chốt; thử bấm Chốt ở tab thứ 2 → 409; thử sửa chào giá → bị khóa | G06, T04 |
| 11:00 | TV1 | Hộ xác nhận + chọn lô → In Production → người mua xác nhận → Delivered; dòng thời gian trạng thái | T03 |
| 11:45 | TV1 | Admin: duyệt hộ mới (jQuery, không tải lại trang), đăng tin lịch cắt điện, mời thêm hộ, dashboard + nhật ký | C01–C06, A08 |
| 13:00 | Cả nhóm | Nhận câu hỏi | – |

Mẹo: dùng dữ liệu seed có sẵn cho các bước tốn thời gian (lô đủ mốc, yêu cầu đang Bidding) và chỉ thao tác trực tiếp 1–2 bước để chứng minh là thật. Tập ít nhất 2 lần có bấm giờ.

### 15.2. Câu hỏi có thể gặp và ý trả lời

| Câu hỏi | Ý trả lời | Mở tệp/màn hình |
| --- | --- | --- |
| "Khóa bản ghi" của em làm thế nào? | Giao tác + `SELECT … FOR UPDATE` qua `lockForUpdate()`; kiểm tra trạng thái sau khi khóa; chuyển không hợp lệ trả 409 | `QuoteStateMachine.php`, demo 2 tab |
| Vì sao không chỉ ẩn nút trên giao diện? | Kiểm tra phía trình duyệt chỉ để tiện dụng; kẻ xấu gọi thẳng HTTP được, nên server phải chặn (GT 8.2.1) | Thunder Client |
| Ảnh được tối ưu ra sao? | Resize 3 cỡ, JPEG 80, xoá ảnh gốc, danh sách dùng thumb + lazy load; số liệu trước/sau | `ImageService.php`, thư mục uploads |
| QR chứa gì, sản phẩm cùng lô sao dùng chung? | QR chứa URL ngắn `/qr/{token}` của lô; sản phẩm có khóa ngoại `production_lot_id`; Apache viết lại 301 | `.htaccess`, `QrService.php` |
| Vì sao token ngẫu nhiên mà không dùng id? | Tránh đoán/dò URL lô khác (IDOR), URL ngắn dễ quét | bảng `production_lots` |
| "Hộ phù hợp" được chọn thế nào? | Hộ `active` có danh mục sản xuất trùng danh mục yêu cầu (bảng N–N `category_workshop`); Admin mời thêm được | S2-1 |
| Vì sao dùng Bootstrap ở Admin dù thầy cấm? | Thầy yêu cầu phần trưng bày phải tự thiết kế; khu nội bộ ưu tiên nhanh, đồng thời áp dụng Mục 5.3. Trang công khai không tải Bootstrap | tab Network |
| MySQLi, PDO và Eloquent khác nhau gì? Em dùng ở đâu? | MySQLi: chỉ MySQL, dùng ở script nhập hộ; PDO: nhiều CSDL, dùng ở thống kê; Eloquent: ORM trên PDO, dùng cho nghiệp vụ | `tools/import_workshops.php`, `StatsRepository.php` |
| Chống XSS, SQL injection, CSRF thế nào? | `{{ }}` escape, `escapeHtml` JS; tham số hóa truy vấn; `@csrf` + header X-CSRF-TOKEN, lỗi 419 | demo nhập `<script>` |
| Cookie và phiên dùng ở đâu? | Phiên lưu đăng nhập (bảng `sessions`); cookie: ghi nhớ đăng nhập, sản phẩm đã xem, tiến độ linh thú | DevTools → Application |
| React dùng ở đâu, dữ liệu chảy thế nào? | Widget linh thú; props từ trên xuống, callback `onAnswer` đi ngược lên | `resources/js/mascot` |
| Nếu có 10.000 sản phẩm thì sao? | Đã có phân trang, chỉ mục, eager loading; hướng tiếp: cache, CDN cho ảnh | migration products |
| Hướng phát triển? | VR 360 cho từng xưởng, thanh toán, thông báo email khi có chào giá, ứng dụng di động | – |
| Vai trò AI trong nhóm? | AI sinh code theo tài liệu nhóm viết; nhóm thiết kế, review, kiểm thử và hiểu từng dòng; mô tả PR ghi rõ | `docs/`, lịch sử PR |

Trước ngày thi, mỗi thành viên tự trả lời được **mọi** câu trong bảng, không chỉ câu thuộc phần mình: giảng viên thường hỏi chéo.

## 16. Rủi ro, mẹo vibe code và prompt dự phòng

### 16.1. Rủi ro và cách xử lý

| Rủi ro | Dấu hiệu | Cách xử lý |
| --- | --- | --- |
| AI tự thêm Tailwind/Bootstrap/gói lạ | `package.json` hoặc `composer.json` đổi trong PR | Người review từ chối PR; nhắc lại mục CẤM của `AGENTS.md` trong prompt |
| AI tự đổi tên cột/route khác tài liệu | Lỗi "Unknown column", "Route not defined" | Đính kèm đúng `docs/03`, `docs/05`; câu "không tự đoán tên" |
| Xung đột Git khi 3 người cùng sửa `routes/web.php` | Merge conflict | Chia `routes/web.php` thành `routes/public.php`, `routes/artisan.php`, `routes/buyer.php`, `routes/admin.php` và `require` trong `web.php` ngay từ S0 |
| Luồng báo giá làm chậm, kéo trễ cả nhóm | Ngày 11/12 chưa tới Accepted | TV3 hỗ trợ phần giao diện so sánh; cắt tự làm mới 15s (bấm nút Tải lại thay thế) |
| GD không đọc được ảnh HEIC từ iPhone | Upload báo lỗi định dạng | Chỉ nhận jpeg/png/webp, thông báo rõ; iPhone chỉnh Camera → "Tương thích nhất" |
| Phòng thi không có mạng | Tunnel không chạy, tile bản đồ không tải | Điện thoại phát Wi-Fi; video dự phòng; chụp sẵn màn hình bản đồ |
| Thành viên không giải thích được code AI viết | Không trả lời được review | Quy tắc DoD: không hiểu thì không merge; mỗi tối 1 người trình bày code mình 5 phút |
| Hết thời gian | Sau 13/12 còn nhiều task | Ưu tiên theo thứ tự: T01–T05, A01–A03, A08, B01–B07, C01–C02 (bắt buộc của đề) → ý của GV → phần giáo trình → linh thú |

### 16.2. Mẹo vibe code hiệu quả

1. **Nhỏ và tuần tự**: migration → model → route → controller → view → JS → CSS. Mỗi bước chạy thử rồi mới sang bước sau.
2. **Cho AI xem kết quả thật**: dán nguyên thông báo lỗi, dòng log trong `storage/logs/laravel.log`, ảnh chụp giao diện.
3. **Commit trước khi cho AI sửa lớn**, để có thể `git restore .` khi AI làm hỏng.
4. **Giao diện: mô tả bằng từ ngữ và ảnh wireframe**, kèm token màu; yêu cầu AI chỉ dùng biến trong `base.css`.
5. **Hỏi "vì sao"**: sau mỗi đoạn code quan trọng, hỏi AI đoạn này tương ứng mục nào trong giáo trình, ghi vào mô tả PR.
6. **Đừng để AI tự sinh dữ liệu làng nghề**: nội dung lịch sử phải lấy từ `docs/08` đã tra cứu có nguồn, tránh bịa sai khi giảng viên hỏi.
7. **Mỗi task một hội thoại mới**; hội thoại dài để AI quên luật.

### 16.3. Prompt dự phòng

**Sửa lỗi**

```markdown
Đọc AGENTS.md. Khi tôi <thao tác cụ thể> tại <URL> bằng tài khoản <email>, lỗi sau xuất hiện:
<dán nguyên thông báo lỗi + 20 dòng cuối storage/logs/laravel.log hoặc Console>
Kết quả mong đợi: <...>. Hãy tìm nguyên nhân gốc trước, giải thích, rồi đề xuất sửa ít dòng nhất.
Không sửa tệp ngoài phạm vi lỗi.
```

**Giải thích code để ôn vấn đáp**

```markdown
Giải thích tệp <đường dẫn> cho sinh viên năm 3: mỗi khối code làm gì, luồng dữ liệu đi từ đâu tới đâu,
ứng với mục nào của giáo trình (danh sách mục trong docs/ hoặc Mục 13 tài liệu hướng dẫn).
Sau đó đặt 5 câu hỏi vấn đáp khó về tệp này và gợi ý câu trả lời.
```

**Review trước khi merge**

```markdown
Đọc AGENTS.md, docs/03, docs/05. Review diff của nhánh hiện tại so với main theo danh sách:
(1) đúng tên bảng/cột/route trong tài liệu, (2) có Form Request + kiểm tra quyền sở hữu,
(3) không {!! !!} với dữ liệu người dùng, không SQL nối chuỗi, (4) danh sách có with() và paginate(),
(5) không thêm gói mới, (6) CSS chỉ dùng biến trong base.css. Liệt kê vấn đề theo mức nghiêm trọng, chưa sửa.
```

**Sinh dữ liệu mẫu từ nội dung có sẵn**

```markdown
Đọc AGENTS.md, docs/03 (mục 7.6) và docs/08-noi-dung-mau.md. Viết WorkshopSeeder và LotSeeder dùng
ĐÚNG nội dung trong docs/08 cho 2 hộ chính (không tự bịa thêm sự kiện lịch sử). Ảnh lấy từ
database/seeders/images/<tên tệp>, đưa qua ImageService để sinh 3 cỡ. 8 hộ phụ và 300 sản phẩm
dùng factory với tên sản phẩm gốm tiếng Việt hợp lý, tọa độ nằm trong đường bao làng.
```

**Kiểm tra độ phủ yêu cầu (chạy cuối Sprint 3)**

```markdown
Đọc docs/01-yeu-cau.md và toàn bộ routes/, app/, resources/views/. Với từng ID yêu cầu, chỉ ra tệp/route
đáp ứng nó, hoặc ghi "CHƯA CÓ". Sau đó làm tương tự với bảng áp dụng giáo trình. Không sửa code.
```
