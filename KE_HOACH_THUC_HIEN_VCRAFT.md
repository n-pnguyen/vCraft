# Kế hoạch thực hiện dự án vCraft

> Tài liệu được xây dựng từ đề bài trong [`vCraft.pdf`](./vCraft.pdf). Đây là kế hoạch và đặc tả triển khai đề xuất; đề bài không bắt buộc một ngôn ngữ, framework hay cơ sở dữ liệu cụ thể.

## 1. Tổng quan

**Tên học phần:** INT3306 – Phát triển ứng dụng web  
**Tên sản phẩm:** vCraft – Triển lãm số làng nghề  
**Mục tiêu:** Xây dựng website giới thiệu làng nghề và nghệ nhân, trưng bày sản phẩm thủ công, công khai quy trình sản xuất để truy xuất nguồn gốc, đồng thời hỗ trợ tiếp nhận và phân phối đơn đặt hàng số lượng lớn.

Khác với website chỉ tập trung bán lẻ, vCraft tập trung vào câu chuyện của nghệ nhân, sản phẩm độc bản, chứng cứ về quá trình làm nghề và kết nối nhu cầu mua buôn với nhiều hộ gia đình.

## 2. Mục tiêu và phạm vi

### 2.1. Mục tiêu

- Giúp khách tham quan khám phá làng nghề, nghệ nhân và sản phẩm qua bản đồ và các trang nội dung trực quan.
- Cung cấp trang hồ sơ riêng cho mỗi nghệ nhân/hộ gia đình để kể chuyện, giới thiệu sản phẩm và xưởng.
- Ghi nhận các mốc sản xuất, hình ảnh chứng minh và mã QR theo lô để người mua truy xuất nguồn gốc.
- Cho phép người mua gửi yêu cầu báo giá theo số lượng, nhận báo giá và theo dõi tiến độ.
- Hỗ trợ Ban quản lý (BQL) xem yêu cầu, phân bổ đơn hàng lớn cho các hộ phù hợp và theo dõi việc thực hiện.
- Tối ưu ảnh tải lên để trang nhiều hình ảnh vẫn hiển thị nhanh trên thiết bị di động.

### 2.2. Phạm vi MVP

**Bao gồm:**

1. Trang giới thiệu và danh sách làng nghề.
2. Bản đồ tương tác, ghim vị trí xưởng/làng nghề và popup thông tin ngắn.
3. Hồ sơ nghệ nhân/hộ gia đình, danh mục và chi tiết sản phẩm.
4. Quản lý lô sản xuất, các mốc quy trình, hình ảnh và QR truy xuất nguồn gốc.
5. Tài khoản và phân quyền khách tham quan/người mua, nghệ nhân và BQL.
6. Gửi yêu cầu báo giá, tiếp nhận/chào giá, chấp nhận và theo dõi đơn.
7. Màn hình BQL để duyệt nội dung, phân bổ yêu cầu cho nhiều hộ và theo dõi tiến độ.
8. Tải ảnh, thay đổi kích thước/nén ảnh ở backend.

**Chưa mặc định thuộc MVP (chỉ làm khi giảng viên/nhóm xác nhận):**

- Thanh toán trực tuyến, vận chuyển và đối soát.
- Chat thời gian thực, thông báo SMS/email tự động.
- Đánh giá/xếp hạng người bán.
- Ứng dụng di động riêng.
- Tự động hóa việc chia đơn bằng thuật toán.

## 3. Vai trò và quyền hạn

| Vai trò | Quyền và trách nhiệm chính |
|---|---|
| Khách tham quan (Tourist) | Xem nội dung công khai, tìm làng nghề trên bản đồ, xem hồ sơ nghệ nhân/sản phẩm và quét QR để xem thông tin lô. |
| Người mua (Buyer) | Có quyền của khách tham quan; tạo yêu cầu báo giá, xem báo giá, chấp nhận một phương án và theo dõi đơn của mình. |
| Nghệ nhân/hộ gia đình (Artisan) | Quản lý hồ sơ, xưởng, sản phẩm; nhận yêu cầu được phân công; gửi báo giá; cập nhật lô và mốc sản xuất được giao. |
| Ban quản lý (BQL/Admin) | Quản lý làng nghề, tài khoản và nội dung; duyệt hồ sơ/sản phẩm; xem yêu cầu mua buôn; phân bổ cho một hoặc nhiều hộ; giám sát tiến độ. |

