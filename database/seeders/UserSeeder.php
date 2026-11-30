<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Tài khoản mẫu (docs/03 mục 7.6, AGENTS.md); mật khẩu chung: password
class UserSeeder extends Seeder
{
    // Email nghệ nhân theo slug hộ – WorkshopSeeder dùng lại để gắn user_id
    public const ARTISAN_EMAILS = [
        'lo-gom-co-ba-xoan' => 'baxoan@vcraft.test',
        'xuong-gom-ong-ly' => 'ongly@vcraft.test',
        'gom-an-nhien' => 'annhien@vcraft.test',
        'xuong-minh-chau' => 'minhchau@vcraft.test',
        'gom-moc-ha' => 'mocha@vcraft.test',
        'lo-gom-phuc-thanh' => 'phucthanh@vcraft.test',
        'gom-lam-viet' => 'lamviet@vcraft.test',
        'xuong-tre-dat' => 'tredat@vcraft.test',
        'gom-hong-sa' => 'hongsa@vcraft.test',
        'nha-gom-binh-minh' => 'binhminh@vcraft.test',
    ];

    // Nghệ nhân đang chờ duyệt – WorkshopSeeder tạo hộ chưa duyệt cho tài khoản này (A08, C01, TC02)
    public const PENDING_ARTISAN_EMAIL = 'pending@vcraft.test';

    public function run(): void
    {
        // GT 6.2.6: mảng kết hợp mô tả dữ liệu mẫu
        $users = [
            ['name' => 'Ban quản lý làng nghề', 'email' => 'admin@vcraft.test', 'role' => User::ROLE_ADMIN],
            ['name' => 'Nguyễn Thị Xoan', 'email' => 'baxoan@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Trần Văn Lý', 'email' => 'ongly@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Người mua mẫu', 'email' => 'buyer@vcraft.test', 'role' => User::ROLE_BUYER],
            // 8 nghệ nhân của hộ phụ (workshops.user_id bắt buộc)
            ['name' => 'Chủ hộ Gốm An Nhiên', 'email' => 'annhien@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Xưởng Minh Châu', 'email' => 'minhchau@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Gốm Mộc Hà', 'email' => 'mocha@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Lò gốm Phúc Thành', 'email' => 'phucthanh@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Gốm Lam Việt', 'email' => 'lamviet@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Xưởng Tre Đất', 'email' => 'tredat@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Gốm Hồng Sa', 'email' => 'hongsa@vcraft.test', 'role' => User::ROLE_ARTISAN],
            ['name' => 'Chủ hộ Nhà gốm Bình Minh', 'email' => 'binhminh@vcraft.test', 'role' => User::ROLE_ARTISAN],
            // 2 người mua thêm (đủ 3 buyer theo docs/03 mục 7.6)
            ['name' => 'Người mua thứ hai', 'email' => 'buyer2@vcraft.test', 'role' => User::ROLE_BUYER],
            ['name' => 'Người mua thứ ba', 'email' => 'buyer3@vcraft.test', 'role' => User::ROLE_BUYER],
            // Nghệ nhân chờ duyệt: chưa đăng nhập được (A08)
            [
                'name' => 'Chủ hộ Gốm Đất Mới',
                'email' => self::PENDING_ARTISAN_EMAIL,
                'role' => User::ROLE_ARTISAN,
                'status' => User::STATUS_PENDING,
            ],
        ];

        foreach ($users as $data) {
            // Toán tử + giữ status đã khai báo, chỉ thêm mặc định khi thiếu
            User::factory()->create($data + [
                'status' => User::STATUS_ACTIVE,
                'phone' => null,
            ]);
        }
    }
}
