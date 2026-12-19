# Nội dung mẫu vCraft

> Nội dung dùng cho seeder và demo. Thông tin lịch sử, hình ảnh phải ghi rõ nguồn; không tự bịa sự kiện.

## 0. Quy ước bàn giao cho seeder

Phần này là hợp đồng dữ liệu giữa tài liệu và seeder cho hai hộ chính. Tên cột và enum bám đúng `docs/03-co-so-du-lieu.md`; nội dung bên dưới đáp ứng A01, A02, A04–A07, B02, B12, C04, T01, T02 và T08.

- Khóa ngoại không ghi số ID cố định: tra bằng email, slug hoặc code rồi lấy `id`.
- Ngày lưu theo ISO `YYYY-MM-DD`; tiền là số nguyên VNĐ; boolean dùng `true`/`false`.
- Mật khẩu tài khoản mẫu là `password` và phải băm bằng `Hash::make`.
- Trường nullable không có dữ liệu dùng `null`; các trường timestamps để Eloquent tự tạo.

### 0.1. Tài khoản và hồ sơ hai hộ

| Cột | Bà Xoan | Ông Lý |
| --- | --- | --- |
| `users.name` | Nguyễn Thị Xoan | Trần Văn Lý |
| `users.email` | `baxoan@vcraft.test` | `ongly@vcraft.test` |
| `users.phone` | `null` | `null` |
| `users.role` | `artisan` | `artisan` |
| `users.status` | `active` | `active` |
| `users.failed_logins` | `0` | `0` |
| `users.locked_until`, `remember_token` | `null` | `null` |
| `workshops.name` | Lò gốm cổ Bà Xoan | Xưởng gốm Ông Lý |
| `workshops.slug` | `lo-gom-co-ba-xoan` | `xuong-gom-ong-ly` |
| `workshops.owner_name` | Nguyễn Thị Xoan | Trần Văn Lý |
| `workshops.style` | `traditional` | `modern` |
| `workshops.short_intro` | Lò gốm gia đình bốn đời, giữ lối vẽ men lam bằng tay, sản xuất số lượng nhỏ và sản phẩm độc bản. | Xưởng gốm hiện đại chuyên quà tặng doanh nghiệp, cốc in logo và đơn hàng số lượng lớn. |
| `workshops.family_history` | Toàn bộ Mục 2.2 | Toàn bộ Mục 3.2 |
| `workshops.founded_year` | `1968` | `2016` |
| `workshops.generations` | `4` | `null` |
| `workshops.address` | Ngõ Gốm Xưa, khu làng cổ Bát Tràng, Hà Nội | Khu sản xuất mới Bát Tràng, Hà Nội |
| `workshops.latitude`, `longitude` | `20.9769000`, `105.9134000` | `20.9758000`, `105.9147000` |
| `workshops.is_open_for_visit` | `true` | `true` |
| `workshops.opening_hours` | `08:00–17:30, T2–CN` | `08:00–18:00, T2–T7` |
| `workshops.experience_info` | Mục 2.1, gồm giá 120.000 VNĐ/người | Mục 3.1, gồm giá 150.000 VNĐ/người và điều kiện đặt lịch |
| `workshops.video_url`, `membership_proof_path`, `reject_reason` | `null` | `null` |
| `workshops.approved_by` | Tra user `admin@vcraft.test` | Tra user `admin@vcraft.test` |
| `workshops.approved_at` | Thời điểm chạy seeder | Thời điểm chạy seeder |
| `workshops.is_featured` | `true` | `true` |
| `category_workshop` | `binh-lo`, `am-chen`, `gom-trang-tri`, `bat-dia` | `qua-tang-in-logo`, `am-chen`, `binh-lo`, `gom-trang-tri` |

### 0.2. Quy tắc điền các cột còn lại

| Model | Quy tắc seeder |
| --- | --- |
| `certificates` | Dùng bảng Mục 2.4 và 3.4; `workshop_id` tra theo slug, ngày đổi sang ISO. |
| `products` | Dùng bảng Mục 2.5 và 3.5; tên danh mục phải thuộc đúng 7 danh mục chuẩn. `slug = Str::slug(name)`, `unit = 'chiếc'`, `dimensions = null`, `glaze = null`, `stock = 1`, `status = 'published'`, `hidden_by_admin = false`, `view_count = 0`. |
| `production_lots` | Dùng metadata và câu chuyện ở Mục 2.6, 3.6; các cột trạng thái được ghi rõ tại từng lô. |
| `lot_milestones` | “Công đoạn” là `title`; mã enum `stage` được ghi trong ngoặc; “Ngày” là `happened_on`; số thứ tự là `sort_order`. |
| `material_batches` | Dùng bảng Mục 2.7 và 3.7; mã enum, số lượng và mô tả đã tách thành cột. |
| `lot_material` | Liên kết theo dòng “Nguyên liệu liên kết” của từng lô. |
| `posts` | Tiêu đề và `body` lấy từ Mục 2.8, 3.8; `slug = Str::slug(title)`, `excerpt` là đoạn đầu rút gọn tối đa 300 ký tự, `published_at = '2026-11-20 08:00:00'`. |
| `images` | Đọc tệp nguồn cục bộ theo `database/seeders/images/manifest.json` (D21), rồi đưa qua `ImageService`; không tải ảnh từ mạng khi seed. `path_thumb`, `path_medium`, `path_large`, `width`, `height`, `size_kb` lấy từ kết quả xử lý, không tự bịa. `alt` và `sort_order` lấy từ manifest. |

Ảnh có giấy phép CC BY-SA phải giữ tên tác giả, URL trang tệp, liên kết giấy phép và ghi chú nếu đã cắt/resize. Ảnh ở Mục 2.3 và 3.3 gắn mặc định vào `Workshop`; khi dùng lại làm bằng chứng mốc, tạo bản ghi `Image` riêng gắn vào `LotMilestone` tương ứng (C04, T08).

## 1. Làng gốm Bát Tràng

### 1.1. Giới thiệu làng

Làng gốm Bát Tràng nằm bên sông Hồng, thuộc khu vực Gia Lâm, Hà Nội và là một trong những trung tâm gốm truyền thống nổi tiếng của Việt Nam. Theo Cơ sở dữ liệu ngành Du lịch Việt Nam, làng được hình thành từ thời Lý, gắn với việc các dòng họ làm gốm từ Bồ Bát di cư về vùng Thăng Long, tìm thấy nguồn đất sét trắng phù hợp rồi lập lò sản xuất. Qua nhiều thế kỷ, người Bát Tràng phát triển nhiều dòng gốm như men ngọc, men nâu, hoa lam và men rạn. Sản phẩm không chỉ phục vụ sinh hoạt, thờ cúng và trang trí trong nước mà từng được giao thương tới nhiều thị trường ở châu Á và châu Âu. Ngày nay, Bát Tràng vừa duy trì hoạt động sản xuất, vừa phát triển du lịch trải nghiệm: tham quan xưởng, xem nghệ nhân tạo hình, tự vuốt hoặc vẽ gốm và tìm hiểu quy trình từ đất sét đến thành phẩm. vCraft tái hiện không gian này dưới dạng triển lãm số, kết nối câu chuyện của từng hộ với sản phẩm và nhật ký sản xuất.

Nguồn: S01, S02, S03.

### 1.2. Ông tổ nghề và truyền thuyết

