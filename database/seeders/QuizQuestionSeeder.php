<?php

namespace Database\Seeders;

use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class QuizQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // B11: nội dung và nguồn theo docs/08 mục 5; đáp án A–D ánh xạ 0–3.
        $questions = [
            ['Bát Tràng nổi tiếng với nghề gì?', ['Dệt lụa', 'Làm gốm', 'Đúc đồng', 'Làm giấy'], 1, ['Đất và lửa', 'Có lò nung', 'Tạo bát bình', 'Làm gốm'], 'Bát Tràng là làng nghề gốm truyền thống', 'https://csdl.vietnamtourism.gov.vn/dest/?item=198'],
            ['Làng Bát Tràng nằm bên dòng sông nào?', ['Sông Hồng', 'Sông Đà', 'Sông Mã', 'Sông Lam'], 0, ['Sông lớn ở Hà Nội', 'Màu phù sa', 'Chảy qua Thủ đô', 'Sông Hồng'], 'Làng nằm bên bờ sông Hồng', 'https://sovhttdl.hanoi.gov.vn/hoi-lang-bat-trang/'],
            ['Theo tư liệu du lịch, thợ gốm di cư tới Bát Tràng từ đâu?', ['Bồ Bát', 'Vạn Phúc', 'Đông Hồ', 'Đồng Kỵ'], 0, ['Một làng gốm cổ', 'Thuộc Ninh Bình', 'Có chữ Bồ', 'Bồ Bát'], 'Tư liệu ghi các dòng họ từ Bồ Bát đến lập nghiệp', 'https://csdl.vietnamtourism.gov.vn/dest/?item=198'],
            ['Nguồn nguyên liệu được nhắc tới khi hình thành làng là gì?', ['Đá vôi', 'Đất sét trắng', 'Cát biển', 'Than đá'], 1, ['Dùng tạo hình', 'Có tính dẻo', 'Màu trắng', 'Đất sét trắng'], 'Đất sét trắng phù hợp làm gốm', 'https://csdl.vietnamtourism.gov.vn/dest/?item=198'],
            ['Men lam thường gợi màu nào?', ['Xanh lam', 'Đỏ', 'Vàng', 'Đen'], 0, ['Màu của trời', 'Có chữ lam', 'Xanh', 'Xanh lam'], 'Men lam tạo sắc xanh đặc trưng', 'https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/'],
            ['Men rạn có đặc điểm dễ nhận biết nào?', ['Bề mặt có vân rạn', 'Luôn màu đỏ', 'Không cần nung', 'Làm bằng gỗ'], 0, ['Nhìn bề mặt', 'Có các đường nhỏ', 'Giống vết nứt', 'Vân rạn'], 'Men rạn có mạng vân trên bề mặt', 'https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/'],
            ['Công đoạn nào tạo dáng ban đầu cho sản phẩm?', ['Vuốt hoặc tạo hình', 'Đóng gói', 'Quét QR', 'Giao hàng'], 0, ['Trước khi phơi', 'Làm với đất', 'Dùng bàn xoay', 'Tạo hình'], 'Đất được tạo hình trước khi phơi và nung', 'https://dt.gov.vn/data/gom-bat-trang'],
            ['Vì sao sản phẩm mộc cần được phơi?', ['Giảm độ ẩm trước nung', 'Tăng trọng lượng', 'Đổi thành kim loại', 'In QR'], 0, ['Liên quan nước', 'Trước khi vào lò', 'Tránh nứt', 'Giảm ẩm'], 'Phơi giúp sản phẩm khô ổn định trước nung', 'https://dt.gov.vn/data/gom-bat-trang'],
            ['Công đoạn dùng nhiệt độ cao là gì?', ['Nung', 'Vẽ', 'Đóng gói', 'Chụp ảnh'], 0, ['Cần lò', 'Có lửa', 'Làm gốm cứng', 'Nung'], 'Nung làm sản phẩm gốm đạt độ cứng', 'https://dt.gov.vn/data/gom-bat-trang'],
            ['Du khách có thể trải nghiệm gì ở Bát Tràng?', ['Vuốt và vẽ gốm', 'Trượt tuyết', 'Lặn biển', 'Hái chè'], 0, ['Làm bằng tay', 'Dùng đất', 'Trang trí sản phẩm', 'Vuốt gốm'], 'Trải nghiệm làm và trang trí gốm là hoạt động phổ biến', 'https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/'],
            ['Dòng gốm nào được nhắc tới trong lịch sử Bát Tràng?', ['Hoa lam', 'Pha lê', 'Nhựa', 'Cao su'], 0, ['Có họa tiết xanh', 'Dùng men', 'Chữ lam', 'Hoa lam'], 'Hoa lam là một dòng gốm tiêu biểu', 'https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/'],
            ['Điều gì làm sản phẩm vẽ tay có thể khác nhau?', ['Nét cọ thủ công', 'Mã vạch', 'Hộp giấy', 'Phí vận chuyển'], 0, ['Do bàn tay', 'Không in giống hệt', 'Liên quan trang trí', 'Nét cọ'], 'Nét vẽ thủ công tạo khác biệt nhỏ giữa sản phẩm', 'https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/'],
            ['Bát Tràng thuộc khu vực nào của Hà Nội?', ['Gia Lâm', 'Ba Vì', 'Sóc Sơn', 'Mỹ Đức'], 0, ['Phía đông Hà Nội', 'Gần sông Hồng', 'Hai âm tiết', 'Gia Lâm'], 'Bát Tràng thuộc khu vực Gia Lâm', 'https://csdl.vietnamtourism.gov.vn/dest/?item=198'],
            ['Sản phẩm nào phù hợp với nghề gốm?', ['Bình hoa', 'Khăn lụa', 'Tranh giấy', 'Nón lá'], 0, ['Dùng đất', 'Có men', 'Có thể cắm hoa', 'Bình hoa'], 'Bình hoa là sản phẩm gốm phổ biến', 'https://dt.gov.vn/data/gom-bat-trang'],
            ['Trước khi nung, nghệ nhân có thể trang trí bằng cách nào?', ['Vẽ họa tiết', 'Đóng băng', 'Mạ động cơ', 'Dệt sợi'], 0, ['Dùng bút', 'Trên bề mặt gốm', 'Tạo hoa văn', 'Vẽ'], 'Họa tiết có thể được vẽ trước công đoạn nung phù hợp', 'https://sovhttdl.hanoi.gov.vn/gom-su-bat-trang-phat-huy-gia-tri-lang-nghe-truyen-thong/'],
            ['Nghề gốm Bát Tràng có lịch sử khoảng bao lâu?', ['Hơn 700 năm', '20 năm', '50 năm', '100 năm'], 0, ['Nhiều thế kỷ', 'Có từ thời phong kiến', 'Trên bảy thế kỷ', 'Hơn 700 năm'], 'Nguồn văn hóa số mô tả bề dày hơn 700 năm', 'https://dt.gov.vn/data/gom-bat-trang'],
            ['Chợ gốm có vai trò gì?', ['Trưng bày và giao thương', 'Nuôi thủy sản', 'Trồng lúa', 'Khai thác đá'], 0, ['Có nhiều sản phẩm', 'Khách tham quan', 'Mua bán', 'Trưng bày'], 'Chợ gốm là nơi giới thiệu và mua bán sản phẩm', 'https://csdl.vietnamtourism.gov.vn/dest/?item=198'],
            ['Vì sao cần ghi nguồn cho truyền thuyết tổ nghề?', ['Có nhiều dị bản', 'Chỉ có một bản duy nhất', 'Không ai kể', 'Vì là dữ liệu mật'], 0, ['Chuyện dân gian', 'Nguồn kể khác nhau', 'Không nên khẳng định tuyệt đối', 'Nhiều dị bản'], 'Các tư liệu ghi những cách kể khác nhau', 'https://csdl.vietnamtourism.gov.vn/dest/?item=198'],
            ['Hình thức nào giúp giữ câu chuyện của một lô gốm?', ['Nhật ký sản xuất', 'Xóa dữ liệu', 'Chỉ ghi giá', 'Không chụp ảnh'], 0, ['Ghi từng bước', 'Có ngày và ảnh', 'Theo vòng đời', 'Nhật ký'], 'Nhật ký lưu các mốc và bằng chứng của lô', null],
            ['Ảnh minh họa dùng trong dự án cần điều gì?', ['Nguồn và giấy phép', 'Không cần tác giả', 'Lấy tùy ý', 'Xóa nguồn'], 0, ['Tôn trọng bản quyền', 'Có URL', 'Có loại giấy phép', 'Ghi nguồn'], 'Ảnh phải có nguồn và quyền sử dụng rõ ràng', null],
            ['QR của sản phẩm được lấy từ đâu?', ['Lô sản xuất cha', 'Người mua', 'Tin tức', 'Bản đồ'], 0, ['Sản phẩm thuộc một lô', 'Dùng chung mã', 'Truy xuất quy trình', 'Lô cha'], 'Các sản phẩm cùng lô dùng chung QR', null],
            ['Một lô muốn công khai cần ít nhất bao nhiêu mốc?', ['1', '2', '3', '10'], 2, ['Nhiều hơn hai', 'Theo C04', 'Số nhỏ nhất hợp lệ', '3'], 'C04 yêu cầu ít nhất 3 mốc', null],
            ['Mỗi mốc công khai cần ít nhất gì?', ['Một ảnh', 'Một video', 'Một tài khoản', 'Một chào giá'], 0, ['Bằng chứng', 'Tệp hình', 'Cho người xem', 'Ảnh'], 'Mỗi mốc cần ít nhất một ảnh chứng minh', null],
            ['Lô công khai phải liên kết ít nhất một gì?', ['Lô nguyên liệu', 'Tin tức', 'Câu hỏi', 'Tài khoản buyer'], 0, ['Nguồn đất', 'Truy xuất đầu vào', 'Material batch', 'Lô nguyên liệu'], 'Lô cần có nguồn nguyên liệu liên kết', null],
            ['Ai được tạo lô sản xuất của xưởng?', ['Nghệ nhân của hộ', 'Khách chưa đăng nhập', 'Bất kỳ người nào', 'Linh thú'], 0, ['Có đăng nhập', 'Vai trò artisan', 'Thuộc xưởng', 'Nghệ nhân'], 'Khu `/xuong` dành cho vai trò artisan', null],
            ['Ảnh upload được xử lý thành bao nhiêu kích thước?', ['1', '2', '3', '8'], 2, ['Thumb và các bản lớn hơn', 'Theo T08', 'Ba loại', '3'], 'ImageService tạo thumb, medium và large', null],
            ['Kích thước thumb dự kiến là bao nhiêu?', ['400px', '4.000px', '40px', '8.000px'], 0, ['Ảnh danh sách', 'Nhỏ hơn medium', 'Ba chữ số', '400px'], 'Thumb rộng tối đa 400px', null],
            ['Khi nghệ nhân A sửa sản phẩm của hộ B thì kết quả nào đúng?', ['Thành công', '403', '200', 'Tự chuyển chủ'], 1, ['Kiểm tra quyền', 'Forbidden', 'Mã ba chữ số', '403'], 'Server phải chặn truy cập không thuộc quyền sở hữu', null],
            ['Người mua có thể chia đơn 5.000 cốc cho nhiều hộ không?', ['Có', 'Không', 'Chỉ Admin mua', 'Chỉ khách vãng lai'], 0, ['Mục tiêu điều phối', 'Nhiều chào giá', 'Tổng đủ 5.000', 'Có'], 'Hệ thống hỗ trợ nhiều hộ cùng thực hiện đơn lớn', null],
            ['Khách chưa đăng nhập có xem landing truy xuất được không?', ['Có', 'Không', 'Chỉ vào ban đêm', 'Chỉ khi là Admin'], 0, ['Trang công khai', 'Quét QR', 'Không cần tài khoản', 'Có'], 'Khách được xem thông tin công khai mà không đăng nhập', null],
        ];

        foreach ($questions as $index => [$question, $options, $answer, $hints, $explanation, $source]) {
            QuizQuestion::query()->firstOrCreate(
                ['question' => $question],
                ['options' => $options, 'correct_index' => $answer, 'hints' => $hints,
                    'explanation' => $explanation, 'source_url' => $source,
                    'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }
}
