<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // A04: bài viết và nhân vật là nội dung demo theo docs/08 mục 2.8 và 3.8.
        $posts = [
            ['lo-gom-co-ba-xoan', 'net-lam-khong-lap-lai', 'Nét lam không lặp lại', 'Có những buổi sáng, trước khi xưởng mở cửa, bà Xoan thường đặt vài chiếc bình mộc lên bàn rồi đứng nhìn rất lâu. Bề mặt gốm lúc ấy chưa có màu sắc, chỉ mang sắc đất nhạt và những dấu tay còn sót lại từ công đoạn tạo hình. Với bà, đó không phải một khoảng trống cần lấp đầy thật nhanh, mà là nơi người thợ phải lắng nghe dáng bình trước khi đặt nét cọ đầu tiên.

Màu lam được chuẩn bị thành nhiều độ đậm nhạt. Nét chính phải đủ chắc để giữ hình, còn nét phụ cần nhẹ để tạo khoảng thở. Trên cùng một họa tiết sen, có chiếc bình mang cánh hoa mở rộng, có chiếc chỉ giữ một nụ nhỏ bên mép nước. Cá chép cũng không bao giờ có dáng bơi giống hệt nhau. Bà không dùng bản in để sao chép hoàn toàn, bởi sự khác biệt nhỏ giữa từng nét cọ chính là dấu vết của bàn tay người làm.

Khi nét vẽ hoàn thành, màu lam trông còn xám và khô. Chỉ sau khi phủ men rồi đi qua nhiệt độ nung phù hợp, sắc lam mới hiện rõ dưới lớp men trong. Đó cũng là lúc người thợ biết sản phẩm có giữ được ý đồ ban đầu hay không. Một nét quá dày có thể trở nên nặng, một vùng men không đều có thể làm thay đổi cả bố cục.

Lô BT-2026-0001 được ghi lại từng công đoạn để người xem hiểu rằng một chiếc bình không chỉ được tạo nên ở khoảnh khắc cuối cùng. Từ đất, dáng, nét vẽ đến lửa nung, mỗi bước đều để lại một phần câu chuyện. Vì được vẽ tay, những sản phẩm độc bản trong lô có thể gần nhau về chủ đề nhưng không bao giờ hoàn toàn giống nhau.

Bài viết và nhân vật là dữ liệu hư cấu phục vụ demo vCraft.'],
            ['lo-gom-co-ba-xoan', 'mot-ngay-ben-ban-xoay', 'Một ngày bên bàn xoay', 'Ngày làm việc trong câu chuyện của lò Bà Xoan bắt đầu từ lúc ánh sáng vừa đủ rõ để nhìn bề mặt đất. Đất đã được lọc và ủ từ trước được cắt thành từng phần, sau đó nhào lại để khối đất đồng nhất và hạn chế bọt khí. Nếu đất quá khô, thành sản phẩm dễ nứt; nếu quá mềm, dáng vừa dựng lên có thể nhanh chóng sụp xuống.

Người thợ đặt khối đất vào giữa bàn xoay. Công đoạn đầu tiên không phải tạo dáng mà là đưa đất về đúng tâm. Hai bàn tay giữ chắc, bàn xoay chuyển đều, khối đất dần đứng ổn định. Từ đó, ngón tay mở lòng sản phẩm, nâng thành và điều chỉnh độ dày. Một chiếc cốc nhỏ có thể thành hình nhanh, nhưng bình cổ cao cần nhiều lần nâng đất và nghỉ tay để giữ dáng cân đối.

Sau khi rời bàn xoay, sản phẩm chưa thể vẽ hoặc tráng men ngay. Gốm mộc phải được hong khô từ từ, rồi sửa chân và làm nhẵn những vị trí nối. Với ấm trà, vòi, quai và nắp được tạo riêng, sau đó gắn lại khi độ ẩm của các bộ phận tương đối đồng đều. Chỉ một sai lệch nhỏ ở nắp ấm cũng có thể khiến cả bộ không đạt yêu cầu.

Buổi chiều, các sản phẩm đủ khô được chuyển sang khu trang trí. Một số chiếc thuộc lô BT-2026-0002 được vẽ trúc lam; số khác giữ nền men rạn đơn giản. Mỗi mốc đều được chụp ảnh và ghi ngày trước khi chuyển sang công đoạn tiếp theo.

Nhật ký sản xuất không làm đôi tay người thợ bớt thủ công. Nó giúp người mua nhìn thấy thời gian, sự kiên nhẫn và trách nhiệm nằm phía sau một sản phẩm tưởng như rất quen thuộc. Khi quét QR, khách không chỉ thấy chiếc ấm đã hoàn thiện mà còn thấy hành trình của đất qua từng ngày trong xưởng.

Bài viết và nhân vật là dữ liệu hư cấu phục vụ demo vCraft.'],
            ['lo-gom-co-ba-xoan', 'giu-net-rieng-trong-tung-chiec-binh', 'Giữ nét riêng trong từng chiếc bình', 'Trong câu chuyện demo, Bà Xoan chọn một dáng bình phù hợp trước khi nghĩ đến họa tiết. Đường nét của hoa sen và cá chép được phác bằng tay để mỗi chiếc bình có một điểm khác biệt, dù cùng thuộc một lô sản xuất.

Sau khi vẽ, sản phẩm được phủ men và đưa đi nung. Xưởng ghi lại các bước bằng ngày tháng và ảnh minh họa để khách có thể theo dõi hành trình của chiếc bình qua mã QR.

Bài viết và nhân vật là dữ liệu hư cấu phục vụ demo vCraft.'],
            ['xuong-gom-ong-ly', 'tu-mot-chiec-coc-mau-den-don-hang-lon', 'Từ một chiếc cốc mẫu đến đơn hàng lớn', 'Một đơn hàng quà tặng không bắt đầu bằng hàng nghìn sản phẩm mà bắt đầu từ một chiếc cốc mẫu. Trong câu chuyện demo của xưởng Ông Lý, khách hàng gửi logo, màu nhận diện và mục đích sử dụng. Xưởng kiểm tra khả năng thể hiện logo trên bề mặt cong, sau đó đề xuất kích thước, vị trí và màu men phù hợp.

Mẫu đầu tiên được tạo để kiểm tra dáng cốc, độ thoải mái của quai và khả năng giữ màu sau nung. Nếu logo quá gần miệng hoặc đáy, bố cục sẽ mất cân đối. Nếu nét quá nhỏ, chi tiết có thể không còn rõ sau khi phủ men. Khách hàng chỉ xác nhận sản xuất khi mẫu thực tế đạt yêu cầu.

Khi chuyển sang số lượng lớn, mỗi công đoạn cần một chuẩn đối chiếu. Sản phẩm được kiểm tra kích thước, màu men, vị trí logo và khuyết tật bề mặt. Những chiếc không đạt bị tách khỏi lô. Mỗi mẻ nung được ghi ngày và ảnh để xác định sản phẩm thuộc giai đoạn nào.

Với đơn 5.000 cốc trong kịch bản vCraft, xưởng Ông Lý chào nhận một phần thay vì toàn bộ. Các hộ khác có thể nhận phần còn lại. Cách phân bổ này giúp tận dụng năng lực của nhiều xưởng nhưng vẫn giữ số lượng và thời hạn chung. Nhật ký lô và QR tạo ra một đầu mối để người mua kiểm tra hành trình sản xuất.

Nội dung và nhân vật là dữ liệu hư cấu phục vụ demo.'],
            ['xuong-gom-ong-ly', 'chuan-hoa-khong-lam-mat-dau-tay-nguoi-tho', 'Chuẩn hóa không làm mất dấu tay người thợ', 'Xưởng hiện đại thường được nhắc tới bằng những từ như quy trình, mẫu chuẩn và kiểm tra chất lượng. Tuy nhiên, trong sản xuất gốm, chuẩn hóa không đồng nghĩa với việc loại bỏ hoàn toàn bàn tay người thợ. Đất vẫn cần được cảm nhận về độ ẩm; quai cốc vẫn cần được gắn và sửa; bề mặt vẫn cần được kiểm tra trước khi phủ men.

Theo câu chuyện demo, xưởng Ông Lý dùng mẫu chuẩn để các sản phẩm trong cùng một đơn hàng không chênh lệch quá lớn. Mẫu quy định kích thước, màu sắc và vị trí logo, nhưng người thợ vẫn xử lý từng sản phẩm ở nhiều công đoạn. Chính vì vậy, kiểm tra giữa các bước quan trọng hơn việc chỉ nhìn thành phẩm cuối cùng.

Nếu một chiếc cốc bị lệch dáng từ lúc tạo hình, việc in logo chính xác cũng không thể làm nó đạt chuẩn. Nếu sản phẩm chưa khô đều, quá trình nung có thể tạo vết nứt. Mỗi mốc trong nhật ký sản xuất giúp xưởng phát hiện vấn đề sớm và giải thích nguyên nhân khi một phần lô không đạt.

vCraft ghi lại cả phần thủ công và phần quản lý. Người xem có thể thấy ảnh của từng giai đoạn, nguồn nguyên liệu, ngày nung và các sản phẩm thuộc cùng lô. Nhờ đó, một đơn hàng số lượng lớn không trở thành một khối dữ liệu vô danh; nó vẫn cho thấy những công đoạn và con người đứng phía sau.

Nội dung và nhân vật là dữ liệu hư cấu phục vụ demo.'],
            ['xuong-gom-ong-ly', 'mot-lo-qua-tang-co-the-truy-xuat', 'Một lô quà tặng có thể truy xuất', 'Trong kịch bản demo, xưởng Ông Lý chuẩn bị mẫu cốc có logo để khách xem trước. Khi mẫu được thống nhất, xưởng ghi lại các công đoạn tạo hình, trang trí và nung theo từng mốc của lô sản xuất.

Thông tin nguyên liệu và ảnh minh họa được gắn với nhật ký lô. Người mua có thể mở trang truy xuất để xem hành trình sản xuất, còn việc phân bổ số lượng giữa các hộ được theo dõi qua yêu cầu báo giá.

Nội dung và nhân vật là dữ liệu hư cấu phục vụ demo.'],
        ];

        foreach ($posts as [$workshopSlug, $slug, $title, $body]) {
            $workshop = Workshop::where('slug', $workshopSlug)->firstOrFail();
            Post::firstOrCreate(['slug' => $slug], [
                'workshop_id' => $workshop->id,
                'title' => $title,
                'excerpt' => Str::limit(strtok($body, "\n"), 250),
                'body' => $body,
                'published_at' => now(),
            ]);
        }
    }
}
