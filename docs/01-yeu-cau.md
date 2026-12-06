# Yêu cầu hệ thống vCraft

> Nguồn sự thật về phạm vi và tiêu chí chấp nhận của dự án.  
> Khi thiết kế thay đổi, phải cập nhật tệp này trước khi sửa code.
## 2. Bảng truy vết yêu cầu (không bỏ sót)

Có **42 yêu cầu** gom từ 3 nguồn: **Đề** = tệp vCraft.pdf (kèm số mục), **GV** = lời giảng viên trong bản ghi âm, **YT** = tài liệu ý tưởng của nhóm. Thêm yêu cầu ngầm **GT** = áp dụng toàn bộ giáo trình. Bảng này cũng là nội dung tệp `docs/01-yeu-cau.md`; cột "Xong" dùng để tích khi kiểm thử (HD Mục 14).

### 2.1. Yêu cầu chung

| ID | Yêu cầu | Nguồn | Cách đáp ứng trong vCraft | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| G01 | Làm theo nhóm 3 sinh viên | Đề 1 | Phân công ở HD Mục 4 | Cả nhóm |  |
| G02 | Tự chọn công nghệ frontend/backend | Đề 1, GV | Laravel + MySQL + Blade/CSS thuần (HD Mục 3) | TV1 |  |
| G03 | Trình bày bằng demo trực tiếp, không cần slide/doc; thi đợt 2 (tuần 16–17) | Đề 1, GV | Kịch bản demo HD Mục 15; tài liệu chỉ dùng nội bộ để vibe code | Cả nhóm |  |
| G04 | Chọn một nghề truyền thống | Đề 2 | Gốm Bát Tràng | Cả nhóm |  |
| G05 | "Triển lãm số": mỗi hộ có không gian riêng kể chuyện, trưng bày sản phẩm độc bản, minh bạch quy trình | Đề 2 | Trang showroom `/ho-san-xuat/{slug}`; cờ "Độc bản" trên sản phẩm; truy xuất lô | TV2, TV3 |  |
| G06 | Hệ thống giúp BQL phân bổ đơn lớn cho **nhiều hộ cùng thực hiện** | Đề 2 | Người mua chấp nhận **nhiều chào giá**, mỗi hộ một phần số lượng; Admin mời thêm hộ vào yêu cầu (C05) | TV1 |  |
| GT | Áp dụng được toàn bộ nội dung giáo trình | Nhóm | Bảng ánh xạ Chương 1–10 ở HD Mục 13 | Cả nhóm |  |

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
| B12 | Hai hộ chính theo 2 hướng khác nhau, đủ bán hàng, giới thiệu, sản phẩm, câu chuyện | YT | Dữ liệu mẫu đầy đủ cho Bà Xoan và Ông Lý (HD Mục 1.2) | TV3 |  |
| B13 | Bản đồ cấp làng: vào làng trước, phóng to thấy các nhà như showroom | YT, GV | Đường bao làng (polygon) + zoom mặc định cấp làng; click làng thì bay tới các ghim hộ | TV2 |  |

### 2.4. Quản trị viên (Admin – Chủ tịch xã / Hội làng nghề)

| ID | Yêu cầu | Nguồn | Cách đáp ứng | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| C01 | Kiểm duyệt và cấp tài khoản hộ (đúng người trong làng, tránh hàng nhái) | Đề 3, GV | Danh sách đơn chờ duyệt kèm ảnh giấy xác nhận hội viên; Duyệt/Từ chối (có lý do); Admin cũng tạo trực tiếp được tài khoản hộ; khóa/mở khóa | TV1 |  |
| C02 | Quản lý tin tức cộng đồng: giá nguyên vật liệu, lịch cúp điện, chính sách hỗ trợ | Đề 3 | CRUD `news` với 4 chuyên mục, có ảnh bìa, bật/tắt công bố | TV1 (+TV2 trang công khai – D18) |  |
| C03 | Quảng bá, xúc tiến đầu tư | GV | Chuyên mục tin "Xúc tiến – quảng bá"; tin nổi bật lên trang chủ | TV1 (+TV2 trang chủ – D18) |  |
| C04 | BQL yêu cầu mỗi lô phải có thông tin truy xuất | GV | Lô chỉ được công khai khi có ≥ 3 mốc, mỗi mốc ≥ 1 ảnh và có ít nhất 1 lô nguyên liệu; Admin ẩn được lô/sản phẩm vi phạm | TV3 (+TV1) |  |
| C05 | Hỗ trợ phân bổ đơn lớn | Đề 2 | Trang giám sát mọi yêu cầu báo giá; nút "Mời thêm hộ"; hủy yêu cầu vi phạm | TV1 |  |
| C06 | Thống kê, nhật ký hoạt động | GT (HD Mục 8.2.3) | Dashboard số liệu + bảng `activity_logs` (đăng nhập, duyệt, chấp nhận chào giá, truy cập trái phép) | TV1 |  |

