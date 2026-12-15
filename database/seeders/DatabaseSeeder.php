<?php

namespace Database\Seeders;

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
            NewsSeeder::class,         // C02: 12 tin demo, đủ bốn chuyên mục
            CategorySeeder::class,
            QuizQuestionSeeder::class, // B11: 30 câu hỏi linh thú
            WorkshopSeeder::class,
            PostSeeder::class,         // A04: bài kể chuyện mẫu của hai hộ
            WorkshopImageSeeder::class, // D21: ảnh mẫu hộ qua ImageService
            LotSeeder::class,           // 4 lô thật BT-2026-0001…0004 của 2 hộ chính, công khai qua publish() (C04)
        ]);

        $this->seedDemoLots();
        $this->call([
            ProductSeeder::class,
            QuoteSeeder::class,         // T03: 4 yêu cầu báo giá qua QuoteStateMachine (cần lô của 2 hộ chính)
        ]);
    }

    // Mỗi hộ đã duyệt: 1 lô đã xong + 1 lô đang làm, có các mốc demo.
    // Hộ chưa duyệt chưa được đăng gì (A08, C01)
    private function seedDemoLots(): void
    {
        Workshop::whereNotNull('approved_at')->with('categories')->get()->each(function (Workshop $workshop) {
            ProductionLot::factory()->for($workshop)->completed()->withMilestones(8)->create();
            ProductionLot::factory()->for($workshop)->inProgress()->withMilestones(4)->create();
        });
    }
}
