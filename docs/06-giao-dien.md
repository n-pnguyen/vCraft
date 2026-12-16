# Bản nháp thiết kế giao diện S0-3

Bản nháp theo Mục 10 của tài liệu hướng dẫn; gồm chín ảnh wireframe để nhóm duyệt trước khi đưa vào nhánh tài liệu.

## Ý tưởng trải nghiệm: làng → hộ → câu chuyện và sản phẩm (G05, B01, B02, B09, B10, B12, B13)

- Trang chủ đặt bản đồ ở cấp làng Bát Tràng: hiển thị đường bao làng và vị trí làng. Khi khách nhấn vào làng, bản đồ phóng đến các ghim hộ sản xuất; đây là các vị trí xưởng trên bản đồ, không phải mô hình VR hay cảnh 3D bên trong nhà (X01).
- Ghim thể hiện trạng thái mở cửa; khách có thể lọc hộ đang đón khách. Nhấn ghim mở popup gồm ảnh nhỏ, tên hộ, trạng thái, giờ mở cửa và nút vào showroom.
- Showroom là không gian riêng của từng hộ, gồm giới thiệu và lịch sử, ảnh xưởng, sản phẩm có giá, câu chuyện, lô sản xuất, chứng nhận, trải nghiệm và đường đi. Khách khám phá công khai; muốn đặt hàng hoặc yêu cầu báo giá thì đăng nhập/đăng ký (B06).
- Hai hộ chính có hướng đi khác nhau theo Mục 1.2: **Lò gốm cổ Bà Xoan** thiên về truyền thống, men lam vẽ tay, sản phẩm độc bản và trải nghiệm vuốt gốm; **Xưởng gốm Ông Lý** thiên về hiện đại, quà tặng in logo và đơn sỉ lớn. Cả hai đều có showroom, sản phẩm và câu chuyện riêng (B12).
- Ngoài hai hộ chính, dữ liệu mẫu dự kiến có thêm các hộ phụ để bản đồ nhiều ghim và hỗ trợ báo giá; nội dung lịch sử và ảnh sử dụng cần có nguồn, không lấy nội dung minh họa do AI tự tạo làm sự thật.
- Khách chọn sản phẩm để xem giá và chi tiết; đặt trực tiếp với một hộ hoặc gửi yêu cầu báo giá theo luồng đã thiết kế. Chưa có thanh toán trực tuyến (B03–B05, X02).

## Mục khám phá cùng linh thú (B11, S3-1)

- Thêm mục **Khám phá cùng linh thú** trên menu chính, mở trang khám phá riêng (`/kham-pha` theo hướng dẫn). Khách không cần đăng nhập để tham gia.
- Trang có phần giới thiệu nhân vật và nút bắt đầu; khi chơi hiển thị câu hỏi về làng gốm, bốn lựa chọn, gợi ý theo từng cấp, giải thích đáp án, điểm và tiến độ. Lưu tiến độ theo phương án trong hướng dẫn.
- Sảnh `/kham-pha` có ảnh gốm, nút bắt đầu hoặc tiếp tục, điểm cao nhất và Top 10 trên thiết bị. Màn chơi có đường về sảnh, điểm, đồng hồ và trợ giúp cạnh Bé Bình Gốm. Trên điện thoại, nút chơi đứng trước bảng điểm và đáp án xếp một cột.
- B11 cho 30 giây mỗi câu. Khi trả lời hoặc hết giờ, người chơi xem đáp án và lời giải trước khi chuyển câu. Nhạc nền và âm báo có công tắc riêng. Top 10 lưu trên trình duyệt cho cả khách, xếp theo tỷ lệ đúng, sau đó theo lượt hoàn thành sớm hơn.
- Hướng dẫn cũng mô tả widget nổi ở góc phải và trang khám phá riêng. Ghi nhận mong muốn có mục riêng; widget nổi vẫn là yêu cầu của tài liệu cho đến khi nhóm thống nhất thay đổi.
- React chỉ dùng cho phần linh thú trong `resources/js/mascot/`; phần còn lại tuân thủ Blade, CSS và JavaScript thuần.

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
| `pages/*.css` | Riêng từng trang: home (gồm bản đồ), showroom, catalog, product, trace, quote, workspace |
| `print.css` | `@media print` cho trang in nhãn QR và trang truy xuất |
| `admin.css` | Chỉ vài dòng chỉnh thêm cho Bootstrap trong khu Admin |

### Nạp CSS và JavaScript riêng từng trang