Mọi API ghi dữ liệu phải xác thực người dùng và kiểm tra quyền ở backend. Không dựa vào việc ẩn nút trên giao diện để bảo vệ chức năng.

## 4. Yêu cầu chức năng

### 4.1. Khám phá làng nghề và bản đồ

- Hiển thị bản đồ làng nghề/xưởng bằng Google Maps hoặc Leaflet.
- Mỗi ghim có vị trí vĩ độ/kinh độ và thông tin popup tối thiểu: tên, loại nghề, ảnh đại diện và liên kết tới trang chi tiết.
- Có thể lọc/tìm theo tên làng nghề, nghề truyền thống hoặc nghệ nhân.
- Nếu bản đồ không tải được, vẫn hiển thị danh sách có thể truy cập bằng bàn phím và thiết bị di động.
- Chỉ hiển thị vị trí đã được BQL duyệt; không đưa tọa độ nhạy cảm hoặc chưa xác minh lên bản đồ công khai.

### 4.2. Hồ sơ nghệ nhân và sản phẩm

- Hồ sơ có tên, phần giới thiệu/câu chuyện, làng nghề, địa chỉ hoặc vị trí xưởng, ảnh và thông tin liên hệ phù hợp.
- Sản phẩm có tên, mô tả, ảnh, giá hoặc cách nhận báo giá, nghệ nhân sở hữu và trạng thái hiển thị.
- Nội dung do nghệ nhân tạo có trạng thái chờ duyệt trước khi công khai (đề xuất cho MVP).
- Trang chi tiết sản phẩm liên kết đến lô sản xuất/QR nếu sản phẩm đã có lô.
- Không coi ảnh hoặc mô tả do người dùng tải lên là chứng cứ đã được xác minh nếu chưa có quy trình kiểm duyệt.

### 4.3. Lô sản xuất và truy xuất nguồn gốc

- Mỗi lô có mã duy nhất, sản phẩm, nghệ nhân/hộ phụ trách, thời điểm tạo và trạng thái.
- Lưu danh sách mốc theo trình tự: tên mốc, mô tả, thời gian, người cập nhật và ảnh/chứng cứ đính kèm.
- Cho phép cấu hình mốc theo loại nghề; ví dụ với gốm có thể gồm chuẩn bị đất, tạo hình, nung và hoàn thiện. Đây là ví dụ đề xuất, không phải quy trình cố định cho mọi làng nghề.
- Tạo QR gắn với một lô; khi quét, người xem được đưa tới trang công khai chỉ đọc về sản phẩm và lịch sử lô.
- Mã QR không chứa thông tin cá nhân hoặc quyền chỉnh sửa. Không cho phép người chưa đăng nhập thay đổi lịch sử.
- Ghi nhận người tạo/cập nhật và thời gian để hỗ trợ kiểm tra. Không mô tả dữ liệu là “không thể chỉnh sửa” nếu hệ thống chưa có cơ chế kỹ thuật đảm bảo điều đó.

### 4.4. Yêu cầu báo giá và đơn mua buôn

Luồng nghiệp vụ cốt lõi:

1. Người mua chọn sản phẩm hoặc nhóm sản phẩm, nhập số lượng, yêu cầu, địa điểm/thời hạn dự kiến và gửi yêu cầu.
2. BQL tiếp nhận, kiểm tra nội dung và phân công toàn bộ hoặc từng phần cho một hay nhiều hộ.
3. Nghệ nhân/hộ được phân công gửi báo giá, số lượng có thể đáp ứng, thời gian dự kiến và ghi chú.
4. Người mua xem các báo giá và chấp nhận phương án phù hợp.
5. Khi phương án được chấp nhận, đơn chuyển sang thực hiện; hộ cập nhật các mốc sản xuất/giao hàng.
6. BQL và người mua theo dõi tiến độ đến khi hoàn tất.

Trạng thái đề xuất:

`Nháp → Đã gửi → BQL đang xử lý → Đã phân công → Đang chờ báo giá → Đã báo giá → Đã chấp nhận → Đang sản xuất → Đã giao/hoàn tất`