### 2.5. Yêu cầu kỹ thuật

| ID | Yêu cầu | Nguồn | Cách đáp ứng | Phụ trách | Xong |
| --- | --- | --- | --- | --- | --- |
| T01 | Lưu vòng đời của lô: mảng các mốc thời gian, mỗi mốc có ảnh chứng minh | Đề 4.1 | Bảng `lot_milestones` (1 lô – nhiều mốc) + ảnh đa hình `images` | TV3 |  |
| T02 | Tự động sinh QR cho mỗi lô; quét ra landing page; sản phẩm cùng lô dùng chung QR của lô | Đề 4.1 | Backend sinh SVG từ URL ngắn `/qr/{token}`; trang sản phẩm hiển thị QR của lô cha | TV3 |  |
| T03 | Máy trạng thái báo giá: Draft Request → Sent to Artisans → Artisans Bidding → Buyer Accepted → In Production → Delivered | Đề 4.2 | Lớp `QuoteStateMachine` + bảng chuyển trạng thái hợp lệ (HD Mục 8) | TV1 |  |
| T04 | Logic khóa bản ghi và cập nhật trạng thái | Đề 4.2 | Giao tác + `lockForUpdate()`; khóa sửa khi đã gửi; khóa chào giá khi đã chốt; trả 409 khi xung đột | TV1 |  |
| T05 | Tích hợp API bản đồ; ghim theo (lat, lng); click ghim xem popup | Đề 4.3 | Leaflet, dữ liệu ghim từ `GET /api/v1/workshops/map` | TV2 |  |
| T06 | Giao diện đẹp, tập trung hình ảnh; CSS tự làm, không Bootstrap | Đề 4.4, GV | Design system riêng (HD Mục 10), lưới ảnh lớn, typography có chân | TV2 |  |
| T07 | Upload nhiều ảnh | Đề 4.4 | `<input type="file" multiple>`, xem trước, thanh tiến trình (XMLHttpRequest) | TV3 |  |
| T08 | Tối ưu/resize ảnh ở backend (ảnh điện thoại 2000×2000 → 300–500px, JPEG/PNG nhẹ) | Đề 4.4, GV | `ImageService` sinh 3 cỡ: thumb 400px, medium 800px, large 1600px, JPEG chất lượng 80, xoá ảnh gốc | TV3 |  |
| T09 | Không chậm khi tải danh sách hàng trăm sản phẩm | Đề 4.4 | Phân trang 24/trang, ảnh thumb + `loading="lazy"`, eager loading tránh N+1, nút "Xem thêm" AJAX; seed 300 sản phẩm để chứng minh | TV2, TV3 |  |

### 2.6. Ngoài phạm vi (ghi nhận để không bị hỏi là bỏ sót)

| ID | Nội dung | Nguồn | Xử lý |
| --- | --- | --- | --- |
| X01 | VR dựng làng, bấm vào nhà bà Xoan thấy khung cảnh thật | GV | GV nói chưa đặt ra. Có thể nhúng 1 video/ảnh 360 bằng `iframe` làm "bản xem trước" nếu dư thời gian |
| X02 | Thanh toán trực tuyến | – | Không làm; giao dịch kết thúc ở trạng thái Delivered |
## 3. Tiêu chí chấp nhận

Tiêu chí được viết theo dạng “Khi – Thì” để có thể kiểm tra thủ công. Một yêu cầu chỉ được đánh dấu “Xong” sau khi tiêu chí tương ứng đạt và có người khác kiểm tra.

### 3.1. Yêu cầu chung

| ID | Khi | Thì |
| --- | --- | --- |
| G01 | Kiểm tra bảng phân công, Issue và Pull Request của dự án | Có đúng 3 thành viên; mỗi task ghi rõ người phụ trách và phần việc |
| G02 | Kiểm tra mã nguồn và chạy ứng dụng | Backend dùng Laravel 12 và MySQL; giao diện công khai dùng Blade, CSS thuần và JavaScript thuần |
| G03 | Chạy thử kịch bản demo | Nhóm trình bày trực tiếp trên sản phẩm trong khoảng 13 phút, không phụ thuộc vào slide |
| G04 | Kiểm tra nội dung trang chủ, hộ sản xuất và sản phẩm | Toàn bộ nội dung thống nhất với nghề gốm Bát Tràng |
| G05 | Mở showroom của từng hộ | Có câu chuyện riêng, sản phẩm, ảnh xưởng và liên kết truy xuất lô sản xuất |
| G06 | Người mua chấp nhận chào giá của nhiều hộ | Tổng số lượng phân bổ bằng đúng số lượng yêu cầu; mỗi hộ nhận một phần đơn hàng |
| GT | Đối chiếu bảng áp dụng giáo trình | Mỗi chương 1–10 có ít nhất một tệp, chức năng hoặc thao tác demo làm bằng chứng |
### 3.2. Hộ gia đình / Nghệ nhân