Trong Blade kế thừa `layouts.public`, dùng `@push('styles')` kết hợp `@vite('resources/css/pages/<ten-trang>.css')` cho CSS trang và `@push('scripts')` kết hợp `@vite('resources/js/pages/<ten-trang>.js')` cho JavaScript trang (trang Admin: `resources/js/admin/<ten-trang>.js`). Layout xuất hai stack tại `<head>` và cuối `<body>`.

Theo D19, `vite.config.js` tự lấy mọi tệp trong `resources/css/pages/`, `resources/js/pages/`, `resources/js/admin/` làm entry (chỉ quét một cấp: tệp trong thư mục con như `resources/js/pages/lot-form/` là module được import, không thành entry), nên **không sửa `vite.config.js` khi thêm trang** (thêm tệp mới khi đang chạy `npm run dev` thì tắt và chạy lại). Module JS dùng chung (ví dụ `upload.js`) đặt ngoài `pages/` và được `import`, không thành entry. `app.js` chỉ chứa thứ cần trên mọi trang (menu, nút sáng/tối). Muốn đổi `vite.config.js` thì làm PR riêng chỉ sửa tệp đó.

### 10.3. Sitemap

```markdown
Công khai: Trang chủ (bản đồ) ─ Bản đồ ─ Hộ sản xuất ─ Showroom hộ ─ Sản phẩm ─ Danh mục
           ─ Chi tiết sản phẩm ─ Truy xuất lô ─ Nguyên liệu ─ Tin tức ─ Câu chuyện
           ─ Tìm kiếm ─ Khám phá (linh thú) ─ Đăng nhập / Đăng ký ─ Đăng ký hộ
Tài khoản (N5): Thông tin tài khoản ─ Đổi mật khẩu ─ Khu theo vai trò ─ Đăng xuất
Nghệ nhân (/xuong): Tổng quan ─ Hồ sơ ─ Ảnh xưởng ─ Chứng nhận ─ Sản phẩm ─ Lô sản xuất
           (+ mốc, in QR) ─ Nguyên liệu ─ Bài viết ─ Báo giá ─ Đơn đang làm
Người mua (/tai-khoan): Yêu cầu của tôi ─ Tạo yêu cầu ─ Chi tiết + so sánh chào giá
Admin (/quan-tri): Dashboard ─ Duyệt hộ ─ Người dùng ─ Tin tức ─ Danh mục ─ Báo giá
           ─ Kiểm duyệt nội dung ─ Nhật ký ─ Câu hỏi linh thú
```

### 10.4. Mô tả các trang chính (wireframe bằng chữ)

#### Giao diện công khai và cài đặt (T06, A08, N5)

- Trang chủ mở bằng ảnh gốm tĩnh, hai liên kết đến bản đồ và câu chuyện làng. Thanh điều hướng và trang chủ không đặt ô tìm kiếm riêng. Bản đồ giữ bộ lọc xưởng mở cửa, danh sách thu gọn và nút về vị trí ban đầu.
- Khung `<x-auth-shell>` dùng chung cho đăng nhập và đăng ký. Khách chọn người mua hoặc hộ sản xuất, có thể hiện hoặc ẩn mật khẩu và kiểm tra nhập lại. Từ 960px, ảnh minh họa nằm bên trái biểu mẫu.
- Tại `/tai-khoan/thong-tin`, menu bên trái chuyển lên trên khi màn hình hẹp hơn 800px. Ô tìm trong cài đặt lọc theo tên và từ khóa không dấu. Hồ sơ cho phép sửa tên, số điện thoại. Mục bảo mật hiển thị khi có route `account.password.update`.
- Giao diện cho chọn sáng, tối hoặc theo hệ thống và ba cỡ chữ. Cài đặt chung bật hoặc tắt chuyển động, hiệu ứng theo chuột và khôi phục mặc định. Các lựa chọn lưu vào `localStorage` với khóa `vcraft.preferences.v1`, dùng chung trên trình duyệt này. Nếu trình duyệt chặn lưu, thay đổi chỉ áp dụng trên trang hiện tại.
- Canvas vẽ hoa sen và sóng nước phía sau nội dung. Vệt men và vòng sóng chỉ chạy khi cả hai công tắc bật, thiết bị có chuột chính xác hỗ trợ rê, màn hình từ 800px và hệ điều hành cho phép chuyển động. Ảnh, banner, ô nhập và bản đồ không kích hoạt vệt men. Khi giảm chuyển động, nền giữ hoa văn tĩnh.