Các nhánh kết thúc như `Từ chối`, `Hủy` hoặc `Hết hạn` chỉ triển khai khi nhóm thống nhất quy tắc và người có quyền thực hiện. Lưu lịch sử thay đổi trạng thái, người thao tác và thời gian.

### 4.5. Quản trị nội dung

- BQL tạo/sửa/ẩn làng nghề và ghim bản đồ.
- BQL duyệt hồ sơ nghệ nhân, sản phẩm và ảnh trước khi công khai.
- BQL xem danh sách yêu cầu, lọc theo trạng thái, phân bổ cho các hộ và theo dõi phản hồi.
- Mỗi hành động phân bổ cần ghi rõ hộ nhận, số lượng/khối lượng được giao, người thao tác và thời điểm.
- Không xóa vật lý các đơn hoặc lịch sử lô đã phát sinh; ưu tiên lưu trạng thái ngừng hoạt động để giữ khả năng đối soát.

### 4.6. Ảnh và giao diện

- Giao diện tập trung vào hình ảnh nhưng phải ưu tiên khả năng đọc và thao tác trên điện thoại.
- Khi tải ảnh, kiểm tra định dạng và dung lượng; giới hạn cụ thể cấu hình được theo môi trường triển khai.
- Backend tạo ảnh đã đổi kích thước/nén phù hợp cho thumbnail và trang chi tiết; giữ bản gốc chỉ khi có nhu cầu và dung lượng cho phép.
- Dùng lazy loading cho ảnh ngoài màn hình đầu tiên, khai báo kích thước/khung ảnh để giảm layout shift.
- Dùng placeholder và thông báo lỗi có thể hiểu được khi ảnh không tải được.
- Không lưu ảnh tải lên trực tiếp dưới thư mục public với tên tệp do người dùng kiểm soát.

## 5. Kiến trúc đề xuất

Thiết kế theo mô hình web client – API backend – cơ sở dữ liệu – lưu trữ ảnh:

```text
Trình duyệt
  ├─ Trang công khai: làng nghề, bản đồ, nghệ nhân, sản phẩm, QR
  ├─ Khu vực người dùng: yêu cầu báo giá, báo giá, đơn hàng
  └─ Khu vực quản trị/nghệ nhân: hồ sơ, sản phẩm, lô, phân bổ
          │ HTTPS / JSON
          ▼
Backend API
  ├─ Xác thực và phân quyền
  ├─ Nghiệp vụ làng nghề / sản phẩm / lô / báo giá / đơn
  ├─ Kiểm tra dữ liệu và lưu lịch sử
  └─ Xử lý ảnh và tạo liên kết QR
       │                    │
       ▼                    ▼
Cơ sở dữ liệu         Kho lưu trữ ảnh
```

Chọn framework frontend/backend và cơ sở dữ liệu theo kiến thức nhóm, khả năng triển khai và yêu cầu môn học. Tách rõ cấu hình phát triển và triển khai; khóa bí mật/API key đặt trong biến môi trường, không đưa vào mã nguồn.

## 6. Mô hình dữ liệu đề xuất

Tên bảng/cột có thể điều chỉnh theo stack. Các bảng dưới đây mô tả quan hệ nghiệp vụ tối thiểu.

