<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductionLot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // A02, S3-5: 20 sản phẩm mẫu theo docs/08; dữ liệu còn lại là demo.
        $samples = [
            ['Bình men lam Liên Ngư', 'binh-lo', 1850000, true, 'Bình vẽ sen và cá chép bằng nét lam thủ công', 'BT-2026-0001'],
            ['Bình dáng tỏi Mây Lam', 'binh-lo', 1450000, true, 'Dáng cổ cao, họa tiết mây cuộn', 'BT-2026-0001'],
            ['Lọ hoa Sen Sớm', 'binh-lo', 980000, false, 'Lọ hoa men trắng, sen lam hai mặt', 'BT-2026-0001'],
            ['Chóe Phúc Thọ', 'gom-trang-tri', 2400000, true, 'Chóe nắp nổi, chữ Phúc Thọ viết tay', 'BT-2026-0001'],
            ['Đĩa cảnh Cá Chép', 'gom-trang-tri', 750000, true, 'Đĩa treo tường đường kính 32 cm', 'BT-2026-0001'],
            ['Bộ trà Trúc Lam', 'am-chen', 1200000, false, 'Một ấm, sáu chén, họa tiết trúc', 'BT-2026-0002'],
            ['Ấm trà Song Ngư', 'am-chen', 680000, false, 'Ấm men trắng, hai cá lam đối xứng', 'BT-2026-0002'],
            ['Cốc trà Hoa Cúc', 'am-chen', 180000, false, 'Cốc nhỏ vẽ cúc dây', 'BT-2026-0002'],
            ['Bát trà Men Rạn', 'am-chen', 220000, false, 'Bát trà men rạn màu ngà', 'BT-2026-0002'],
            ['Hộp trà Hương Đồng', 'bat-dia', 520000, false, 'Hộp gốm có nắp kín, trang trí đồng lúa', 'BT-2026-0002'],
            ['Cốc logo Dáng Trụ', 'qua-tang-in-logo', 95000, false, 'Cốc trắng tối giản, nhận in logo', 'BT-2026-0003'],
            ['Cốc Quai Vuông', 'am-chen', 110000, false, 'Cốc quà tặng có quai vuông', 'BT-2026-0003'],
            ['Cốc Men Xanh Rêu', 'qua-tang-in-logo', 125000, false, 'Cốc men mờ, logo một màu', 'BT-2026-0003'],
            ['Cốc Espresso Mini', 'am-chen', 75000, false, 'Cốc nhỏ dùng cho bộ quà tặng', 'BT-2026-0003'],
            ['Bình nước Office', 'binh-lo', 320000, false, 'Bình có nắp, thiết kế cho văn phòng', 'BT-2026-0003'],
            ['Bộ trà Doanh Nghiệp', 'am-chen', 1450000, false, 'Một ấm, sáu chén và hộp quà', 'BT-2026-0004'],
            ['Bộ quà Tri Ân', 'qua-tang-in-logo', 890000, false, 'Hai cốc, khay và hộp giấy', 'BT-2026-0004'],
            ['Hộp trà Logo Nổi', 'qua-tang-in-logo', 540000, false, 'Hộp gốm nắp kín, logo dập nổi', 'BT-2026-0004'],
            ['Đĩa lưu niệm Kỷ niệm', 'qua-tang-in-logo', 380000, false, 'Đĩa trưng bày in thông điệp', 'BT-2026-0004'],
            ['Chậu cây Mini Office', 'gom-trang-tri', 160000, false, 'Chậu nhỏ cho bàn làm việc', 'BT-2026-0004'],
        ];

        foreach ($samples as [$name, $categorySlug, $price, $unique, $description, $lotCode]) {
            $lot = ProductionLot::with('workshop.categories')->where('code', $lotCode)->firstOrFail();
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            if (! $lot->workshop->categories->contains('id', $category->id)) {
                throw new RuntimeException("Danh mục {$categorySlug} không thuộc hộ của lô {$lotCode}.");
            }
            Product::firstOrCreate(['slug' => Str::slug($name)], [
                'workshop_id' => $lot->workshop_id,
                'production_lot_id' => $lot->id,
                'category_id' => $category->id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'unit' => 'chiếc',
                'is_unique' => $unique,
                'stock' => $unique ? 1 : 20,
                'status' => Product::STATUS_PUBLISHED,
                'hidden_by_admin' => false,
                'view_count' => 0,
            ]);
        }

        $lots = ProductionLot::query()->where('status', ProductionLot::STATUS_COMPLETED)
            ->whereHas('workshop', fn ($query) => $query->active())
            ->with('workshop.categories')->get()
            ->filter(fn ($lot) => $lot->workshop->categories->isNotEmpty())->values();
        if ($lots->isEmpty()) {
            throw new RuntimeException('Chưa có lô hoàn thành thuộc hộ đã duyệt có danh mục.');
        }

        $missing = max(0, 300 - Product::count());
        for ($index = 0; $index < $missing; $index++) {
            $lot = $lots[$index % $lots->count()];
            Product::factory()->for($lot)->state([
                'workshop_id' => $lot->workshop_id,
                'category_id' => $lot->workshop->categories->random()->id,
            ])->create();
        }
    }
}