| ID | Khi | Thì |
| --- | --- | --- |
| A01 | Nghệ nhân cập nhật lịch sử gia đình, ảnh xưởng và chứng nhận hợp lệ | Dữ liệu được lưu, hiển thị lại đúng trên hồ sơ và showroom của hộ |
| A02 | Nghệ nhân tạo sản phẩm mới | Phải nhập giá bán, chọn một lô sản xuất và sản phẩm hiển thị được nhật ký của lô đó |
| A03 | Nghệ nhân được mời mở một yêu cầu báo giá còn hạn | Có thể gửi đơn giá, số lượng nhận làm, ngày giao và lời chào; hộ không được mời nhận lỗi 403 |
| A04 | Nghệ nhân tạo, sửa hoặc xóa bài kể chuyện | Bài viết được cập nhật trên showroom; nghệ nhân khác không thể sửa bài của hộ này |
| A05 | Nghệ nhân tạo lô sản xuất hợp lệ | Hệ thống tự sinh mã lô và `qr_token` duy nhất; trang lô hiển thị được QR |
| A06 | Nghệ nhân tạo lô nguyên liệu và liên kết với lô sản xuất | Nguồn gốc nguyên liệu được lưu, có QR riêng và xuất hiện trên trang truy xuất của lô sản xuất |
| A07 | Nghệ nhân chọn tọa độ, giờ mở cửa và trạng thái đón khách | Ghim bản đồ nằm đúng vị trí và đổi trạng thái hiển thị theo dữ liệu đã lưu |
| A08 | Hộ vừa gửi đơn đăng ký nhưng chưa được Admin duyệt | Tài khoản có trạng thái `pending` và chưa truy cập được khu `/xuong`; sau khi duyệt thì đăng nhập được |
> TV3 trực tiếp chịu trách nhiệm A01, A02, A04, A05, A06 và A07; A03, A08 do TV1 thực hiện nhưng TV3 vẫn phải tham gia kiểm thử chéo.
### 3.3. Khách hàng / Khách du lịch

| ID | Khi | Thì |
| --- | --- | --- |
| B01 | Khách lọc sản phẩm theo hộ hoặc danh mục | Danh sách chỉ hiển thị sản phẩm phù hợp và giữ bộ lọc khi tải lại trang |
| B02 | Khách mở bản đồ và bật bộ lọc “Chỉ xưởng đang mở cửa” | Chỉ còn các ghim xưởng đang đón khách; ghim mở và đóng có màu khác nhau |
| B03 | Người mua gửi yêu cầu báo giá chung | Yêu cầu được gửi đến các hộ đang hoạt động có danh mục sản xuất phù hợp |
| B04 | Người mua đặt hàng trực tiếp từ showroom một hộ | Chỉ hộ được chọn nhận yêu cầu và `target_workshop_id` được lưu đúng |
| B05 | Người mua mở trang so sánh chào giá | Có thể xem giá, tổng tiền, ngày giao, lời chào và hồ sơ của từng hộ trước khi lựa chọn |
| B06 | Khách chưa đăng nhập mở trang công khai | Xem được trang chủ, showroom, sản phẩm và truy xuất; khi đặt hàng thì được chuyển tới trang đăng nhập |
| B07 | Khách quét QR của lô sản xuất | Landing page hiển thị hộ sản xuất, nguyên liệu, các mốc theo thời gian, ảnh và sản phẩm cùng lô |
| B08 | Khách tìm theo tên sản phẩm hoặc tên hộ | Gợi ý phù hợp xuất hiện bằng AJAX và có thể mở đúng trang kết quả |
| B09 | Khách mở trang chủ | Bản đồ làng xuất hiện ở đầu trang; bên dưới có câu chuyện làng, ông tổ nghề, hộ tiêu biểu, sản phẩm và tin tức |
| B10 | Khách bấm một ghim trên bản đồ | Popup hiển thị ảnh, tên hộ, trạng thái mở cửa, giờ mở và nút vào showroom |
| B11 | Khách chơi câu hỏi linh thú | Có bốn lựa chọn, tối đa bốn gợi ý, giải thích đáp án, tính điểm và lưu tiến độ khi tải lại |
| B12 | Mở showroom Bà Xoan và Ông Lý | Hai hộ có nội dung, sản phẩm và phong cách khác biệt rõ: truyền thống và hiện đại |
| B13 | Khách mở bản đồ cấp làng rồi chọn khu vực làng | Bản đồ hiển thị đường bao và tự di chuyển/phóng to tới các ghim hộ sản xuất |
### 3.4. Quản trị viên