Câu chuyện về tổ nghề Bát Tràng có nhiều dị bản và cần được giới thiệu như truyền thuyết, không phải một kết luận lịch sử duy nhất. Tư liệu du lịch quốc gia kể rằng năm dòng họ Trần, Vương, Nguyễn, Lê và Phạm từ Bồ Bát đã đến vùng Bạch Thổ, kết hợp với họ Nguyễn tại địa phương để mở lò. Một tài liệu được hệ thống thư viện văn hóa Hà Nội giới thiệu lại ghi chuyện Nguyễn Minh Tràng dẫn những người thợ gốm ra Bắc lập nghiệp; sau khi mất, ông được dân làng tôn làm tổ nghề và lập miếu thờ. Các tư liệu về hội làng lại nhấn mạnh cộng đồng nhiều dòng họ và hệ thống Thành hoàng. Vì vậy, vCraft trình bày đây là ký ức dân gian về những người khai nghề, đồng thời ghi rõ mỗi dị bản và nguồn tham khảo để tránh biến truyền thuyết thành sự kiện đã được xác quyết.

Nguồn: S01, S04, S05.

**Đoạn gợi ý cho trang chủ (B09):**

> Người Bát Tràng gìn giữ nghề gốm qua nhiều thế hệ, từ khâu chọn đất, tạo dáng đến vẽ hoa văn và nung lò. Trong ký ức dân gian, có nhiều câu chuyện kể về những người góp công truyền nghề. Một truyền thuyết nhắc đến Hứa Vĩnh Kiều cùng hai người bạn học hỏi kỹ thuật làm gốm trong một chuyến đi sứ, rồi trở về truyền dạy tại các vùng quê. Tuy vậy, nguồn gốc làng nghề và danh tính tổ nghề còn có những cách kể khác nhau; đây là truyền thuyết, không phải kết luận lịch sử duy nhất. Những tư liệu về Bát Tràng cũng ghi nhận vai trò của cộng đồng các dòng họ và người thợ trong việc duy trì nghề. Qua bàn tay nhiều thế hệ, đất và lửa tiếp tục tạo nên những sản phẩm mang dấu ấn riêng của làng.