| Thực thể | Trường dữ liệu chính | Quan hệ/ghi chú |
|---|---|---|
| `users` | `id`, `name`, `email`, `password_hash`, `role`, `status`, `created_at` | Tài khoản Buyer, Artisan hoặc Admin; không lưu mật khẩu dạng rõ. |
| `villages` | `id`, `name`, `description`, `craft_type`, `latitude`, `longitude`, `cover_image`, `status` | Một làng nghề có nhiều nghệ nhân/xưởng. |
| `artisan_profiles` | `id`, `user_id`, `village_id`, `story`, `workshop_address`, `latitude`, `longitude`, `review_status` | Gắn với tài khoản nghệ nhân và làng nghề. |
| `products` | `id`, `artisan_id`, `name`, `description`, `price_note`, `status`, `created_at` | Một nghệ nhân có nhiều sản phẩm. |
| `media` | `id`, `owner_id`, `storage_key`, `mime_type`, `size`, `width`, `height`, `created_at` | Lưu metadata; tệp nằm trong kho lưu trữ riêng. |
| `product_media` | `product_id`, `media_id`, `sort_order` | Liên kết ảnh và sản phẩm. |
| `production_batches` | `id`, `product_id`, `artisan_id`, `batch_code`, `status`, `created_at` | Mã lô duy nhất; có thể sinh QR từ mã/đường dẫn công khai. |
| `batch_events` | `id`, `batch_id`, `title`, `description`, `occurred_at`, `created_by` | Các mốc sản xuất; ảnh chứng cứ liên kết qua bảng media/quan hệ riêng. |
| `quote_requests` | `id`, `buyer_id`, `description`, `quantity`, `needed_by`, `delivery_area`, `status`, `created_at` | Yêu cầu mua; hỗ trợ ghi lịch sử trạng thái. |
| `request_items` | `request_id`, `product_id`, `quantity`, `note` | Cho phép một yêu cầu có nhiều sản phẩm. |
| `assignments` | `id`, `request_id`, `artisan_id`, `allocated_quantity`, `status`, `assigned_by` | Phân bổ một yêu cầu cho nhiều hộ; tổng số lượng cần được kiểm tra. |
| `quotations` | `id`, `assignment_id`, `unit_price`, `quantity`, `lead_time`, `note`, `status`, `created_at` | Báo giá do hộ được phân công gửi. |
| `orders` | `id`, `request_id`, `buyer_id`, `status`, `accepted_at` | Đơn hình thành từ phương án báo giá được chấp nhận. |
| `status_history` | `id`, `entity_type`, `entity_id`, `old_status`, `new_status`, `actor_id`, `created_at` | Lưu vết chuyển trạng thái quan trọng. |

Ràng buộc dữ liệu quan trọng:

- Email tài khoản không trùng; mã lô không trùng.
- Tọa độ nằm trong miền hợp lệ và chỉ được hiển thị công khai sau khi duyệt.
- Số lượng phải lớn hơn 0; báo giá không được vượt quá số lượng được phân công.
- Chỉ người mua sở hữu yêu cầu mới được xem chi tiết riêng tư hoặc chấp nhận báo giá.
- Nghệ nhân chỉ được cập nhật hồ sơ/sản phẩm/lô và phân công thuộc phạm vi của mình.
- Dùng transaction khi chấp nhận báo giá hoặc phân bổ để tránh cập nhật dở dang.

## 7. API đề xuất

Đây là hợp đồng tham khảo, không phải yêu cầu bắt buộc về cách đặt tên.

| Phương thức | Đường dẫn | Mục đích | Quyền |
|---|---|---|---|
| `GET` | `/api/villages` | Danh sách làng nghề công khai | Công khai |
| `GET` | `/api/villages/{id}` | Chi tiết làng nghề và vị trí | Công khai |
| `GET` | `/api/artisans/{id}` | Hồ sơ nghệ nhân đã duyệt | Công khai |
| `GET` | `/api/products` | Tìm/lọc sản phẩm đã duyệt | Công khai |
| `GET` | `/api/products/{id}` | Chi tiết sản phẩm và lô công khai | Công khai |
| `GET` | `/api/batches/{code}/public` | Lịch sử lô để hiển thị từ QR | Công khai, chỉ đọc |
| `POST` | `/api/quote-requests` | Tạo yêu cầu báo giá | Buyer |
| `GET` | `/api/quote-requests/mine` | Xem yêu cầu của người mua hiện tại | Buyer |
| `POST` | `/api/admin/quote-requests/{id}/assignments` | Phân bổ yêu cầu cho hộ | Admin |
| `POST` | `/api/artisan/assignments/{id}/quotations` | Gửi báo giá | Artisan được phân công |
| `POST` | `/api/quotations/{id}/accept` | Chấp nhận báo giá và tạo/cập nhật đơn | Buyer sở hữu yêu cầu |
| `PATCH` | `/api/artisan/batches/{id}/events` | Thêm/cập nhật mốc sản xuất | Artisan sở hữu lô |
| `POST` | `/api/media` | Tải ảnh và nhận metadata/đường dẫn | Người dùng có quyền |

API cần kiểm tra dữ liệu đầu vào, quyền truy cập theo từng đối tượng, giới hạn phân trang và trả lỗi có cấu trúc. Tránh trả stack trace, đường dẫn nội bộ hoặc dữ liệu cá nhân trong phản hồi.

