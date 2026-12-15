<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

// C02, C03: tin giả lập để trình diễn; không phải thông báo của cơ quan thật.
class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@vcraft.test')->where('role', User::ROLE_ADMIN)->firstOrFail();

        $items = [
            ['gia_nguyen_lieu', 'demo-gia-dat-set', 'Dữ liệu demo: tham khảo giá đất sét', 'Mẫu bảng thông tin giá đất sét cho hộ sản xuất.'],
            ['gia_nguyen_lieu', 'demo-gia-men-gom', 'Dữ liệu demo: tham khảo giá men gốm', 'Mẫu cập nhật giá men gốm theo từng loại nguyên liệu.'],
            ['gia_nguyen_lieu', 'demo-gia-nhien-lieu', 'Dữ liệu demo: tham khảo giá nhiên liệu', 'Mẫu thông tin chi phí nhiên liệu phục vụ lò gốm.'],
            ['lich_cat_dien', 'demo-lich-dien-khu-a', 'Dữ liệu demo: mẫu lịch điện khu A', 'Mẫu trình bày lịch điện cho khu sản xuất A.'],
            ['lich_cat_dien', 'demo-lich-dien-khu-b', 'Dữ liệu demo: mẫu lịch điện khu B', 'Mẫu trình bày lịch điện cho khu sản xuất B.'],
            ['lich_cat_dien', 'demo-luu-y-lich-dien', 'Dữ liệu demo: lưu ý theo dõi lịch điện', 'Mẫu nhắc hộ sản xuất kiểm tra lịch điện từ đơn vị cung cấp.'],
            ['chinh_sach', 'demo-ho-tro-dao-tao', 'Dữ liệu demo: hỗ trợ đào tạo nghề', 'Mẫu giới thiệu một chương trình đào tạo nghề giả lập.'],
            ['chinh_sach', 'demo-ho-tro-chuyen-doi-so', 'Dữ liệu demo: hỗ trợ chuyển đổi số', 'Mẫu giới thiệu hoạt động hỗ trợ hộ sử dụng công cụ số.'],
            ['chinh_sach', 'demo-ho-tro-moi-truong', 'Dữ liệu demo: hỗ trợ môi trường', 'Mẫu giới thiệu hoạt động thực hành sản xuất thân thiện môi trường.'],
            ['xuc_tien', 'demo-gioi-thieu-gom', 'Dữ liệu demo: giới thiệu sản phẩm gốm', 'Mẫu giới thiệu các sản phẩm của hộ tham gia triển lãm số.'],
            ['xuc_tien', 'demo-ket-noi-doi-tac', 'Dữ liệu demo: kết nối đối tác', 'Mẫu thông tin kết nối hộ gốm và đối tác quan tâm.'],
            ['xuc_tien', 'demo-trai-nghiem-lang-gom', 'Dữ liệu demo: trải nghiệm làng gốm', 'Mẫu giới thiệu hoạt động tham quan và trải nghiệm làm gốm.'],
        ];

        foreach ($items as [$category, $slug, $title, $summary]) {
            News::firstOrCreate(['slug' => $slug], [
                'author_id' => $admin->id,
                'category' => $category,
                'title' => $title,
                'summary' => $summary,
                'body' => $summary."\n\nĐây là nội dung hư cấu phục vụ trình diễn vCraft, không phải thông báo, lịch điện, bảng giá hay chính sách thực tế. Vui lòng kiểm tra thông tin chính thức từ đơn vị có thẩm quyền.",
                'is_featured' => $category === News::CATEGORY_XUC_TIEN,
                'published_at' => now(),
            ]);
        }
    }
}