Nguồn tham khảo: [Bảo tàng Lịch sử Quốc gia – Gốm cổ Bát Tràng](https://vnmh.com.vn/vi/Articles/3096/73977/gom-co-bat-trang-trung-bay-tai-bao-tang-lich-su-quoc-gia.html); [Bảo tàng Lịch sử Quốc gia – So sánh làng gốm Bát Tràng và Bàu Trúc](https://baotanglichsuquocgia.vn/vi/Articles/3101/70949/nhung-djiem-tuong-djong-va-di-biet-giua-hai-lang-gom-bat-trang-ha-noi-va-bau-truc-ninh-thuan.html); [Cục Di sản văn hóa – Nghề gốm làng Bát Tràng](https://dsvh.gov.vn/nghe-gom-lang-bat-trang-3211).

### 1.3. Tọa độ và đường bao làng

- Tọa độ tâm tham chiếu WGS84: `20.9765, 105.9139`.
- Nguồn tọa độ: Kho dữ liệu Văn hóa số Quốc gia (S03).
- Đường bao dưới đây chỉ dùng để minh họa khu làng trên bản đồ vCraft, không phải ranh giới hành chính hoặc dữ liệu địa chính.
- Khi triển khai bản đồ, nhóm cần mở OpenStreetMap, kiểm tra trực quan và điều chỉnh các điểm nếu cần.

| STT | Vĩ độ | Kinh độ |
| ---: | ---: | ---: |
| 1 | 20.9822 | 105.9092 |
| 2 | 20.9826 | 105.9148 |
| 3 | 20.9796 | 105.9182 |
| 4 | 20.9743 | 105.9180 |
| 5 | 20.9709 | 105.9154 |
| 6 | 20.9707 | 105.9105 |
| 7 | 20.9740 | 105.9078 |
| 8 | 20.9790 | 105.9079 |

## 2. Lò gốm cổ Bà Xoan

> **Dữ liệu hư cấu phục vụ demo:** Bà Xoan, địa chỉ, lịch sử gia đình, sản phẩm, chứng nhận và các lô dưới đây do nhóm xây dựng. Không được giới thiệu đây là một hộ hoặc cá nhân có thật. Ảnh Wikimedia chỉ minh họa không gian và quy trình chung tại Bát Tràng, không phải ảnh của hộ Bà Xoan.

### 2.1. Thông tin chung

- Tên hộ: Lò gốm cổ Bà Xoan
- Slug: `lo-gom-co-ba-xoan`
- Chủ hộ demo: Nguyễn Thị Xoan
- Năm bắt đầu theo câu chuyện demo: 1968
- Số đời làm nghề: 4
- Địa chỉ demo: Ngõ Gốm Xưa, khu làng cổ Bát Tràng, Hà Nội
- Tọa độ demo: `20.9769, 105.9134`
- Giờ mở cửa: 08:00–17:30, từ thứ Hai đến Chủ nhật
- Mở cửa đón khách: Có
- Hoạt động: tham quan xưởng, xem vẽ men lam, trải nghiệm vuốt và trang trí gốm
- Giá trải nghiệm demo: 120.000 VNĐ/người, bao gồm một sản phẩm nhỏ
- Danh mục chính: Bình lọ, Ấm chén, Bát đĩa, Gốm trang trí
- Phong cách: truyền thống, men lam vẽ tay, sản xuất số lượng nhỏ

### 2.2. Lịch sử gia đình

Theo câu chuyện hư cấu dùng trong bản demo, lò gốm Bà Xoan bắt đầu từ năm 1968 với một gian xưởng nhỏ của cụ Nguyễn Văn Thức. Cụ chuyên làm bát, chóe và bình men lam phục vụ các gia đình quanh vùng. Thay vì dùng mẫu in hàng loạt, cụ giữ cách phác họa trực tiếp lên thân gốm, vì vậy mỗi sản phẩm có một nét cọ khác nhau.

Đến đời thứ hai, gia đình mở rộng xưởng và chuyển dần từ lò nung thủ công sang thiết bị kiểm soát nhiệt ổn định hơn. Bà Xoan thuộc đời thứ ba, tiếp nhận xưởng vào năm 1998. Bà lựa chọn duy trì quy mô nhỏ, tập trung vào bình lọ, ấm chén và sản phẩm đặt riêng. Các họa tiết chủ đạo gồm sen, cá chép, mây và hoa cúc, sử dụng sắc lam trên nền men trắng.

Hiện nay, thế hệ thứ tư phụ trách chụp ảnh, ghi nhật ký sản xuất và đón khách trải nghiệm. Mỗi lô gốm được lưu nguồn nguyên liệu, các mốc nhào đất, tạo hình, phơi, vẽ, tráng men và nung. QR trên sản phẩm giúp khách xem lại hành trình này. Câu chuyện Bà Xoan được xây dựng để minh họa cách một hộ truyền thống có thể bảo tồn kỹ thuật thủ công đồng thời ứng dụng truy xuất số.

### 2.3. Ảnh xưởng minh họa

| Tệp dự kiến | Mô tả sử dụng trong demo | Nguồn | Giấy phép |
| --- | --- | --- | --- |
| `ba-xoan-dat-set.jpg` | Không gian chuẩn bị phôi gốm trong xưởng | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village9.jpg | CC BY-SA 4.0, Steven C. Price |
| `ba-xoan-khuon-lon.jpg` | Các ấm gốm mộc vừa hoàn thiện tạo hình | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village7.jpg | CC BY-SA 4.0, Steven C. Price |
| `ba-xoan-tao-hinh.jpg` | Người thợ tạo hình sản phẩm gốm thủ công | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village8.jpg | CC BY-SA 4.0, Steven C. Price |
| `ba-xoan-xuong.jpg` | Không gian trang trí sản phẩm trong xưởng | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village3.jpg | CC BY-SA 4.0, Steven C. Price |
| `ba-xoan-tia-gom.jpg` | Người thợ trang trí họa tiết trên ấm gốm | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village6.jpg | CC BY-SA 4.0, Steven C. Price |
| `ba-xoan-tuong-lo.jpg` | Than được phơi theo phương pháp truyền thống tại Bát Tràng | https://commons.wikimedia.org/wiki/File:B%C3%A1t_Tr%C3%A0ng,_t%C6%B0%E1%BB%9Dng_than.JPG | CC BY-SA 4.0, Greenknight dv |
| `ba-xoan-ngo-lang.jpg` | Ngõ nhỏ trong làng gốm | https://commons.wikimedia.org/wiki/File:Mallar%C4%9Da_strateto_en_ceramikista_vila%C4%9Do_B%C3%A1t_Tr%C3%A0ng_(Vjetnamio)_01.jpg | CC BY-SA 4.0, RG72 |
| `ba-xoan-trung-bay.jpg` | Cửa hàng trưng bày sản phẩm gốm Bát Tràng | https://commons.wikimedia.org/wiki/File:Ceramics_shop_in_B%C3%A1t_Tr%C3%A0ng,_Hanoi_(1_March_2018)_51.jpg | CC BY-SA 4.0, Donald Trung |

### 2.4. Chứng nhận demo

| Tên | Nơi cấp | Ngày cấp | Tệp |
| --- | --- | --- | --- |
| Phiếu kiểm tra chất lượng lô men lam – bản demo | Bộ phận kiểm tra nội bộ Lò gốm Bà Xoan | 15/11/2026 | `chung-nhan-chat-luong-ba-xoan-demo.pdf` |
| Giấy xác nhận hộ tham gia không gian triển lãm vCraft – bản demo | Ban quản lý vCraft giả lập | 20/11/2026 | `xac-nhan-ho-ba-xoan-demo.pdf` |

> Hai tệp phải có watermark “DỮ LIỆU DEMO – KHÔNG CÓ GIÁ TRỊ PHÁP LÝ”.

### 2.5. Sản phẩm

| Tên | Danh mục | Giá (VNĐ) | Độc bản? | Mô tả | Lô |
| --- | --- | ---: | --- | --- | --- |
| Bình men lam Liên Ngư | Bình lọ | 1.850.000 | Có | Bình vẽ sen và cá chép bằng nét lam thủ công | BT-2026-0001 |
| Bình dáng tỏi Mây Lam | Bình lọ | 1.450.000 | Có | Dáng cổ cao, họa tiết mây cuộn | BT-2026-0001 |
| Lọ hoa Sen Sớm | Bình lọ | 980.000 | Không | Lọ hoa men trắng, sen lam hai mặt | BT-2026-0001 |
| Chóe Phúc Thọ | Gốm trang trí | 2.400.000 | Có | Chóe nắp nổi, chữ Phúc Thọ viết tay | BT-2026-0001 |
| Đĩa cảnh Cá Chép | Gốm trang trí | 750.000 | Có | Đĩa treo tường đường kính 32 cm | BT-2026-0001 |
| Bộ trà Trúc Lam | Ấm chén | 1.200.000 | Không | Một ấm, sáu chén, họa tiết trúc | BT-2026-0002 |
| Ấm trà Song Ngư | Ấm chén | 680.000 | Không | Ấm men trắng, hai cá lam đối xứng | BT-2026-0002 |
| Cốc trà Hoa Cúc | Ấm chén | 180.000 | Không | Cốc nhỏ vẽ cúc dây | BT-2026-0002 |
| Bát trà Men Rạn | Ấm chén | 220.000 | Không | Bát trà men rạn màu ngà | BT-2026-0002 |
| Hộp trà Hương Đồng | Bát đĩa | 520.000 | Không | Hộp gốm có nắp kín, trang trí đồng lúa | BT-2026-0002 |

### 2.6. Lô sản xuất và các mốc

> Mã lô và mã nguyên liệu theo định dạng docs/03: `BT-2026-0001`…`BT-2026-0004` và `NL-2026-0001`…`NL-2026-0004` dành cho 2 hộ chính; lô sinh bằng factory đánh số từ `0005`. QR token mẫu đúng `CHAR(10)` (chữ thường và số), cố định để in sẵn nhãn QR trước demo (docs/07 mục 14.5).

#### Lô BT-2026-0001 – Bình men lam tháng 11/2026

- Mã: `BT-2026-0001`
- QR token mẫu: `bxml202611`
- Câu chuyện: lô bình lọ vẽ tay, số lượng nhỏ, tập trung họa tiết sen và cá chép.
- Số lượng: `5`; bắt đầu: `2026-11-01`; hoàn thành: `2026-11-14`.
- Trạng thái: `completed`; công khai: `true`; Admin ẩn: `false`.
- Nguyên liệu liên kết: `NL-2026-0002`

| Thứ tự | Công đoạn | Ngày | Mô tả | Ảnh minh họa |
| ---: | --- | --- | --- | --- |
| 1 | Chọn và lọc đất (`chon_dat`) | 01/11/2026 | Loại bỏ sạn, phối trộn đất sét trắng | `ba-xoan-dat-set.jpg` |
| 2 | Nhào đất (`nhao_dat`) | 02/11/2026 | Nhào kỹ để đất đồng nhất, giảm bọt khí | `ba-xoan-dat-set.jpg` |
| 3 | Tạo hình (`tao_hinh`) | 04/11/2026 | Vuốt và chỉnh dáng từng bình | `ba-xoan-tao-hinh.jpg` |
| 4 | Phơi mộc (`phoi_say`) | 06/11/2026 | Phơi chậm trong khu vực thoáng, tránh nứt | `ba-xoan-tao-hinh.jpg` |
| 5 | Vẽ men lam (`ve_hoa_van`) | 09/11/2026 | Vẽ sen, cá chép và mây bằng bút lông | `ba-xoan-tia-gom.jpg` |
| 6 | Tráng men (`trang_men`) | 11/11/2026 | Phủ men trong và làm sạch chân đế | `ba-xoan-xuong.jpg` |
| 7 | Nung và kiểm tra (`nung`) | 14/11/2026 | Nung, làm nguội, phân loại thành phẩm | `ba-xoan-trung-bay.jpg` |

#### Lô BT-2026-0002 – Bộ trà Trúc Lam

- Mã: `BT-2026-0002`
- QR token mẫu: `bxtr202610`
- Câu chuyện: lô ấm chén gia dụng lấy cảm hứng từ bụi trúc ven làng.
- Số lượng: `5`; bắt đầu: `2026-10-05`; hoàn thành: `2026-10-17`.
- Trạng thái: `completed`; công khai: `true`; Admin ẩn: `false`.
- Nguyên liệu liên kết: `NL-2026-0001`

| Thứ tự | Công đoạn | Ngày | Mô tả | Ảnh minh họa |
| ---: | --- | --- | --- | --- |
| 1 | Chuẩn bị đất (`chon_dat`) | 05/10/2026 | Lọc và ủ đất trước khi tạo hình | `ba-xoan-dat-set.jpg` |
| 2 | Tạo ấm và chén (`tao_hinh`) | 07/10/2026 | Tạo từng bộ phận, gắn quai và vòi ấm | `ba-xoan-tao-hinh.jpg` |
| 3 | Sửa mộc (`hoan_thien`) | 09/10/2026 | Tỉa chân, kiểm tra độ cân của nắp | `ba-xoan-tia-gom.jpg` |
| 4 | Vẽ họa tiết (`ve_hoa_van`) | 12/10/2026 | Vẽ thân trúc và lá trúc bằng màu lam | `ba-xoan-xuong.jpg` |
| 5 | Tráng men (`trang_men`) | 14/10/2026 | Tráng men trắng trong | `ba-xoan-khuon-lon.jpg` |
| 6 | Nung và hoàn thiện (`nung`) | 17/10/2026 | Nung, kiểm tra nắp ấm và đóng bộ | `ba-xoan-trung-bay.jpg` |

### 2.7. Lô nguyên liệu

| Mã | `material_type` | Nguồn gốc khai báo demo | Nhà cung cấp demo | Ngày nhận | Số lượng | Mô tả | QR token |
| --- | --- | --- | --- | --- | --- | --- | --- |
| NL-2026-0001 | `dat_set` | Nguồn nguyên liệu trong nước, hồ sơ demo | Hợp tác xã Nguyên liệu Gốm Việt – giả lập | 28/09/2026 | 120 kg | Đất sét trắng đã lọc dùng cho lô ấm chén. | `nlbx202609` |
| NL-2026-0002 | `dat_set` | Nguồn nguyên liệu trong nước, hồ sơ demo | Hợp tác xã Nguyên liệu Gốm Việt – giả lập | 26/10/2026 | 150 kg | Đất sét trắng và cao lanh phối trộn dùng cho lô bình men lam. | `nlbx202610` |

### 2.8. Bài kể chuyện

#### Bài 1: Nét lam không lặp lại

Có những buổi sáng, trước khi xưởng mở cửa, bà Xoan thường đặt vài chiếc bình mộc lên bàn rồi đứng nhìn rất lâu. Bề mặt gốm lúc ấy chưa có màu sắc, chỉ mang sắc đất nhạt và những dấu tay còn sót lại từ công đoạn tạo hình. Với bà, đó không phải một khoảng trống cần lấp đầy thật nhanh, mà là nơi người thợ phải lắng nghe dáng bình trước khi đặt nét cọ đầu tiên.

Màu lam được chuẩn bị thành nhiều độ đậm nhạt. Nét chính phải đủ chắc để giữ hình, còn nét phụ cần nhẹ để tạo khoảng thở. Trên cùng một họa tiết sen, có chiếc bình mang cánh hoa mở rộng, có chiếc chỉ giữ một nụ nhỏ bên mép nước. Cá chép cũng không bao giờ có dáng bơi giống hệt nhau. Bà không dùng bản in để sao chép hoàn toàn, bởi sự khác biệt nhỏ giữa từng nét cọ chính là dấu vết của bàn tay người làm.

Khi nét vẽ hoàn thành, màu lam trông còn xám và khô. Chỉ sau khi phủ men rồi đi qua nhiệt độ nung phù hợp, sắc lam mới hiện rõ dưới lớp men trong. Đó cũng là lúc người thợ biết sản phẩm có giữ được ý đồ ban đầu hay không. Một nét quá dày có thể trở nên nặng, một vùng men không đều có thể làm thay đổi cả bố cục.

Lô `BT-2026-0001` được ghi lại từng công đoạn để người xem hiểu rằng một chiếc bình không chỉ được tạo nên ở khoảnh khắc cuối cùng. Từ đất, dáng, nét vẽ đến lửa nung, mỗi bước đều để lại một phần câu chuyện. Vì được vẽ tay, những sản phẩm độc bản trong lô có thể gần nhau về chủ đề nhưng không bao giờ hoàn toàn giống nhau.

> Bài viết và nhân vật là dữ liệu hư cấu phục vụ demo vCraft.

#### Bài 2: Một ngày bên bàn xoay

Ngày làm việc trong câu chuyện của lò Bà Xoan bắt đầu từ lúc ánh sáng vừa đủ rõ để nhìn bề mặt đất. Đất đã được lọc và ủ từ trước được cắt thành từng phần, sau đó nhào lại để khối đất đồng nhất và hạn chế bọt khí. Nếu đất quá khô, thành sản phẩm dễ nứt; nếu quá mềm, dáng vừa dựng lên có thể nhanh chóng sụp xuống.

Người thợ đặt khối đất vào giữa bàn xoay. Công đoạn đầu tiên không phải tạo dáng mà là đưa đất về đúng tâm. Hai bàn tay giữ chắc, bàn xoay chuyển đều, khối đất dần đứng ổn định. Từ đó, ngón tay mở lòng sản phẩm, nâng thành và điều chỉnh độ dày. Một chiếc cốc nhỏ có thể thành hình nhanh, nhưng bình cổ cao cần nhiều lần nâng đất và nghỉ tay để giữ dáng cân đối.

Sau khi rời bàn xoay, sản phẩm chưa thể vẽ hoặc tráng men ngay. Gốm mộc phải được hong khô từ từ, rồi sửa chân và làm nhẵn những vị trí nối. Với ấm trà, vòi, quai và nắp được tạo riêng, sau đó gắn lại khi độ ẩm của các bộ phận tương đối đồng đều. Chỉ một sai lệch nhỏ ở nắp ấm cũng có thể khiến cả bộ không đạt yêu cầu.

Buổi chiều, các sản phẩm đủ khô được chuyển sang khu trang trí. Một số chiếc thuộc lô `BT-2026-0002` được vẽ trúc lam; số khác giữ nền men rạn đơn giản. Mỗi mốc đều được chụp ảnh và ghi ngày trước khi chuyển sang công đoạn tiếp theo.

Nhật ký sản xuất không làm đôi tay người thợ bớt thủ công. Nó giúp người mua nhìn thấy thời gian, sự kiên nhẫn và trách nhiệm nằm phía sau một sản phẩm tưởng như rất quen thuộc. Khi quét QR, khách không chỉ thấy chiếc ấm đã hoàn thiện mà còn thấy hành trình của đất qua từng ngày trong xưởng.

> Bài viết và nhân vật là dữ liệu hư cấu phục vụ demo vCraft.

#### Bài 3: Giữ nét riêng trong từng chiếc bình

Trong câu chuyện demo, Bà Xoan chọn một dáng bình phù hợp trước khi nghĩ đến họa tiết. Đường nét của hoa sen và cá chép được phác bằng tay để mỗi chiếc bình có một điểm khác biệt, dù cùng thuộc một lô sản xuất.

Sau khi vẽ, sản phẩm được phủ men và đưa đi nung. Xưởng ghi lại các bước bằng ngày tháng và ảnh minh họa để khách có thể theo dõi hành trình của chiếc bình qua mã QR.

> Bài viết và nhân vật là dữ liệu hư cấu phục vụ demo vCraft.
## 3. Xưởng gốm Ông Lý

> **Dữ liệu hư cấu phục vụ demo:** Ông Lý, xưởng, địa chỉ, sản phẩm, chứng nhận và các lô bên dưới không đại diện cho cơ sở có thật. Ảnh Wikimedia chỉ minh họa hoạt động gốm tại Bát Tràng.

### 3.1. Thông tin chung

- Tên hộ: Xưởng gốm Ông Lý
- Slug: `xuong-gom-ong-ly`
- Chủ hộ demo: Trần Văn Lý
- Năm bắt đầu theo câu chuyện demo: 2016
- Địa chỉ demo: Khu sản xuất mới Bát Tràng, Hà Nội
- Tọa độ demo: `20.9758, 105.9147`
- Giờ mở cửa: 08:00–18:00, thứ Hai đến thứ Bảy
- Mở cửa đón khách: Có, cần đặt lịch với đoàn trên 10 người
- Hoạt động: tham quan dây chuyền, thiết kế cốc theo logo, xem in thử
- Giá trải nghiệm demo: 150.000 VNĐ/người
- Danh mục chính: Quà tặng in logo, Ấm chén, Bình lọ, Gốm trang trí
- Phong cách: hiện đại, tối giản, có khả năng cá nhân hóa và nhận đơn sỉ

### 3.2. Câu chuyện xưởng

Theo câu chuyện demo, ông Lý lớn lên trong gia đình có người làm gốm nhưng lựa chọn mở xưởng riêng vào năm 2016. Thay vì tập trung vào sản phẩm độc bản, xưởng hướng đến quà tặng doanh nghiệp và những đơn hàng cần chất lượng đồng đều. Sản phẩm chủ lực là cốc, bình nước, bộ trà và hộp quà có thể in logo hoặc thông điệp riêng.

Xưởng chia quy trình thành các công đoạn rõ ràng: duyệt mẫu, chuẩn bị nguyên liệu, tạo hình, nung sơ bộ, trang trí, phủ men, nung hoàn thiện và kiểm tra. Mỗi đơn hàng có mẫu chuẩn để đối chiếu màu sắc, kích thước và vị trí logo. Các sản phẩm lỗi được tách khỏi lô trước khi đóng gói.

Điểm nhấn trong kịch bản demo là yêu cầu 5.000 cốc in logo của Trường Đại học Công nghệ. Ông Lý không nhận toàn bộ đơn một mình mà chào giá cho một phần số lượng. Hệ thống vCraft cho phép người mua phân bổ phần còn lại cho các hộ phù hợp khác, đồng thời liên kết sản phẩm hoàn thành với lô và nhật ký sản xuất.

Câu chuyện Ông Lý đại diện cho hướng phát triển hiện đại: vẫn dựa trên nghề gốm nhưng tăng khả năng chuẩn hóa, phối hợp nhiều hộ và truy xuất tiến độ bằng dữ liệu số.

### 3.3. Ảnh xưởng minh họa

| Tệp dự kiến | Mô tả | Nguồn | Giấy phép |
| --- | --- | --- | --- |
| `ong-ly-van-chuyen.jpg` | Vận chuyển sản phẩm gốm | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village1.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-tao-hinh.jpg` | Thợ tạo hình thủ công | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village10.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-cong-doan-11.jpg` | Công đoạn sản xuất minh họa | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village11.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-cong-doan-12.jpg` | Chuẩn bị sản phẩm trước nung | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village12.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-cong-doan-13.jpg` | Kiểm tra sản phẩm | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village13.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-cong-doan-14.jpg` | Sản phẩm trong xưởng | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village14.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-cong-doan-15.jpg` | Hoàn thiện gốm | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village15.jpg | CC BY-SA 4.0, Steven C. Price |
| `ong-ly-cong-doan-16.jpg` | Thành phẩm minh họa | https://commons.wikimedia.org/wiki/File:Bat-Trang-Ceramic-Village16.jpg | CC BY-SA 4.0, Steven C. Price |

### 3.4. Chứng nhận demo

| Tên | Nơi cấp | Ngày cấp | Tệp |
| --- | --- | --- | --- |
| Phiếu kiểm tra mẫu cốc quà tặng – bản demo | Bộ phận kiểm tra nội bộ Xưởng Ông Lý | 18/11/2026 | `kiem-tra-mau-coc-ong-ly-demo.pdf` |
| Xác nhận tham gia mạng lưới hộ sản xuất vCraft – bản demo | Ban quản lý vCraft giả lập | 20/11/2026 | `xac-nhan-ong-ly-demo.pdf` |

> Các tệp phải có watermark “DỮ LIỆU DEMO – KHÔNG CÓ GIÁ TRỊ PHÁP LÝ”.

### 3.5. Sản phẩm

| Tên | Danh mục | Giá (VNĐ) | Độc bản? | Mô tả | Lô |
| --- | --- | ---: | --- | --- | --- |
| Cốc logo Dáng Trụ | Quà tặng in logo | 95.000 | Không | Cốc trắng tối giản, nhận in logo | BT-2026-0003 |
| Cốc Quai Vuông | Ấm chén | 110.000 | Không | Cốc quà tặng có quai vuông | BT-2026-0003 |
| Cốc Men Xanh Rêu | Quà tặng in logo | 125.000 | Không | Cốc men mờ, logo một màu | BT-2026-0003 |
| Cốc Espresso Mini | Ấm chén | 75.000 | Không | Cốc nhỏ dùng cho bộ quà tặng | BT-2026-0003 |
| Bình nước Office | Bình lọ | 320.000 | Không | Bình có nắp, thiết kế cho văn phòng | BT-2026-0003 |
| Bộ trà Doanh Nghiệp | Ấm chén | 1.450.000 | Không | Một ấm, sáu chén và hộp quà | BT-2026-0004 |
| Bộ quà Tri Ân | Quà tặng in logo | 890.000 | Không | Hai cốc, khay và hộp giấy | BT-2026-0004 |
| Hộp trà Logo Nổi | Quà tặng in logo | 540.000 | Không | Hộp gốm nắp kín, logo dập nổi | BT-2026-0004 |
| Đĩa lưu niệm Kỷ niệm | Quà tặng in logo | 380.000 | Không | Đĩa trưng bày in thông điệp | BT-2026-0004 |
| Chậu cây Mini Office | Gốm trang trí | 160.000 | Không | Chậu nhỏ cho bàn làm việc | BT-2026-0004 |

### 3.6. Lô sản xuất

#### Lô BT-2026-0003 – Cốc logo tháng 11/2026

- Mã: `BT-2026-0003`
- QR token mẫu: `ollogo2611`
- Tên lô: Cốc logo tháng 11/2026; câu chuyện: sản xuất thử cốc in logo theo mẫu chuẩn trước khi nhận một phần đơn hàng lớn.
- Mục tiêu demo: sản xuất thử 500 cốc trước khi nhận một phần đơn 5.000 cốc.
- Số lượng: `500`; bắt đầu: `2026-11-02`; hoàn thành: `2026-11-15`.
- Trạng thái: `completed`; công khai: `true`; Admin ẩn: `false`.
- Nguyên liệu: `NL-2026-0004`

| Thứ tự | Công đoạn | Ngày | Mô tả | Ảnh |
| ---: | --- | --- | --- | --- |
| 1 | Duyệt mẫu (`khac`) | 02/11/2026 | Chốt dáng cốc, màu men và vị trí logo | `ong-ly-cong-doan-11.jpg` |
| 2 | Chuẩn bị nguyên liệu (`chon_dat`) | 03/11/2026 | Kiểm tra đất và phối liệu | `ong-ly-cong-doan-12.jpg` |
| 3 | Tạo hình (`tao_hinh`) | 05/11/2026 | Tạo thân cốc và gắn quai | `ong-ly-tao-hinh.jpg` |
| 4 | Nung sơ bộ (`nung`) | 08/11/2026 | Nung mộc và loại sản phẩm biến dạng | `ong-ly-cong-doan-13.jpg` |
| 5 | Trang trí logo (`ve_hoa_van`) | 10/11/2026 | Căn vị trí logo theo mẫu đã duyệt | `ong-ly-cong-doan-14.jpg` |
| 6 | Phủ men và nung (`trang_men`) | 12/11/2026 | Phủ men, nung hoàn thiện | `ong-ly-cong-doan-15.jpg` |
| 7 | Kiểm tra, đóng gói (`hoan_thien`) | 15/11/2026 | Kiểm tra màu, quai, logo và đóng thùng | `ong-ly-cong-doan-16.jpg` |

#### Lô BT-2026-0004 – Bộ quà doanh nghiệp

- Mã: `BT-2026-0004`
- QR token mẫu: `olgift2610`
- Tên lô: Bộ quà doanh nghiệp; câu chuyện: hoàn thiện bộ quà có logo theo mẫu đã duyệt, ghép đủ sản phẩm đạt chuẩn trước khi đóng hộp.
- Số lượng: `5`; bắt đầu: `2026-10-03`; hoàn thành: `2026-10-16`.
- Trạng thái: `completed`; công khai: `true`; Admin ẩn: `false`.
- Nguyên liệu: `NL-2026-0003`

| Thứ tự | Công đoạn | Ngày | Mô tả | Ảnh |
| ---: | --- | --- | --- | --- |
| 1 | Duyệt thiết kế (`khac`) | 03/10/2026 | Chốt bộ hai cốc, khay và hộp | `ong-ly-cong-doan-11.jpg` |
| 2 | Tạo hình (`tao_hinh`) | 05/10/2026 | Tạo từng chi tiết của bộ quà | `ong-ly-tao-hinh.jpg` |
| 3 | Sửa mộc (`hoan_thien`) | 08/10/2026 | Làm nhẵn, kiểm tra kích thước | `ong-ly-cong-doan-12.jpg` |
| 4 | Trang trí (`ve_hoa_van`) | 10/10/2026 | Thêm logo và thông điệp | `ong-ly-cong-doan-14.jpg` |
| 5 | Nung hoàn thiện (`nung`) | 13/10/2026 | Nung men theo mẻ | `ong-ly-cong-doan-15.jpg` |
| 6 | Ghép bộ, đóng hộp (`hoan_thien`) | 16/10/2026 | Ghép sản phẩm đạt chuẩn vào hộp quà | `ong-ly-cong-doan-16.jpg` |

### 3.7. Lô nguyên liệu

| Mã | `material_type` | Nguồn gốc khai báo demo | Nhà cung cấp demo | Ngày nhận | Số lượng | Mô tả | QR token |
| --- | --- | --- | --- | --- | --- | --- | --- |
| NL-2026-0003 | `dat_set` | Nguồn trong nước, hồ sơ demo | Công ty Nguyên liệu Gốm Mới – giả lập | 25/09/2026 | 180 kg | Đất sét phối liệu dùng cho bộ quà doanh nghiệp. | `nlol202609` |
| NL-2026-0004 | `dat_set` | Nguồn trong nước, hồ sơ demo | Công ty Nguyên liệu Gốm Mới – giả lập | 27/10/2026 | 600 kg | Đất sét trắng dùng cho lô cốc in logo. | `nlol202610` |

### 3.8. Bài kể chuyện

#### Bài 1: Từ một chiếc cốc mẫu đến đơn hàng lớn

Một đơn hàng quà tặng không bắt đầu bằng hàng nghìn sản phẩm mà bắt đầu từ một chiếc cốc mẫu. Trong câu chuyện demo của xưởng Ông Lý, khách hàng gửi logo, màu nhận diện và mục đích sử dụng. Xưởng kiểm tra khả năng thể hiện logo trên bề mặt cong, sau đó đề xuất kích thước, vị trí và màu men phù hợp.

Mẫu đầu tiên được tạo để kiểm tra dáng cốc, độ thoải mái của quai và khả năng giữ màu sau nung. Nếu logo quá gần miệng hoặc đáy, bố cục sẽ mất cân đối. Nếu nét quá nhỏ, chi tiết có thể không còn rõ sau khi phủ men. Khách hàng chỉ xác nhận sản xuất khi mẫu thực tế đạt yêu cầu.

Khi chuyển sang số lượng lớn, mỗi công đoạn cần một chuẩn đối chiếu. Sản phẩm được kiểm tra kích thước, màu men, vị trí logo và khuyết tật bề mặt. Những chiếc không đạt bị tách khỏi lô. Mỗi mẻ nung được ghi ngày và ảnh để xác định sản phẩm thuộc giai đoạn nào.

Với đơn 5.000 cốc trong kịch bản vCraft, xưởng Ông Lý chào nhận một phần thay vì toàn bộ. Các hộ khác có thể nhận phần còn lại. Cách phân bổ này giúp tận dụng năng lực của nhiều xưởng nhưng vẫn giữ số lượng và thời hạn chung. Nhật ký lô và QR tạo ra một đầu mối để người mua kiểm tra hành trình sản xuất.

> Nội dung và nhân vật là dữ liệu hư cấu phục vụ demo.

#### Bài 2: Chuẩn hóa không làm mất dấu tay người thợ

Xưởng hiện đại thường được nhắc tới bằng những từ như quy trình, mẫu chuẩn và kiểm tra chất lượng. Tuy nhiên, trong sản xuất gốm, chuẩn hóa không đồng nghĩa với việc loại bỏ hoàn toàn bàn tay người thợ. Đất vẫn cần được cảm nhận về độ ẩm; quai cốc vẫn cần được gắn và sửa; bề mặt vẫn cần được kiểm tra trước khi phủ men.

Theo câu chuyện demo, xưởng Ông Lý dùng mẫu chuẩn để các sản phẩm trong cùng một đơn hàng không chênh lệch quá lớn. Mẫu quy định kích thước, màu sắc và vị trí logo, nhưng người thợ vẫn xử lý từng sản phẩm ở nhiều công đoạn. Chính vì vậy, kiểm tra giữa các bước quan trọng hơn việc chỉ nhìn thành phẩm cuối cùng.

Nếu một chiếc cốc bị lệch dáng từ lúc tạo hình, việc in logo chính xác cũng không thể làm nó đạt chuẩn. Nếu sản phẩm chưa khô đều, quá trình nung có thể tạo vết nứt. Mỗi mốc trong nhật ký sản xuất giúp xưởng phát hiện vấn đề sớm và giải thích nguyên nhân khi một phần lô không đạt.

vCraft ghi lại cả phần thủ công và phần quản lý. Người xem có thể thấy ảnh của từng giai đoạn, nguồn nguyên liệu, ngày nung và các sản phẩm thuộc cùng lô. Nhờ đó, một đơn hàng số lượng lớn không trở thành một khối dữ liệu vô danh; nó vẫn cho thấy những công đoạn và con người đứng phía sau.

> Nội dung và nhân vật là dữ liệu hư cấu phục vụ demo.

#### Bài 3: Một lô quà tặng có thể truy xuất

Trong kịch bản demo, xưởng Ông Lý chuẩn bị mẫu cốc có logo để khách xem trước. Khi mẫu được thống nhất, xưởng ghi lại các công đoạn tạo hình, trang trí và nung theo từng mốc của lô sản xuất.

Thông tin nguyên liệu và ảnh minh họa được gắn với nhật ký lô. Người mua có thể mở trang truy xuất để xem hành trình sản xuất, còn việc phân bổ số lượng giữa các hộ được theo dõi qua yêu cầu báo giá.

> Nội dung và nhân vật là dữ liệu hư cấu phục vụ demo.

## 4. Các hộ phụ

> Toàn bộ tên hộ và dữ liệu trong bảng là hư cấu phục vụ seed/demo.

| Tên hộ | Slug | Vĩ độ | Kinh độ | Danh mục | Mở cửa? | Ảnh |
| --- | --- | ---: | ---: | --- | --- | --- |
| Gốm An Nhiên | `gom-an-nhien` | 20.9781 | 105.9127 | Gốm trang trí | Có | `ho-phu-an-nhien.jpg` |
| Xưởng Minh Châu | `xuong-minh-chau` | 20.9776 | 105.9152 | Bình lọ | Không | `ho-phu-minh-chau.jpg` |
| Gốm Mộc Hà | `gom-moc-ha` | 20.9752 | 105.9121 | Ấm chén | Có | `ho-phu-moc-ha.jpg` |
| Lò gốm Phúc Thành | `lo-gom-phuc-thanh` | 20.9744 | 105.9145 | Đồ thờ cúng | Không | `ho-phu-phuc-thanh.jpg` |
| Gốm Lam Việt | `gom-lam-viet` | 20.9762 | 105.9161 | Bình lọ, Quà tặng in logo | Có | `ho-phu-lam-viet.jpg` |
| Xưởng Tre Đất | `xuong-tre-dat` | 20.9790 | 105.9140 | Bát đĩa | Có | `ho-phu-tre-dat.jpg` |
| Gốm Hồng Sa | `gom-hong-sa` | 20.9733 | 105.9132 | Gốm trang trí | Không | `ho-phu-hong-sa.jpg` |
| Nhà gốm Bình Minh | `nha-gom-binh-minh` | 20.9801 | 105.9157 | Ấm chén, Quà tặng in logo | Có | `ho-phu-binh-minh.jpg` |

Tám ảnh `ho-phu-*.jpg` hiện tạm dùng lại lần lượt tám nguồn ảnh `ba-xoan-*.jpg` theo D21. Tác giả, giấy phép và URL nguồn của từng tệp được ghi đầy đủ trong `database/seeders/images/manifest.json` và `CREDITS.md`; các ảnh này sẽ được thay bằng nguồn riêng ở S3-5.

## 5. Câu hỏi linh thú

> Các câu hỏi 1–20 dùng kiến thức làng nghề từ nguồn S01–S05. Câu 21–30 dùng yêu cầu nghiệp vụ của dự án.

| # | Câu hỏi | A | B | C | D | Đáp án | Gợi ý 1–4 | Giải thích | Nguồn |
| ---: | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | Bát Tràng nổi tiếng với nghề gì? | Dệt lụa | Làm gốm | Đúc đồng | Làm giấy | B | Đất và lửa / Có lò nung / Tạo bát bình / Làm gốm | Bát Tràng là làng nghề gốm truyền thống | S01 |
| 2 | Làng Bát Tràng nằm bên dòng sông nào? | Sông Hồng | Sông Đà | Sông Mã | Sông Lam | A | Sông lớn ở Hà Nội / Màu phù sa / Chảy qua Thủ đô / Sông Hồng | Làng nằm bên bờ sông Hồng | S05 |
| 3 | Theo tư liệu du lịch, thợ gốm di cư tới Bát Tràng từ đâu? | Bồ Bát | Vạn Phúc | Đông Hồ | Đồng Kỵ | A | Một làng gốm cổ / Thuộc Ninh Bình / Có chữ Bồ / Bồ Bát | Tư liệu ghi các dòng họ từ Bồ Bát đến lập nghiệp | S01 |
| 4 | Nguồn nguyên liệu được nhắc tới khi hình thành làng là gì? | Đá vôi | Đất sét trắng | Cát biển | Than đá | B | Dùng tạo hình / Có tính dẻo / Màu trắng / Đất sét trắng | Đất sét trắng phù hợp làm gốm | S01 |
| 5 | Men lam thường gợi màu nào? | Xanh lam | Đỏ | Vàng | Đen | A | Màu của trời / Có chữ lam / Xanh / Xanh lam | Men lam tạo sắc xanh đặc trưng | S02 |
| 6 | Men rạn có đặc điểm dễ nhận biết nào? | Bề mặt có vân rạn | Luôn màu đỏ | Không cần nung | Làm bằng gỗ | A | Nhìn bề mặt / Có các đường nhỏ / Giống vết nứt / Vân rạn | Men rạn có mạng vân trên bề mặt | S02 |
| 7 | Công đoạn nào tạo dáng ban đầu cho sản phẩm? | Vuốt hoặc tạo hình | Đóng gói | Quét QR | Giao hàng | A | Trước khi phơi / Làm với đất / Dùng bàn xoay / Tạo hình | Đất được tạo hình trước khi phơi và nung | S03 |
| 8 | Vì sao sản phẩm mộc cần được phơi? | Giảm độ ẩm trước nung | Tăng trọng lượng | Đổi thành kim loại | In QR | A | Liên quan nước / Trước khi vào lò / Tránh nứt / Giảm ẩm | Phơi giúp sản phẩm khô ổn định trước nung | S03 |
| 9 | Công đoạn dùng nhiệt độ cao là gì? | Nung | Vẽ | Đóng gói | Chụp ảnh | A | Cần lò / Có lửa / Làm gốm cứng / Nung | Nung làm sản phẩm gốm đạt độ cứng | S03 |
| 10 | Du khách có thể trải nghiệm gì ở Bát Tràng? | Vuốt và vẽ gốm | Trượt tuyết | Lặn biển | Hái chè | A | Làm bằng tay / Dùng đất / Trang trí sản phẩm / Vuốt gốm | Trải nghiệm làm và trang trí gốm là hoạt động phổ biến | S02 |
| 11 | Dòng gốm nào được nhắc tới trong lịch sử Bát Tràng? | Hoa lam | Pha lê | Nhựa | Cao su | A | Có họa tiết xanh / Dùng men / Chữ lam / Hoa lam | Hoa lam là một dòng gốm tiêu biểu | S02 |
| 12 | Điều gì làm sản phẩm vẽ tay có thể khác nhau? | Nét cọ thủ công | Mã vạch | Hộp giấy | Phí vận chuyển | A | Do bàn tay / Không in giống hệt / Liên quan trang trí / Nét cọ | Nét vẽ thủ công tạo khác biệt nhỏ giữa sản phẩm | S02 |
| 13 | Bát Tràng thuộc khu vực nào của Hà Nội? | Gia Lâm | Ba Vì | Sóc Sơn | Mỹ Đức | A | Phía đông Hà Nội / Gần sông Hồng / Hai âm tiết / Gia Lâm | Bát Tràng thuộc khu vực Gia Lâm | S01 |
| 14 | Sản phẩm nào phù hợp với nghề gốm? | Bình hoa | Khăn lụa | Tranh giấy | Nón lá | A | Dùng đất / Có men / Có thể cắm hoa / Bình hoa | Bình hoa là sản phẩm gốm phổ biến | S03 |
| 15 | Trước khi nung, nghệ nhân có thể trang trí bằng cách nào? | Vẽ họa tiết | Đóng băng | Mạ động cơ | Dệt sợi | A | Dùng bút / Trên bề mặt gốm / Tạo hoa văn / Vẽ | Họa tiết có thể được vẽ trước công đoạn nung phù hợp | S02 |
| 16 | Nghề gốm Bát Tràng có lịch sử khoảng bao lâu? | Hơn 700 năm | 20 năm | 50 năm | 100 năm | A | Nhiều thế kỷ / Có từ thời phong kiến / Trên bảy thế kỷ / Hơn 700 năm | Nguồn văn hóa số mô tả bề dày hơn 700 năm | S03 |
| 17 | Chợ gốm có vai trò gì? | Trưng bày và giao thương | Nuôi thủy sản | Trồng lúa | Khai thác đá | A | Có nhiều sản phẩm / Khách tham quan / Mua bán / Trưng bày | Chợ gốm là nơi giới thiệu và mua bán sản phẩm | S01 |
| 18 | Vì sao cần ghi nguồn cho truyền thuyết tổ nghề? | Có nhiều dị bản | Chỉ có một bản duy nhất | Không ai kể | Vì là dữ liệu mật | A | Chuyện dân gian / Nguồn kể khác nhau / Không nên khẳng định tuyệt đối / Nhiều dị bản | Các tư liệu ghi những cách kể khác nhau | S01, S04, S05 |
| 19 | Hình thức nào giúp giữ câu chuyện của một lô gốm? | Nhật ký sản xuất | Xóa dữ liệu | Chỉ ghi giá | Không chụp ảnh | A | Ghi từng bước / Có ngày và ảnh / Theo vòng đời / Nhật ký | Nhật ký lưu các mốc và bằng chứng của lô | docs/01-yeu-cau.md |
| 20 | Ảnh minh họa dùng trong dự án cần điều gì? | Nguồn và giấy phép | Không cần tác giả | Lấy tùy ý | Xóa nguồn | A | Tôn trọng bản quyền / Có URL / Có loại giấy phép / Ghi nguồn | Ảnh phải có nguồn và quyền sử dụng rõ ràng | docs/08-noi-dung-mau.md |
| 21 | QR của sản phẩm được lấy từ đâu? | Lô sản xuất cha | Người mua | Tin tức | Bản đồ | A | Sản phẩm thuộc một lô / Dùng chung mã / Truy xuất quy trình / Lô cha | Các sản phẩm cùng lô dùng chung QR | T02 |
| 22 | Một lô muốn công khai cần ít nhất bao nhiêu mốc? | 1 | 2 | 3 | 10 | C | Nhiều hơn hai / Theo C04 / Số nhỏ nhất hợp lệ / 3 | C04 yêu cầu ít nhất 3 mốc | C04 |
| 23 | Mỗi mốc công khai cần ít nhất gì? | Một ảnh | Một video | Một tài khoản | Một chào giá | A | Bằng chứng / Tệp hình / Cho người xem / Ảnh | Mỗi mốc cần ít nhất một ảnh chứng minh | C04 |
| 24 | Lô công khai phải liên kết ít nhất một gì? | Lô nguyên liệu | Tin tức | Câu hỏi | Tài khoản buyer | A | Nguồn đất / Truy xuất đầu vào / Material batch / Lô nguyên liệu | Lô cần có nguồn nguyên liệu liên kết | C04 |
| 25 | Ai được tạo lô sản xuất của xưởng? | Nghệ nhân của hộ | Khách chưa đăng nhập | Bất kỳ người nào | Linh thú | A | Có đăng nhập / Vai trò artisan / Thuộc xưởng / Nghệ nhân | Khu `/xuong` dành cho vai trò artisan | A05 |
| 26 | Ảnh upload được xử lý thành bao nhiêu kích thước? | 1 | 2 | 3 | 8 | C | Thumb và các bản lớn hơn / Theo T08 / Ba loại / 3 | ImageService tạo thumb, medium và large | T08 |
| 27 | Kích thước thumb dự kiến là bao nhiêu? | 400px | 4.000px | 40px | 8.000px | A | Ảnh danh sách / Nhỏ hơn medium / Ba chữ số / 400px | Thumb rộng tối đa 400px | T08 |
| 28 | Khi nghệ nhân A sửa sản phẩm của hộ B thì kết quả nào đúng? | Thành công | 403 | 200 | Tự chuyển chủ | B | Kiểm tra quyền / Forbidden / Mã ba chữ số / 403 | Server phải chặn truy cập không thuộc quyền sở hữu | TC14 |
| 29 | Người mua có thể chia đơn 5.000 cốc cho nhiều hộ không? | Có | Không | Chỉ Admin mua | Chỉ khách vãng lai | A | Mục tiêu điều phối / Nhiều chào giá / Tổng đủ 5.000 / Có | Hệ thống hỗ trợ nhiều hộ cùng thực hiện đơn lớn | G06 |
| 30 | Khách chưa đăng nhập có xem landing truy xuất được không? | Có | Không | Chỉ vào ban đêm | Chỉ khi là Admin | A | Trang công khai / Quét QR / Không cần tài khoản / Có | Khách được xem thông tin công khai mà không đăng nhập | B06, B07 |
## 6. Danh mục nguồn

| Mã | Tên nguồn | URL | Ngày truy cập | Nội dung sử dụng |
| --- | --- | --- | --- | --- |
| S01 | Cơ sở dữ liệu ngành Du lịch – Làng gốm Bát Tràng | https://csdl.vietnamtourism.gov.vn/dest/?item=198 | 30/11/2026 | Quá trình hình thành, các dòng họ khai nghề |
| S02 | Sở Văn hóa và Thể thao Hà Nội – Gốm sứ Bát Tràng | https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/ | 30/11/2026 | Lịch sử, dòng men, giao thương và trải nghiệm |
| S03 | Kho dữ liệu Văn hóa số Quốc gia – Làng nghề Gốm Bát Tràng | https://dt.gov.vn/data/gom-bat-trang | 30/11/2026 | Tọa độ WGS84 và thông tin tổng quan |
| S04 | Tra cứu Văn hóa và Thư viện Hà Nội – Cụ tổ nghề Nguyễn Minh Tràng | https://tracuu.ttvanhoavathuvien.hanoi.gov.vn/tai-lieu-chi-tiet/cu-to-nghe-gom-nguyen-minh-trang--vu-thanh-son-58554.html | 30/11/2026 | Dị bản về cụ tổ nghề |
| S05 | Sở Văn hóa và Thể thao Hà Nội – Hội làng Bát Tràng | https://sovhttdl.hanoi.gov.vn/hoi-lang-bat-trang/ | 30/11/2026 | Lịch sử cộng đồng, dòng họ và hội làng |
| S06 | OpenStreetMap – khu vực Bát Tràng | https://www.openstreetmap.org/#map=16/20.9765/105.9139 | 30/11/2026 | Tham chiếu trực quan đường bao bản đồ |
| S07 | Wikimedia Commons – ảnh của Steven C. Price | https://commons.wikimedia.org/wiki/Category:B%C3%A1t_Tr%C3%A0ng_porcelain | 01/12/2026 | Ảnh minh họa xưởng Ông Lý, CC BY-SA 4.0 |
| S08 | Wikimedia Commons – ảnh của Charles Haynes và các tác giả khác | https://commons.wikimedia.org/wiki/Category:B%C3%A1t_Tr%C3%A0ng_porcelain | 01/12/2026 | Ảnh minh họa xưởng Bà Xoan; giấy phép ghi tại từng trang tệp |
