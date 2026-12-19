
# Kế hoạch kiểm thử vCraft
## 14. Kiểm thử và checklist trước demo (`docs/07-kiem-thu.md`)
Kiểm thử thủ công theo ca là đủ cho mức cơ bản. Người kiểm thử **khác** người viết code. Chạy toàn bộ sau mỗi sprint và lần cuối ngày 16/12 trên máy demo, sau `php artisan migrate:fresh --seed`.

Test tự động (`php artisan test`): tạo CSDL `vcraft_test` (utf8mb4_unicode_ci) trong phpMyAdmin; `DB_USERNAME`/`DB_PASSWORD` lấy từ `.env` của mỗi máy. Chạy `npm run build` trước, vì trang dùng `@vite` cần `public/build` (D17).

### 14.1. Ca kiểm thử chính (mỗi ID yêu cầu ít nhất 1 ca)

| Mã ca | ID | Bước thực hiện | Kết quả mong đợi | Đạt? |
| --- | --- | --- | --- | --- |
| TC01 | B06 | Chưa đăng nhập, mở trang chủ, showroom, sản phẩm, truy xuất | Xem được hết; bấm "Yêu cầu báo giá" bị chuyển tới đăng nhập | Đạt – 17/12/2026 – TV3 và Codex – khách xem trang; TV3 nhấn đặt hàng được chuyển tới đăng nhập |
| TC02 | A08, C01 | Dùng `pending@vcraft.test` thử đăng nhập → Admin duyệt → đăng nhập lại | Lần 1 báo "chờ duyệt"; sau duyệt vào được `/xuong` | Chưa chạy |
| TC03 | C01 | Admin mở đơn của `pending@vcraft.test`, bấm từ chối nhưng không nhập lý do | Báo lỗi bắt buộc lý do | Chưa chạy |
| TC04 | C01 | Admin khóa tài khoản đang đăng nhập ở trình duyệt khác | Trình duyệt kia bị đăng xuất ở lần bấm kế tiếp | Chưa chạy |
| TC05 | A01, A07 | Nghệ nhân sửa lịch sử, click bản đồ chọn tọa độ, tắt "mở cửa" | Ghim trên trang chủ đổi vị trí và chuyển xám | Chưa chạy |
| TC06 | A01, T07, T08 | Upload 10 ảnh điện thoại (mỗi ảnh 4–8 MB) cùng lúc | Thấy thanh tiến trình; mỗi ảnh có 3 tệp, thumb < 60 KB | Chưa chạy |
| TC07 | T07 | Upload tệp `.exe` đổi tên thành `.jpg` | Bị từ chối, lỗi 422 tiếng Việt | Chưa chạy |
| TC08 | A01 | Tải chứng nhận PDF | Showroom hiển thị PDF trong khung `object` | Chưa chạy |
| TC09 | A05, A06, T01 | Tạo lô nguyên liệu, tạo lô sản xuất gắn nguyên liệu, thêm 6 mốc có ảnh | Không tải lại trang; mốc xếp đúng thứ tự ngày | Chưa chạy |
| TC10 | T01 | Thêm mốc có ngày sớm hơn mốc trước | Lỗi 422 hiện dưới ô ngày | Chưa chạy |
| TC11 | C04 | Bật công khai lô mới có 2 mốc | Bị chặn, hiện danh sách còn thiếu | Đạt – 19/12/2026 – TV3 – lô có 2 mốc bị chặn công khai và có thông báo điều kiện còn thiếu |
| TC12 | A02, T02 | Đăng 3 sản phẩm cùng 1 lô | Cả 3 trang sản phẩm hiện cùng một QR | Chưa chạy |
| TC13 | B07, T02 | Quét QR bằng điện thoại qua tunnel | Mở landing có đủ mốc, ảnh, nguyên liệu; hiển thị tốt trên màn nhỏ | Đạt – 17/12/2026 – TV3 – quét QR mở đúng lô, đủ mốc, ảnh, nguyên liệu và hiển thị rõ trên điện thoại |
| TC14 | C06 | Nghệ nhân Bà Xoan mở URL sửa sản phẩm của Ông Lý | 403, có dòng `forbidden_access` trong nhật ký | Chưa chạy |
| TC15 | B03, T03 | Người mua tạo yêu cầu chung "Quà tặng in logo" 5.000 cốc → Gửi | Trạng thái Sent; các hộ có danh mục này thấy trong hộp thư, hộ khác không thấy | Chưa chạy |
| TC16 | T04 | Sau khi gửi, người mua gọi PUT sửa yêu cầu bằng Thunder Client | Bị từ chối | Chưa chạy |
| TC17 | A03 | 3 hộ chào giá cho yêu cầu 5.000 cốc: Ông Lý nhận 3.000, 2 hộ còn lại mỗi hộ nhận 2.000 (giá và ngày khác nhau) | Trạng thái Bidding; bảng so sánh tự hiện chào giá mới trong 15 giây | Chưa chạy |
| TC18 | G06, B05 | Phân bổ 3.000 cho Ông Lý + 2.000 cho 1 hộ khác (mỗi phần ≤ số lượng hộ đó chào), bấm Chốt | 2 chào giá accepted, 1 rejected; trạng thái Accepted | Chưa chạy |
| TC19 | G06, T04 | Phân bổ tổng 4.000 | Nút Chốt bị khóa; gửi JSON thẳng thì 422 | Chưa chạy |
| TC20 | T04 | Mở 2 tab, cùng bấm Chốt | 1 tab thành công, tab kia nhận 409 | Chưa chạy |
| TC21 | T04 | Hộ gửi form sửa chào giá sau khi đã chốt; thử lại bằng JSON | Form: quay lại trang kèm lỗi "Yêu cầu đã chốt" (302); JSON: 409 | Chưa chạy |
| TC22 | T03 | 2 hộ được chọn lần lượt xác nhận + chọn lô; người mua xác nhận đã nhận | In Production sau hộ thứ 2; Delivered; dòng thời gian trạng thái đủ 6 mốc | Chưa chạy |
| TC23 | B04 | Từ showroom Bà Xoan bấm "Đặt hàng trực tiếp" | Chỉ Bà Xoan nhận được yêu cầu | Chưa chạy |
| TC24 | C05 | Admin mời thêm 1 hộ vào yêu cầu đang Bidding | Hộ đó thấy yêu cầu và chào giá được | Chưa chạy |
| TC25 | C02, C03 | Admin đăng tin "Lịch cắt điện" và tin "Xúc tiến" nổi bật | Tin hiện đúng chuyên mục; tin nổi bật lên trang chủ | Chưa chạy |
| TC26 | B02, B10, B13 | Trang chủ: click đường bao làng, bật lọc "đang mở", click ghim | Bay tới ghim; chỉ còn ghim xanh; popup mở showroom | Chưa chạy |
| TC27 | B01, B08, T09 | Lọc "Bình lọ" + "Xem thêm" 3 lần (seed ≥ 100 sản phẩm Bình lọ); thêm lọc giá; tìm "men lam" | Đúng kết quả; F5 giữ bộ lọc; gợi ý hiện sau khi ngừng gõ | Đạt – 19/12/2026 – TV3 – xem thêm 3 lần, lọc giá, F5 giữ bộ lọc và tìm kiếm có gợi ý |
| TC28 | B11 | Chơi linh thú 3 câu, xin 2 gợi ý, tải lại trang | Nhớ tiến độ và điểm | Đạt – 17/12/2026 – TV3 – đã thử gợi ý, tải lại giữ tiến độ và điểm |
| TC29 | C06 | Đăng nhập sai 5 lần | Khóa 15 phút; dashboard Admin tăng số đăng nhập sai | Chưa chạy |
| TC30 | C06 | Ghi số dòng `users` và `workshops`, rồi chạy `php tools/import_workshops.php tools/data/workshops-loi.csv` (tệp có 1 dòng lỗi) | Script báo dòng lỗi, rollback; không hộ nào được thêm, số dòng `users` và `workshops` không đổi | Đạt – 17/12/2026 – Codex (TV3) – vcraft_test: lỗi dòng 5; users 15→15, workshops 0→0 |
| TC31 | A04 | Bà Xoan tạo rồi sửa một bài kể chuyện; Ông Lý mở URL sửa bài đó; Bà Xoan xóa bài | Bài hiện đúng trên showroom sau khi tạo/sửa; Ông Lý nhận 403; bài biến mất sau khi xóa | Chưa chạy |
| TC32 | B09 | Chưa đăng nhập, mở trang chủ và cuộn từ đầu đến cuối | Bản đồ làng nằm đầu trang; bên dưới lần lượt có câu chuyện làng, ông tổ nghề, hộ tiêu biểu, sản phẩm và tin tức | Không đạt – 19/12/2026 – TV3 – sau seed đã thấy tin tức, vẫn thiếu hộ tiêu biểu và sản phẩm trên trang chủ; chưa có mã Issue |
| TC33 | B12 | Mở lần lượt showroom Bà Xoan và Ông Lý, đối chiếu giới thiệu, câu chuyện, sản phẩm và phong cách | Bà Xoan thể hiện hướng truyền thống, sản xuất nhỏ và độc bản; Ông Lý thể hiện hướng hiện đại, quà tặng in logo và đơn lớn | Đạt – 19/12/2026 – TV3 – đã đối chiếu nội dung hai showroom |
| TC34 | C06 | Đăng nhập Admin, đối chiếu số liệu dashboard với CSDL rồi lọc nhật ký theo đăng nhập, duyệt hộ và truy cập trái phép | Số liệu khớp CSDL; mỗi hành động có đúng người thực hiện, thời gian, IP và đối tượng liên quan | Chưa chạy |
| TC35 | G05 | Mở showroom Bà Xoan, chọn một sản phẩm độc bản rồi mở truy xuất lô của sản phẩm | Showroom có câu chuyện và ảnh riêng; sản phẩm có cờ “Độc bản”; trang truy xuất hiển thị đúng quy trình của lô | Chưa chạy |
| TC36 | T05 | Mở DevTools, tải bản đồ để gọi `GET /api/v1/workshops/map`, sau đó bấm ghim Bà Xoan | API trả tọa độ hợp lệ; ghim nằm đúng vị trí và popup hiển thị đúng thông tin Bà Xoan | Chưa chạy |
| TC37 | T06 | Mở trang chủ, showroom, sản phẩm và truy xuất ở 375px và 1440px; kiểm tra Network | Không vỡ bố cục hoặc cuộn ngang; ảnh là nội dung nổi bật; trang công khai không tải Bootstrap | Chưa chạy |
| TC38 | G01 | Đối chiếu danh sách thành viên, bảng phân công, Issue, nhánh và Pull Request trên GitHub | Có đúng 3 thành viên; mỗi task ghi rõ người phụ trách và phần việc; thay đổi được đưa vào bằng Pull Request | Chưa chạy |
| TC39 | G02 | Kiểm tra `composer.json`, `package.json`, cấu hình CSDL rồi chạy ứng dụng và mở các trang công khai | Backend dùng Laravel 12 và MySQL; trang công khai dùng Blade, CSS thuần và JavaScript thuần; không tải công nghệ ngoài quy ước | Chưa chạy |
| TC40 | G03 | Chạy thử toàn bộ kịch bản demo trong khoảng 13 phút trên máy trình bày, không mở slide | Nhóm trình bày trực tiếp trên sản phẩm trong thời lượng dự kiến và không phụ thuộc vào slide | Chưa chạy |
| TC41 | G04 | Mở trang chủ, hai showroom chính, danh sách và chi tiết sản phẩm; đối chiếu tên nghề, nội dung và hình ảnh | Toàn bộ nội dung thống nhất với nghề gốm Bát Tràng, không lẫn nghề truyền thống khác | Chưa chạy |
| TC42 | C06 | Trên CSDL thử nghiệm chưa có các hộ trong tệp, chạy `php tools/import_workshops.php tools/data/workshops.csv` | Thêm đủ 5 hộ có tài khoản `active`; in mật khẩu tạm một lần | Đạt – 17/12/2026 – Codex (TV3) – vcraft_test: 5 hộ active được duyệt; 5 mật khẩu tạm in một lần |