## 8. Kế hoạch triển khai theo giai đoạn

### Giai đoạn 1 – Chốt yêu cầu và thiết kế

- Xác nhận với giảng viên: phạm vi mua buôn, cách xử lý báo giá, ai duyệt nội dung và tiêu chí nghiệm thu.
- Vẽ sơ đồ luồng cho Tourist, Buyer, Artisan và BQL.
- Vẽ wireframe tối thiểu cho trang chủ, bản đồ, hồ sơ nghệ nhân, chi tiết sản phẩm/QR, tạo yêu cầu, khu vực nghệ nhân và dashboard BQL.
- Chốt mô hình dữ liệu, trạng thái và quyền của từng thao tác.
- Chọn stack, nơi lưu ảnh và phương án triển khai phù hợp thời gian môn học.

**Đầu ra:** yêu cầu được thống nhất, wireframe, sơ đồ dữ liệu và danh sách công việc.

### Giai đoạn 2 – Khởi tạo nền tảng

- Tạo cấu trúc frontend/backend, cấu hình lint/format và môi trường chạy.
- Tạo schema và migration cho tài khoản, làng nghề, hồ sơ, sản phẩm.
- Xây dựng xác thực, phân quyền và dữ liệu mẫu.
- Tạo layout responsive, điều hướng và trang lỗi/loading/empty state.

**Tiêu chí hoàn thành:** chạy được ứng dụng ở môi trường phát triển; đăng nhập và quyền cơ bản hoạt động; migration chạy lặp lại an toàn.

### Giai đoạn 3 – Nội dung công khai và bản đồ

- Làm trang danh sách/chi tiết làng nghề, nghệ nhân và sản phẩm.
- Làm bản đồ cùng danh sách thay thế, popup ghim và liên kết trang chi tiết.
- Thêm tìm kiếm/lọc cơ bản và phân trang.
- Hiển thị trạng thái nội dung đã duyệt; không công khai bản nháp.

**Tiêu chí hoàn thành:** người dùng chưa đăng nhập xem được nội dung công khai trên điện thoại và máy tính; vị trí ghim khớp hồ sơ.

### Giai đoạn 4 – Hồ sơ, sản phẩm và ảnh

- Làm chức năng nghệ nhân cập nhật hồ sơ/sản phẩm.
- Làm hàng đợi duyệt và thao tác duyệt/từ chối của BQL.
- Thực hiện tải ảnh có kiểm tra định dạng/dung lượng, sinh ảnh tối ưu và lưu metadata.
- Thêm placeholder, lazy loading và thông báo lỗi tải ảnh.

**Tiêu chí hoàn thành:** nội dung chưa duyệt không xuất hiện công khai; ảnh lớn được xử lý theo giới hạn đã thống nhất.

### Giai đoạn 5 – Lô sản xuất và QR

- Tạo lô từ sản phẩm, phát sinh mã lô không trùng.
- Cho phép nghệ nhân thêm mốc theo trình tự, mô tả, thời điểm và ảnh.
- Tạo QR trỏ đến trang công khai của lô.
- Làm trang truy xuất chỉ đọc, có thông tin sản phẩm, nghệ nhân đã duyệt và dòng thời gian lô.

**Tiêu chí hoàn thành:** quét QR mở đúng lô; người không có quyền không thể sửa dữ liệu; lô chưa công khai không bị lộ.

### Giai đoạn 6 – Yêu cầu báo giá và phân bổ

- Buyer tạo yêu cầu gồm một hoặc nhiều sản phẩm, số lượng và ghi chú.
- BQL xem yêu cầu và phân bổ số lượng cho một hoặc nhiều hộ.
- Artisan xem phân công và gửi báo giá/khả năng đáp ứng/thời gian.
- Buyer xem và chấp nhận báo giá; hệ thống lưu lịch sử và chuyển đơn sang trạng thái phù hợp.
- Làm danh sách theo trạng thái cho Buyer, Artisan và BQL.

**Tiêu chí hoàn thành:** người dùng chỉ xem/thao tác trên yêu cầu thuộc quyền; không thể chấp nhận báo giá đã hết hiệu lực hoặc vượt phân bổ; việc cập nhật liên quan được lưu nhất quán.