Header công khai (N4, N5, B06): khách thấy một liên kết **Đăng nhập / Đăng ký** dẫn tới trang đăng nhập có liên kết đăng ký. Người đã đăng nhập thấy nút tên tài khoản; menu hiển thị tên, vai trò, lối vào theo vai trò, **Thông tin tài khoản** và **Đăng xuất**. Nút có `aria-expanded`; Enter mở menu, Escape hoặc nhấn ra ngoài đóng menu. Form đăng xuất dùng POST và `@csrf`. Trang `/tai-khoan/thong-tin` cho các vai trò đăng nhập xem email và cập nhật tên, số điện thoại.Showroom (G05, B01, B04) có liên kết neo đến sản phẩm, bài viết và lô sản xuất. Mỗi mục có 24 bản ghi mỗi trang, giữ vị trí của các mục còn lại. Nút đặt hàng truyền slug hộ qua `?ho=`. Khách được chuyển qua đăng nhập trước khi tạo yêu cầu.

Header công khai (N4, N5, B06): khách thấy một liên kết **Đăng nhập / Đăng ký** dẫn tới trang đăng nhập có liên kết đăng ký. Người đã đăng nhập thấy nút tên tài khoản; menu hiển thị tên, vai trò, lối vào theo vai trò, **Thông tin tài khoản** và **Đăng xuất**. Người mua thấy liên kết **Yêu cầu báo giá của tôi**. Nút có `aria-expanded`; Enter mở menu, Escape hoặc nhấn ra ngoài đóng menu. Form đăng xuất dùng POST và `@csrf`. Trang `/tai-khoan/thong-tin` cho các vai trò đăng nhập xem email, cập nhật tên và số điện thoại, đồng thời đổi mật khẩu bằng mật khẩu hiện tại, mật khẩu mới và xác nhận mật khẩu mới.