Ghi chú kiểm thử đang thực hiện:

- TC01: ngày 17/12/2026 kiểm tra HTTP ẩn danh: trang chủ, showroom Bà Xoan, danh sách sản phẩm và truy xuất lô BT-2026-0005 trả 200; TV3 xác nhận nhấn liên kết đặt hàng chuyển tới trang đăng nhập.
- TC13: TV3 xác nhận quét QR bằng điện thoại qua tunnel mở đúng lô BT-2026-0005, có mốc, ảnh và nguyên liệu; chữ hiển thị rõ trên điện thoại.
- TC26: người kiểm thử đã thử bộ lọc bản đồ và mở trang hộ; chưa có bằng chứng cho toàn bộ bước click đường bao và bay tới ghim.
- TC27: sau khi seed lại, CSDL có 137 sản phẩm Bình lọ đã xuất bản và không bị ẩn; TV3 xác nhận xem thêm 3 lần, lọc giá, F5 giữ bộ lọc và tìm "men lam" có gợi ý trên trang tìm kiếm.
- TC28: TV3 xác nhận tải lại khi lượt chơi chưa kết thúc vẫn giữ tiến độ và điểm; bảng xếp hạng cũng giữ kết quả đã hoàn thành.
- TC30 và TC42 đã chạy trên `vcraft_test`; mật khẩu tạm không ghi vào tài liệu. Không chạy script nhập CSV trên CSDL chứa dữ liệu cần giữ.
- TC32: ngày 17/12, TV3 không thấy hộ tiêu biểu, sản phẩm và tin tức trên trang chủ. Kiểm tra lại ngày 19/12 sau khi seed: tin tức đã xuất hiện; vẫn không thấy hộ tiêu biểu và sản phẩm trên trang chủ, liên kết Sản phẩm trên menu mở trang riêng. Cần tạo Issue và đối chiếu yêu cầu B09.
- TC41: ảnh sản phẩm chưa hoàn thiện; ví dụ trang "Đĩa cảnh men trắng cá chép" hiển thị ảnh mặt tiền cửa hàng thay vì ảnh chiếc đĩa. Chưa hoàn tất đối chiếu toàn bộ nội dung và hình ảnh.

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
## 14.6. Quy ước ghi kết quả

Cột “Đạt?” ghi theo một trong các mẫu:

- `Chưa chạy`
- `Đạt – ngày – người kiểm thử – bằng chứng`
- `Không đạt – mã Issue lỗi`
- `Bị chặn – lý do`

Ví dụ:

```text
Đạt – 05/12 – TV2 – screenshots/TC06.png
Không đạt – Issue #32