### Giai đoạn 7 – Kiểm thử, hoàn thiện và trình bày

- Chạy kiểm thử đơn vị, tích hợp và luồng đầu-cuối theo mục 10.
- Kiểm tra giao diện ở kích thước điện thoại và desktop; kiểm tra bàn phím/nhãn form cơ bản.
- Rà soát dữ liệu mẫu, thông báo lỗi và các trạng thái rỗng.
- Viết hướng dẫn chạy, tài khoản demo không chứa dữ liệu nhạy cảm và kịch bản demo.
- Triển khai thử, kiểm tra cấu hình môi trường và thực hiện một lượt demo từ khám phá đến truy xuất QR/yêu cầu báo giá.

## 9. Phân chia công việc nhóm

Phân công theo năng lực và số thành viên thực tế; đề bài yêu cầu nhóm 3 sinh viên. Các vai trò dưới đây có thể kiêm nhiệm:

| Nhánh công việc | Phạm vi |
|---|---|
| Frontend | Wireframe, trang công khai, bản đồ, form, dashboard theo vai trò, responsive và trạng thái giao diện. |
| Backend | API, xác thực/phân quyền, mô hình dữ liệu, nghiệp vụ báo giá/phân bổ/trạng thái và xử lý ảnh. |
| Tích hợp/QA | Migration và dữ liệu mẫu, tích hợp API, kiểm thử luồng, kiểm tra quyền, QR, tài liệu và chuẩn bị demo. |

Quy ước phối hợp:

- Thống nhất API request/response và trạng thái trước khi frontend/backend phát triển song song.
- Mỗi tính năng cần có người phụ trách chính, người review và tiêu chí nghiệm thu.
- Dùng nhánh tính năng và pull request; không commit file `.env`, mật khẩu hoặc API key.
- Dữ liệu mẫu phải là dữ liệu giả lập hoặc được phép sử dụng.

## 10. Kiểm thử và tiêu chí nghiệm thu

### 10.1. Kiểm thử chức năng

- Người chưa đăng nhập xem được làng nghề, nghệ nhân, sản phẩm và lô được công khai.
- Bản đồ mở đúng trang từ ghim; danh sách vẫn dùng được khi API bản đồ lỗi.
- Nghệ nhân cập nhật nội dung nhưng nội dung chờ duyệt chưa xuất hiện công khai.
- BQL duyệt nội dung và nội dung được cập nhật đúng trên trang công khai.
- Buyer tạo yêu cầu; BQL phân bổ cho nhiều hộ; mỗi hộ chỉ thấy phần được phân công.
- Nghệ nhân gửi báo giá; Buyer chấp nhận báo giá hợp lệ; các bên thấy trạng thái mới.
- QR dẫn tới đúng lô và hiển thị các mốc theo thứ tự thời gian.
- Người dùng không có quyền nhận phản hồi từ chối khi truy cập dữ liệu riêng tư hoặc gọi API quản trị.

### 10.2. Kiểm thử dữ liệu và lỗi

- Từ chối số lượng bằng 0/âm, tọa độ sai, tệp không hỗ trợ và dữ liệu bắt buộc còn thiếu.
- Kiểm tra trường hợp tổng lượng phân bổ lớn hơn yêu cầu.
- Kiểm tra gửi lặp/chấp nhận lặp để tránh tạo đơn hoặc sự kiện trùng.
- Kiểm tra API trả lỗi rõ ràng khi bản ghi không tồn tại hoặc người dùng không có quyền.
- Kiểm tra ảnh quá lớn, lỗi lưu trữ và QR có mã không hợp lệ.

### 10.3. Tiêu chí chất lượng

- Các luồng chính hoạt động trên trình duyệt phổ biến và màn hình điện thoại.
- Trang có trạng thái loading, empty, success và lỗi phù hợp; lỗi không bị che giấu.
- Ảnh không làm vỡ bố cục; nội dung quan trọng vẫn đọc được khi ảnh không tải.
- Không có mật khẩu/API key trong mã nguồn hoặc repository.
- README/hướng dẫn dự án nêu rõ yêu cầu môi trường, cách chạy, migration và dữ liệu demo.

## 11. Bảo mật và quyền riêng tư tối thiểu