| Trang | Bố cục từ trên xuống | Kỹ thuật CSS/JS nổi bật |
| --- | --- | --- |
| **Trang chủ** `/` | (1) Header trong suốt đè lên bản đồ. (2) Bản đồ cao 80vh: đường bao làng, ghim hộ; cột nổi bên trái 360px: ô tìm kiếm 2 chế độ (Sản phẩm / Hộ), bộ lọc "Đang mở cửa", danh sách hộ rút gọn. (3) "Câu chuyện làng Bát Tràng" – ảnh trái, chữ phải. (4) "Ông tổ nghề" – trích dẫn lớn `blockquote`. (5) "Hai xưởng tiêu biểu" – 2 thẻ lớn ảnh nền. (6) Lưới 8 sản phẩm nổi bật. (7) 3 tin tức. (8) Footer. Linh thú nổi góc phải dưới. | `position: absolute` cho cột nổi, `position: fixed` cho linh thú, Leaflet, `fetch` ghim, gợi ý tìm kiếm AJAX có trễ 300ms |
| **Showroom hộ** `/ho-san-xuat/{slug}` | Ảnh bìa toàn chiều ngang + tên hộ + nhãn "Đang mở cửa". Thanh tab neo: Câu chuyện · Xưởng · Sản phẩm · Lô sản xuất · Chứng nhận · Trải nghiệm · Đường đi. Lịch sử gia đình có ảnh `float` và chữ cái đầu to. Lưới ảnh xưởng bấm phóng to (lightbox tự viết). Video `iframe` YouTube, âm thanh `audio` lời kể nghệ nhân. Chứng nhận PDF hiển thị bằng `object`. Bản đồ nhỏ + nút "Chỉ đường" (geolocation). Nút "Đặt hàng trực tiếp với hộ này" (B04). | `position: sticky` thanh tab, `float` + `::first-letter`, CSS Grid, `transform: scale` khi hover |
| **Danh mục sản phẩm** `/san-pham` | Cột trái bộ lọc (danh mục `radio`, hộ `select`, giá từ–đến `number`, chỉ độc bản `checkbox`); phải lưới thẻ ảnh 4 cột (2 cột trên điện thoại). Nút "Xem thêm" tải thêm 24 sản phẩm. | `grid-template-columns: repeat(auto-fill, minmax(220px, 1fr))`, ảnh `loading="lazy"`, AJAX mẩu HTML |
| **Chi tiết sản phẩm** `/san-pham/{slug}` | Trái: ảnh lớn + dãy ảnh nhỏ đổi ảnh khi click. Phải: tên, giá, nhãn Độc bản, `dl` thông số (kích thước, men, lô), thẻ hộ, QR của lô công khai + "Xem hành trình lô hàng", nút "Yêu cầu báo giá số lượng lớn". Dưới: tối đa 24 sản phẩm công khai cùng lô. Sản phẩm chỉ hiện khi published, chưa bị Admin ẩn và hộ active (D12); nếu không thì 404. | `srcset` 3 cỡ ảnh, đổi `src` bằng JS; ảnh có alt và `loading="lazy"` |
| **Landing truy xuất** `/truy-xuat/{token}` | Tối ưu điện thoại (người quét QR). Ảnh bìa lô + mã lô + hộ. Dòng thời gian dọc: mỗi mốc = chấm tròn, ngày, công đoạn, mô tả, ảnh trượt ngang. Khối "Nguyên liệu" (link sang QR nguyên liệu). Khối "Sản phẩm cùng lô". Nút chia sẻ. | `ol` + `::before` vẽ chấm và vạch, `scroll-snap` cho ảnh, hiệu ứng hiện dần khi cuộn (IntersectionObserver), thẻ `meta` Open Graph |
| **Form lô sản xuất** (nghệ nhân) | Thông tin lô + chọn lô nguyên liệu (`checkbox`). Danh sách mốc; nút "+ Thêm mốc" chèn form mới; mỗi mốc có ô chọn nhiều ảnh, xem trước, thanh tiến trình. Khối "Điều kiện công khai" liệt kê các mục còn thiếu. Nút "In nhãn QR". | Thêm/xóa phần tử DOM, `URL.createObjectURL`, XMLHttpRequest `upload.onprogress`, `window.open` |
| **Hồ sơ xưởng** `/xuong/ho-so` | Form A07 dùng hai ô chọn giờ mở/đóng từ 06:00 đến 22:00, cách nhau 30 phút, và một ô chọn khoảng ngày theo D22. Khi sửa, chuỗi `opening_hours` cũ được tách để chọn sẵn; server ghép lại dạng `HH:MM–HH:MM, <ngày>`. | Component `<x-opening-hours-select>` (dùng chung cho đơn đăng ký hộ `variant="auth"` và Admin tạo hộ `variant="admin"`), Form Request kiểm tra giờ đóng sau giờ mở; responsive từ 375px |
| **So sánh chào giá** (người mua) | Đầu trang: thông tin yêu cầu + thanh trạng thái 6 bước. Bảng `table`: hộ (link showroom), đơn giá, số lượng nhận, tổng, ngày giao (nhãn "kịp hạn"), lời chào, ô "Giao số lượng". Sắp xếp khi bấm tiêu đề cột. Dòng tổng "Đã phân bổ x/y". Nút "Chốt" chỉ bật khi đủ số lượng; hỏi `confirm()` trước khi gửi. | Sắp xếp mảng JS, tự làm mới `setInterval` 15s, bắt lỗi 409 |
| **Admin dashboard** | Bootstrap: navbar, sidebar, 4 thẻ số liệu (hộ chờ duyệt, yêu cầu đang đấu giá, sản phẩm, đăng nhập sai 24h), bảng 10 nhật ký mới nhất, bảng hộ chờ duyệt có nút Duyệt (jQuery AJAX, dòng mờ dần khi xong), modal từ chối nhập lý do. | Bootstrap grid, card, table, badge, modal, toast; jQuery `.on`, `.closest`, `$.ajax`, `.fadeOut` |

### 10.5. Thành phần Blade dùng chung (`resources/views/components`)

`<x-auth-shell>` bọc biểu mẫu xác thực bằng slot mặc định, hiển thị liên kết chuyển loại tài khoản và nạp `resources/js/pages/auth.js`.

`<x-product-card>`, `<x-workshop-card>`, `<x-badge type="open|unique|status">`, `<x-image :image="$img" size="medium">` (tự in `srcset`, `alt`, `loading`), `<x-timeline :milestones>`, `<x-quote-status :status>`, `<x-flash>` (thông báo từ session), `<x-form.input>`, `<x-form.error>`, `<x-empty-state>`.

### 10.6. Quy tắc hình ảnh và trải nghiệm

- Thẻ danh sách dùng ảnh **thumb 400px**, trang chi tiết dùng **medium 800px**, phóng to dùng **large 1600px**. Không bao giờ tải ảnh gốc.
- Ảnh luôn có khung tỷ lệ cố định (`aspect-ratio: 4/5` cho sản phẩm, `16/9` cho ảnh bìa) để trang không nhảy khi ảnh tải xong.
- Mọi nút/liên kết có trạng thái `:hover` và `:focus-visible`; vùng bấm trên điện thoại ≥ 44px.
- Thông báo lỗi form hiện ngay dưới ô nhập, màu `--color-danger`, giữ lại dữ liệu đã nhập (`old()`).
- Trạng thái rỗng có hình minh họa + lời gợi ý ("Chưa có lô nào. Tạo lô đầu tiên").
- Linh thú: nhân vật gốc do nhóm tự vẽ (SVG/PNG), ví dụ "bé Bình Gốm" – không dùng nhân vật có bản quyền. Có hiệu ứng nhún nhảy bằng `@keyframes`.


