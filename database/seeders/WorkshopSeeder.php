<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

// 10 hộ: 2 hộ chính + 8 hộ phụ (docs/03 mục 7.6, docs/08 mục 2–4; B12, A07)
// Nội dung hộ phụ là giữ chỗ – thay bằng nội dung thật ở S3-5
class WorkshopSeeder extends Seeder
{
    private const PLACEHOLDER = 'Nội dung giữ chỗ – sẽ cập nhật ở S3-5 theo docs/08-noi-dung-mau.md.';

    public function run(): void
    {
        $admin = User::where('email', 'admin@vcraft.test')->firstOrFail();
        $categoryIds = Category::pluck('id', 'slug');

        foreach (array_merge($this->mainWorkshops(), $this->minorWorkshops()) as $data) {
            $categories = $data['categories'];
            unset($data['categories']);

            $user = User::where('email', UserSeeder::ARTISAN_EMAILS[$data['slug']])->firstOrFail();

            $workshop = Workshop::create($data + [
                'user_id' => $user->id,
                'owner_name' => $user->name,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            // GT 10.2.6: gắn N–N qua category_workshop
            $workshop->categories()->attach(
                collect($categories)->map(fn ($slug) => $categoryIds[$slug])->all()
            );
        }

        $this->seedPendingWorkshop($categoryIds->all());
    }

    // Hộ gửi đơn nhưng chưa được duyệt: approved_at/approved_by null, có ảnh giấy xác nhận (A08, C01, TC02)
    private function seedPendingWorkshop(array $categoryIds): void
    {
        $user = User::where('email', UserSeeder::PENDING_ARTISAN_EMAIL)->firstOrFail();

        $workshop = Workshop::create([
            'user_id' => $user->id,
            'name' => 'Gốm Đất Mới',
            'slug' => 'gom-dat-moi',
            'owner_name' => $user->name,
            'style' => 'modern',
            'short_intro' => 'Gốm Đất Mới – hộ trẻ vừa gửi đơn tham gia nền tảng, chờ Ban quản lý duyệt.',
            'family_history' => self::PLACEHOLDER,
            'address' => 'Xóm 3, làng Bát Tràng, Gia Lâm, Hà Nội',
            'latitude' => 20.9768,
            'longitude' => 105.9139,
            'is_open_for_visit' => false,
            'is_featured' => false,
            'membership_proof_path' => $this->makeSampleProof('gom-dat-moi'),
            'approved_by' => null,
            'approved_at' => null,
        ]);

        $workshop->categories()->attach([$categoryIds['bat-dia'], $categoryIds['am-chen']]);
    }

    // Ảnh mẫu "giấy xác nhận hội viên" vẽ bằng GD, lưu ở disk local (private) – chỉ Admin xem qua route riêng (D09, C01)
    private function makeSampleProof(string $slug): string
    {
        $path = "proofs/{$slug}.jpg";

        $img = imagecreatetruecolor(800, 560);
        imagefill($img, 0, 0, imagecolorallocate($img, 250, 246, 236));
        $ink = imagecolorallocate($img, 30, 60, 120);
        imagerectangle($img, 20, 20, 779, 539, $ink);
        imagestring($img, 5, 60, 80, 'GIAY XAC NHAN HOI VIEN LANG NGHE BAT TRANG', $ink);
        imagestring($img, 4, 60, 160, 'Ho: Gom Dat Moi', $ink);
        imagestring($img, 4, 60, 200, 'Anh mau dung cho du lieu demo (seeder)', $ink);

        ob_start();
        imagejpeg($img, null, 85);
        Storage::disk('local')->put($path, ob_get_clean());
        imagedestroy($img);

        return $path;
    }

    // Hai hộ chính – lấy đúng docs/08 mục 2.1–2.2 và 3.1–3.2
    private function mainWorkshops(): array
    {
        return [
            [
                'name' => 'Lò gốm cổ Bà Xoan',
                'slug' => 'lo-gom-co-ba-xoan',
                'style' => 'traditional',
                'short_intro' => 'Lò gốm gia đình bốn đời, giữ lối vẽ men lam bằng tay, sản xuất số lượng nhỏ và sản phẩm độc bản.',
                'family_history' => implode("\n\n", [
                    'Theo câu chuyện hư cấu dùng trong bản demo, lò gốm Bà Xoan bắt đầu từ năm 1968 với một gian xưởng nhỏ của cụ Nguyễn Văn Thức. Cụ chuyên làm bát, chóe và bình men lam phục vụ các gia đình quanh vùng. Thay vì dùng mẫu in hàng loạt, cụ giữ cách phác họa trực tiếp lên thân gốm, vì vậy mỗi sản phẩm có một nét cọ khác nhau.',
                    'Đến đời thứ hai, gia đình mở rộng xưởng và chuyển dần từ lò nung thủ công sang thiết bị kiểm soát nhiệt ổn định hơn. Bà Xoan thuộc đời thứ ba, tiếp nhận xưởng vào năm 1998. Bà lựa chọn duy trì quy mô nhỏ, tập trung vào bình lọ, ấm chén và sản phẩm đặt riêng. Các họa tiết chủ đạo gồm sen, cá chép, mây và hoa cúc, sử dụng sắc lam trên nền men trắng.',
                    'Hiện nay, thế hệ thứ tư phụ trách chụp ảnh, ghi nhật ký sản xuất và đón khách trải nghiệm. Mỗi lô gốm được lưu nguồn nguyên liệu, các mốc nhào đất, tạo hình, phơi, vẽ, tráng men và nung. QR trên sản phẩm giúp khách xem lại hành trình này. Câu chuyện Bà Xoan được xây dựng để minh họa cách một hộ truyền thống có thể bảo tồn kỹ thuật thủ công đồng thời ứng dụng truy xuất số.',
                ]),
                'founded_year' => 1968,
                'generations' => 4,
                'address' => 'Ngõ Gốm Xưa, khu làng cổ Bát Tràng, Hà Nội',
                'latitude' => 20.9769,
                'longitude' => 105.9134,
                'is_open_for_visit' => true,
                'opening_hours' => '08:00–17:30, T2–CN',
                'experience_info' => 'Tham quan xưởng, xem vẽ men lam, trải nghiệm vuốt và trang trí gốm. Giá trải nghiệm: 120.000 VNĐ/người, bao gồm một sản phẩm nhỏ.',
                'is_featured' => true,
                // Khớp bảng sản phẩm docs/08 mục 2.5; Đồ gia dụng → bat-dia (B03)
                'categories' => ['binh-lo', 'am-chen', 'gom-trang-tri', 'bat-dia'],
            ],
            [
                'name' => 'Xưởng gốm Ông Lý',
                'slug' => 'xuong-gom-ong-ly',
                'style' => 'modern',
                'short_intro' => 'Xưởng gốm hiện đại chuyên quà tặng doanh nghiệp, cốc in logo và đơn hàng số lượng lớn.',
                'family_history' => implode("\n\n", [
                    'Theo câu chuyện demo, ông Lý lớn lên trong gia đình có người làm gốm nhưng lựa chọn mở xưởng riêng vào năm 2016. Thay vì tập trung vào sản phẩm độc bản, xưởng hướng đến quà tặng doanh nghiệp và những đơn hàng cần chất lượng đồng đều. Sản phẩm chủ lực là cốc, bình nước, bộ trà và hộp quà có thể in logo hoặc thông điệp riêng.',
                    'Xưởng chia quy trình thành các công đoạn rõ ràng: duyệt mẫu, chuẩn bị nguyên liệu, tạo hình, nung sơ bộ, trang trí, phủ men, nung hoàn thiện và kiểm tra. Mỗi đơn hàng có mẫu chuẩn để đối chiếu màu sắc, kích thước và vị trí logo. Các sản phẩm lỗi được tách khỏi lô trước khi đóng gói.',
                    'Điểm nhấn trong kịch bản demo là yêu cầu 5.000 cốc in logo của Trường Đại học Công nghệ. Ông Lý không nhận toàn bộ đơn một mình mà chào giá cho một phần số lượng. Hệ thống vCraft cho phép người mua phân bổ phần còn lại cho các hộ phù hợp khác, đồng thời liên kết sản phẩm hoàn thành với lô và nhật ký sản xuất.',
                    'Câu chuyện Ông Lý đại diện cho hướng phát triển hiện đại: vẫn dựa trên nghề gốm nhưng tăng khả năng chuẩn hóa, phối hợp nhiều hộ và truy xuất tiến độ bằng dữ liệu số.',
                ]),
                'founded_year' => 2016,
                'generations' => null,
                'address' => 'Khu sản xuất mới Bát Tràng, Hà Nội',
                'latitude' => 20.9758,
                'longitude' => 105.9147,
                'is_open_for_visit' => true,
                'opening_hours' => '08:00–18:00, T2–T7',
                'experience_info' => 'Tham quan dây chuyền, thiết kế cốc theo logo, xem in thử. Giá trải nghiệm: 150.000 VNĐ/người. Đoàn trên 10 người cần đặt lịch.',
                'is_featured' => true,
                // Khớp bảng sản phẩm docs/08 mục 3.5 (B03)
                'categories' => ['qua-tang-in-logo', 'am-chen', 'binh-lo', 'gom-trang-tri'],
            ],
        ];
    }

    // 8 hộ phụ – tên, slug, tọa độ, mở cửa theo docs/08 mục 4
    // Danh mục docs/08 ghép sang 7 danh mục docs/03 (đã thống nhất)
    private function minorWorkshops(): array
    {
        // GT 6.2.6: mảng chỉ số [tên, slug, vĩ độ, kinh độ, danh mục, mở cửa, phong cách]
        $rows = [
            ['Gốm An Nhiên', 'gom-an-nhien', 20.9781, 105.9127, ['gom-trang-tri'], true, 'mixed'],
            ['Xưởng Minh Châu', 'xuong-minh-chau', 20.9776, 105.9152, ['binh-lo'], false, 'traditional'],
            ['Gốm Mộc Hà', 'gom-moc-ha', 20.9752, 105.9121, ['am-chen'], true, 'traditional'],
            ['Lò gốm Phúc Thành', 'lo-gom-phuc-thanh', 20.9744, 105.9145, ['do-tho-cung'], false, 'traditional'],
            ['Gốm Lam Việt', 'gom-lam-viet', 20.9762, 105.9161, ['binh-lo', 'qua-tang-in-logo'], true, 'mixed'],
            ['Xưởng Tre Đất', 'xuong-tre-dat', 20.9790, 105.9140, ['bat-dia'], true, 'modern'],
            ['Gốm Hồng Sa', 'gom-hong-sa', 20.9733, 105.9132, ['gom-trang-tri'], false, 'modern'],
            ['Nhà gốm Bình Minh', 'nha-gom-binh-minh', 20.9801, 105.9157, ['am-chen', 'qua-tang-in-logo'], true, 'mixed'],
        ];

        return array_map(fn ($r) => [
            'name' => $r[0],
            'slug' => $r[1],
            'style' => $r[6],
            'short_intro' => "{$r[0]} – hộ sản xuất gốm tại làng Bát Tràng.",
            'family_history' => self::PLACEHOLDER,
            'address' => 'Làng gốm Bát Tràng, Gia Lâm, Hà Nội',
            'latitude' => $r[2],
            'longitude' => $r[3],
            'is_open_for_visit' => $r[5],
            'opening_hours' => $r[5] ? '08:00–17:00, T2–CN' : null,
            'is_featured' => false,
            'categories' => $r[4],
        ], $rows);
    }
}
