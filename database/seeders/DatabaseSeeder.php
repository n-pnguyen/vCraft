<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\Workshop;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Seeder khung S0-2 (docs/03 mục 7.6). Số liệu đầy đủ (20 lô, 300 sản phẩm, nội dung thật) ở S3-5
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            QuizQuestionSeeder::class, // B11: 30 câu hỏi linh thú
            WorkshopSeeder::class,
            PostSeeder::class,         // A04: bài kể chuyện mẫu của hai hộ
            WorkshopImageSeeder::class, // D21: ảnh mẫu hộ qua ImageService
            LotSeeder::class,           // 4 lô thật BT-2026-0001…0004 của 2 hộ chính, công khai qua publish() (C04)
        ]);

        $this->seedDemoLotsAndProducts();
    }

    // Mỗi hộ đã duyệt: 1 lô đã xong + 1 lô đang làm, ~6 mốc/lô, 5 sản phẩm thuộc lô đã xong
    // Hộ chưa duyệt chưa được đăng gì (A08, C01)
    private function seedDemoLotsAndProducts(): void
    {
        Workshop::whereNotNull('approved_at')->with('categories')->get()->each(function (Workshop $workshop) {
            $done = ProductionLot::factory()->for($workshop)->completed()->withMilestones(8)->create();
            ProductionLot::factory()->for($workshop)->inProgress()->withMilestones(4)->create();

            Product::factory()
                ->count(5)
                ->for($workshop)
                ->for($done)
                ->state(fn () => ['category_id' => $workshop->categories->random()->id])
                ->create();
        });
    }
}