## Bản phác thảo wireframe

Các ảnh PNG dưới đây thể hiện bố cục dự kiến ở màn hình lớn; nhóm cần duyệt. Ảnh PNG là bản xem trước; các tệp Excalidraw chỉnh sửa được liệt kê bên dưới.

- [01-trang-chu](wireframes/01-trang-chu.png)
- [02-showroom](wireframes/02-showroom.png)
- [03-danh-muc](wireframes/03-danh-muc.png)
- [04-san-pham](wireframes/04-san-pham.png)
- [05-truy-xuat](wireframes/05-truy-xuat.png)
- [06-form-lo](wireframes/06-form-lo.png)
- [07-chao-gia](wireframes/07-chao-gia.png)
- [08-admin](wireframes/08-admin.png)

## Hướng dẫn responsive và kiểm tra (S0-3, T06)

Chuyển cảnh T06 dùng lớp phủ men gốm có hoa sen và gợn nước. Lớp phủ mặc định ẩn khi JavaScript chưa chạy, xuất hiện khi có lớp `js`, tự tắt sau khi vào trang và chuyển liên kết nội bộ trong tối đa 160ms. Ctrl/Cmd-click mở tab mới được giữ nguyên. Người dùng bật giảm chuyển động sẽ không thấy animation.

- Thiết kế mobile-first; kiểm tra 375px, 768px và 1440px, không có cuộn ngang. Các điểm ngắt theo Mục 10 là 600px, 900px và 1200px.
- Trên điện thoại: menu thu gọn; các khối ảnh và nội dung xếp dọc; lưới danh mục hai cột; bộ lọc và bảng so sánh phải thao tác được trên màn hình nhỏ.
- Trang truy xuất ưu tiên điện thoại; ảnh, dòng thời gian và nút chia sẻ nằm trong chiều rộng màn hình.
- Ảnh danh sách dùng thumb 400px, có alt và lazy loading; nút có vùng bấm tối thiểu 44px và trạng thái focus rõ ràng.
- Đối chiếu từng wireframe với Mục 10, các ID đi kèm, và kiểm tra các liên kết ảnh trước khi đưa tài liệu vào PR.

- [09-kham-pha-linh-thu](wireframes/09-kham-pha-linh-thu.png) — trang riêng bổ sung theo ý tưởng B11.

## Tệp Excalidraw có thể chỉnh sửa (S0-3, B11)

Mở https://excalidraw.com, chọn Open, sau đó chọn tệp `.excalidraw` tương ứng. Các ảnh PNG là bản xem trước riêng và cần xuất lại nếu thay đổi sơ đồ.

- [01-trang-chu](wireframes/01-trang-chu.excalidraw)
- [02-showroom](wireframes/02-showroom.excalidraw)
- [03-danh-muc](wireframes/03-danh-muc.excalidraw)
- [04-san-pham](wireframes/04-san-pham.excalidraw)
- [05-truy-xuat](wireframes/05-truy-xuat.excalidraw)
- [06-form-lo](wireframes/06-form-lo.excalidraw)
- [07-chao-gia](wireframes/07-chao-gia.excalidraw)
- [08-admin](wireframes/08-admin.excalidraw)
- [09-kham-pha-linh-thu](wireframes/09-kham-pha-linh-thu.excalidraw)

T06: Chuyển trang luân phiên ba biến thể rèm mở, vòng nước và mờ men gốm trong phiên trình duyệt. Nền dùng biến màu kem/nâu/xanh men; hoa sen nét mảnh. Hiệu ứng vào 650ms, rời trang tối đa 160ms. Overlay mặc định ẩn, không bắt chuột, tắt khi giảm chuyển động hoặc tùy chọn motion tắt. Ctrl/Cmd-click giữ hành vi trình duyệt; Back/Forward khôi phục trạng thái overlay.

B11: sảnh dùng tông men gốm và chân dung Bé Bình Gốm. Màn chơi có thẻ câu hỏi, đáp án hai cột trên desktop, một cột ở 375px; lời giải có màu trạng thái và màn tổng kết riêng. Chuyển câu dùng hiệu ứng nhẹ, tôn trọng reduced-motion. Bảng xếp hạng tiếp tục lưu tại trình duyệt.
