<?php

namespace Database\Factories;

use App\Models\LotMilestone;
use App\Models\ProductionLot;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Lô sản phẩm (docs/03 mục 7.2, A05, T02)
 *
 * @extends Factory<ProductionLot>
 */
class ProductionLotFactory extends Factory
{
    // GT 6.2.6: mảng từ để ghép tên lô
    private const ITEMS = ['bình', 'lọ hoa', 'bát', 'đĩa', 'ấm chén', 'cốc', 'chóe', 'lư hương'];
    private const GLAZES = ['men lam', 'men rạn', 'men ngọc', 'men nâu', 'men trắng'];

    public function definition(): array
    {
        $started = Carbon::today()->subDays(fake()->numberBetween(25, 150));
        $finished = $started->copy()->addDays(fake()->numberBetween(10, 20));
        $item = fake()->randomElement(self::ITEMS);
        $glaze = fake()->randomElement(self::GLAZES);

        return [
            // Mặc định lấy hộ ĐÃ DUYỆT có sẵn (A08, C01); nên truyền ->for($workshop)
            'workshop_id' => fn () => Workshop::whereNotNull('approved_at')->inRandomOrder()->value('id')
                ?? throw new RuntimeException('Chưa có hộ đã duyệt – dùng ->for($workshop) hoặc chạy WorkshopSeeder trước.'),
            'code' => fn () => self::nextCode(),
            'name' => Str::ucfirst("lô {$item} {$glaze} tháng {$started->month}"),
            'story' => "Lô {$item} {$glaze} làm thủ công tại xưởng, ghi nhật ký từng công đoạn từ chọn đất đến nung.",
            'quantity' => fake()->numberBetween(20, 500),
            'started_on' => $started->toDateString(),
            'finished_on' => $finished->toDateString(),
            'status' => ProductionLot::STATUS_COMPLETED,
            // C04: chưa có ảnh mốc + lô nguyên liệu nên không công khai
            'is_public' => false,
            'qr_token' => Str::random(10),
            'hidden_by_admin' => false,
        ];
    }

    // Số mã đã cấp trong tiến trình này: count(n)->create() dựng đủ n model rồi mới lưu,
    // nên chỉ đọc max() trong CSDL sẽ cho n mã trùng nhau
    private static int $lastNumber = 0;

    // Mã tuần tự BT-2026-0005 trở đi; 0001–0004 dành cho lô thật của 2 hộ chính (docs/08 mục 2.6)
    private static function nextCode(): string
    {
        $last = ProductionLot::where('code', 'like', 'BT-2026-%')->max('code');
        $inDb = $last ? (int) substr($last, -4) : 0;

        self::$lastNumber = max(4, $inDb, self::$lastNumber) + 1;

        return sprintf('BT-2026-%04d', self::$lastNumber);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attr) => [
            'finished_on' => $attr['finished_on']
                ?? Carbon::parse($attr['started_on'])->addDays(fake()->numberBetween(10, 20))->min(Carbon::today())->toDateString(),
            'status' => ProductionLot::STATUS_COMPLETED,
        ]);
    }

    // Lô đang làm: bắt đầu gần đây, chưa có ngày kết thúc
    public function inProgress(): static
    {
        return $this->state(fn () => [
            'started_on' => Carbon::today()->subDays(fake()->numberBetween(3, 15))->toDateString(),
            'finished_on' => null,
            'status' => ProductionLot::STATUS_IN_PROGRESS,
        ]);
    }

    // Tạo $count mốc theo đúng thứ tự công đoạn, ngày tăng dần và không sau hôm nay (T01)
    public function withMilestones(int $count = 6): static
    {
        return $this->afterCreating(function (ProductionLot $lot) use ($count) {
            $stages = LotMilestoneFactory::STAGE_ORDER;
            $count = min($count, count($stages));
            $end = $lot->finished_on ?? Carbon::today();
            $span = max(0, (int) $lot->started_on->diffInDays($end)); // Carbon 3 trả float

            for ($i = 0; $i < $count; $i++) {
                $offset = $count > 1 ? intdiv($span * $i, $count - 1) : 0;

                LotMilestone::factory()->for($lot)->stage($stages[$i])->create([
                    'happened_on' => $lot->started_on->copy()->addDays($offset)->toDateString(),
                    'sort_order' => $i + 1,
                ]);
            }
        });
    }
}