| ID | Khi | Thì |
| --- | --- | --- |
| C01 | Admin xem một đơn đăng ký hộ đang chờ | Có thể duyệt, từ chối kèm lý do, tạo tài khoản hộ trực tiếp hoặc khóa/mở khóa tài khoản |
| C02 | Admin tạo, sửa hoặc xóa tin cộng đồng | Tin lưu đúng chuyên mục, ảnh bìa và trạng thái công bố; tin đã công bố xuất hiện ở trang công khai |
| C03 | Admin đánh dấu tin “Xúc tiến – quảng bá” là nổi bật | Tin xuất hiện trong khu vực nổi bật trên trang chủ |
| C04 | Nghệ nhân bật công khai một lô chưa đủ dữ liệu | Hệ thống từ chối và liệt kê phần còn thiếu; chỉ cho công khai khi có ít nhất 3 mốc, mỗi mốc có ảnh và có ít nhất 1 lô nguyên liệu |
| C05 | Admin mời thêm một hộ vào yêu cầu báo giá đang nhận chào giá | Hộ mới thấy yêu cầu và có thể gửi chào giá; Admin cũng có thể hủy yêu cầu vi phạm |
| C06 | Admin mở dashboard và nhật ký hoạt động | Số liệu thống kê khớp dữ liệu; các hành động quan trọng và truy cập trái phép được ghi lại |
> TV3 chịu trách nhiệm phần kiểm tra điều kiện công khai của C04; TV1 phụ trách giao diện và quyền ẩn lô/sản phẩm của Admin.
### 3.5. Yêu cầu kỹ thuật

| ID | Khi | Thì |
| --- | --- | --- |
| T01 | Nghệ nhân thêm nhiều mốc vào một lô sản xuất | Các mốc được lưu theo thứ tự thời gian, mỗi mốc có ít nhất một ảnh; ngày sớm hơn mốc trước bị từ chối với lỗi 422 |
| T02 | Nhiều sản phẩm cùng thuộc một lô sản xuất | Các sản phẩm hiển thị chung QR của lô; quét QR mở đúng landing page truy xuất |
| T03 | Yêu cầu báo giá đi qua toàn bộ quy trình | Trạng thái chỉ chuyển đúng thứ tự Draft → Sent → Bidding → Accepted → In Production → Delivered |
| T04 | Hai thao tác đồng thời cùng chốt một yêu cầu | Chỉ một thao tác thành công; thao tác còn lại nhận lỗi 409 và không tạo dữ liệu trùng |
| T05 | Trang bản đồ gọi `GET /api/v1/workshops/map` | API trả đúng tọa độ và thông tin ghim; click ghim hiển thị popup tương ứng |
| T06 | Mở các trang công khai ở 375px và 1440px | Giao diện không vỡ, không có thanh cuộn ngang và không tải Bootstrap |
| T07 | Nghệ nhân chọn nhiều ảnh hợp lệ để upload | Có xem trước, thanh tiến trình và thông báo kết quả; tệp giả ảnh hoặc sai định dạng bị từ chối với lỗi 422 |
| T08 | Upload ảnh điện thoại có kích thước lớn | `ImageService` tạo ba cỡ thumb 400px, medium 800px và large 1600px, JPEG chất lượng 80; ảnh gốc không được giữ lại |
| T09 | Mở danh sách có 300 sản phẩm | Trang đầu phân trang 24 sản phẩm, dùng ảnh thumb, lazy loading và eager loading; nút “Xem thêm” không tải lại toàn trang |

> TV3 trực tiếp chịu trách nhiệm T01, T02, T07, T08 và dữ liệu 300 sản phẩm để phối hợp kiểm thử T09.

### 3.6. Ngoài phạm vi

| ID | Khi | Thì |
| --- | --- | --- |
| X01 | Đối chiếu phạm vi sản phẩm cuối cùng | Không yêu cầu dựng làng bằng VR; video hoặc ảnh 360 chỉ thực hiện nếu còn thời gian |
| X02 | Đối chiếu luồng đặt hàng | Không tích hợp thanh toán trực tuyến; luồng kết thúc ở trạng thái Delivered |

## 4. Quy tắc đánh dấu hoàn thành

Một yêu cầu chỉ được đánh dấu “Xong” khi đáp ứng đầy đủ:

- Chức năng chạy đúng tiêu chí chấp nhận.
- Có kiểm tra hợp lệ ở phía trình duyệt và server khi phù hợp.
- Người không đủ quyền nhận 403 hoặc được chuyển tới trang đăng nhập.
- Giao diện không vỡ ở 375px và 1440px.
- Không có lỗi đỏ trong Console của trình duyệt.
- Có ca kiểm thử trong `docs/07-kiem-thu.md`.
- Có một thành viên khác chạy thử và xác nhận.
- Người viết giải thích được luồng dữ liệu và phần kiến thức giáo trình đã áp dụng.
