<?php

namespace Database\Factories;

use App\Models\LotMilestone;
use App\Models\ProductionLot;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * Mốc thời gian của lô (docs/03 mục 7.2, T01)
 *
 * @extends Factory<LotMilestone>
 */
class LotMilestoneFactory extends Factory
{
    // Thứ tự công đoạn gốm (không gồm 'khac')
    public const STAGE_ORDER = [
        'chon_dat', 'nhao_dat', 'tao_hinh', 'phoi_say',
        've_hoa_van', 'trang_men', 'nung', 'hoan_thien',
    ];

    // GT 6.2.6: mảng công đoạn => [tiêu đề, mô tả]
    private const STAGES = [
        'chon_dat' => ['Chọn và lọc đất', 'Loại bỏ sạn, phối trộn đất sét trắng.'],
        'nhao_dat' => ['Nhào đất', 'Nhào kỹ để đất đồng nhất, giảm bọt khí.'],
        'tao_hinh' => ['Tạo hình', 'Vuốt trên bàn xoay hoặc đổ khuôn, chỉnh dáng từng sản phẩm.'],
        'phoi_say' => ['Phơi mộc', 'Phơi chậm nơi thoáng gió để tránh nứt.'],
        've_hoa_van' => ['Vẽ hoa văn', 'Vẽ họa tiết bằng bút lông trên xương gốm mộc.'],
        'trang_men' => ['Tráng men', 'Phủ men đều và làm sạch chân đế.'],
        'nung' => ['Nung lò gas 1.250°C', 'Nung, giữ nhiệt và làm nguội từ từ.'],
        'hoan_thien' => ['Hoàn thiện và kiểm tra', 'Mài đế, phân loại thành phẩm, loại bỏ sản phẩm lỗi.'],
        'khac' => ['Công đoạn khác', 'Ghi chú bổ sung của xưởng.'],
    ];

    public function definition(): array
    {
        $stage = fake()->randomElement(self::STAGE_ORDER);

        return [
            'production_lot_id' => ProductionLot::factory(),
            'stage' => $stage,
            'title' => self::STAGES[$stage][0],
            'happened_on' => Carbon::today()->subDays(fake()->numberBetween(0, 60))->toDateString(),
            'description' => self::STAGES[$stage][1],
            'sort_order' => 0,
        ];
    }

    // Đặt công đoạn cụ thể kèm tiêu đề/mô tả tương ứng
    public function stage(string $stage): static
    {
        return $this->state(fn () => [
            'stage' => $stage,
            'title' => self::STAGES[$stage][0],
            'description' => self::STAGES[$stage][1],
        ]);
    }
}