- Lưu mật khẩu bằng hàm băm chuyên dụng của framework/thư viện đã chọn; không tự thiết kế thuật toán.
- Kiểm tra quyền ở backend trên từng đối tượng, đặc biệt yêu cầu báo giá, báo giá và hồ sơ chưa duyệt.
- Kiểm tra loại MIME, dung lượng và tên tệp phía server; dùng khóa lưu trữ do hệ thống tạo.
- Không đưa email, số điện thoại riêng hoặc dữ liệu nội bộ vào trang QR công khai nếu chưa được cho phép.
- Giới hạn các endpoint tải ảnh và tạo yêu cầu để giảm lạm dụng.
- Dùng HTTPS khi triển khai; lưu secret trong biến môi trường hoặc kho secret của nền tảng.
- Ghi log lỗi và hành động nghiệp vụ cần thiết nhưng không ghi mật khẩu, token hoặc dữ liệu nhạy cảm.

## 12. Rủi ro và cách xử lý

| Rủi ro | Cách giảm thiểu |
|---|---|
| Chưa rõ quy tắc đơn mua buôn, báo giá và chia số lượng | Chốt ví dụ nghiệp vụ với giảng viên trước khi làm giai đoạn báo giá; ghi rõ trường hợp ngoại lệ. |
| Tích hợp bản đồ cần API key hoặc bị giới hạn quota | Chọn Google Maps/Leaflet theo điều kiện triển khai; chuẩn bị danh sách làng nghề thay thế bản đồ. |
| Nhiều ảnh khiến trang chậm hoặc tốn dung lượng | Resize/nén ở backend, lazy loading, giới hạn upload và chỉ tải ảnh cần thiết. |
| Nhóm không đủ thời gian làm mọi tính năng | Ưu tiên nội dung công khai, QR, yêu cầu báo giá và phân quyền; hoãn tính năng ngoài MVP. |
| Nội dung/ảnh thiếu căn cứ về nguồn gốc | Hiển thị rõ ai cung cấp nội dung và thời điểm cập nhật; BQL duyệt nội dung công khai. |
| Cập nhật trạng thái đồng thời gây dữ liệu sai | Dùng transaction, kiểm tra trạng thái hiện tại trước khi cập nhật và ghi lịch sử. |

## 13. Kịch bản demo đề xuất

1. Khách tham quan mở bản đồ, chọn một làng nghề và xem hồ sơ nghệ nhân.
2. Mở một sản phẩm, xem câu chuyện và các ảnh đã tối ưu.
3. Quét QR hoặc mở liên kết QR để xem lịch sử một lô sản xuất.
4. Người mua đăng nhập, tạo yêu cầu số lượng lớn cho sản phẩm.
5. BQL phân bổ yêu cầu cho hai hộ.
6. Mỗi hộ gửi báo giá/khả năng đáp ứng.
7. Người mua chấp nhận một phương án; các vai trò xem được tiến độ cập nhật.
8. BQL duyệt một sản phẩm hoặc cập nhật nội dung để minh họa quy trình quản trị.

## 14. Việc cần xác nhận trước khi bắt đầu code

- Tên và dữ liệu làng nghề/nghệ nhân nào được phép dùng trong bản demo?
- Buyer chấp nhận một báo giá hay có thể kết hợp báo giá của nhiều hộ?
- Đơn hàng được xem là hoàn tất ở bước giao hàng hay cần xác nhận của người mua?
- Ai được tạo/cập nhật mốc sản xuất và có cho phép sửa mốc sau khi đã đăng không?
- Cần triển khai thanh toán/vận chuyển trong bài tập hay chỉ quản lý yêu cầu và trạng thái?
- Nền tảng triển khai có sẵn cơ sở dữ liệu, lưu trữ ảnh và cấu hình bản đồ nào?

## 15. Định nghĩa hoàn thành

MVP được xem là hoàn thành khi người dùng có thể khám phá làng nghề và sản phẩm, nghệ nhân có thể quản lý nội dung/lô, BQL có thể duyệt và phân bổ yêu cầu, Buyer có thể gửi yêu cầu và chấp nhận báo giá, QR truy xuất đúng lịch sử lô, các quyền được kiểm tra ở backend, ảnh được tối ưu và các tiêu chí nghiệm thu chính đã được kiểm thử.
