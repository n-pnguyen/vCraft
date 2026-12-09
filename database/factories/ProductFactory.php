<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductionLot;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Sản phẩm (docs/03 mục 7.2, A02, T02, T09)
 *
 * LƯU Ý: count(n) không kèm ->for($lot) sẽ tạo MỖI sản phẩm một lô mới.
 * Tạo hàng loạt (S3-5, 300 sản phẩm) phải dùng ->recycle($lots) hoặc ->for($lot).
 * Chuỗi tính giá trị: production_lot_id → workshop_id (theo lô) → category_id (theo hộ).
 * category_id lấy trong danh mục của hộ (GT 10.2.6: whereHas qua quan hệ N–N);
 * hộ chưa có danh mục thì lấy danh mục bất kỳ và configure() gắn danh mục đó vào hộ.
 *
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    // GT 6.2.6: mảng từ để ghép tên sản phẩm gốm tiếng Việt
    private const ITEMS = [
        'Bình hút lộc', 'Bình tỏi', 'Lọ hoa', 'Đĩa cảnh', 'Bát cơm', 'Bát canh',
        'Ấm trà', 'Bộ ấm chén', 'Cốc sứ', 'Chóe', 'Hũ đựng trà', 'Lư hương',
        'Chậu cây', 'Đèn gốm', 'Đĩa ăn',
    ];
    private const GLAZES = ['men lam', 'men rạn', 'men ngọc', 'men nâu', 'men trắng', 'men hỏa biến'];
    private const MOTIFS = ['hoa sen', 'cá chép', 'mây cuộn', 'trúc', 'hoa cúc', 'đồng quê', 'phượng', 'tứ quý'];

    public function configure(): static
    {
        // B03: giữ đúng quan hệ hộ – danh mục kể cả khi phải dùng danh mục dự phòng
        return $this->afterCreating(fn (Product $p) =>
            $p->workshop->categories()->syncWithoutDetaching([$p->category_id]));
    }

    public function definition(): array
    {
        $item = fake()->randomElement(self::ITEMS);
        $glaze = fake()->randomElement(self::GLAZES);
        $motif = fake()->randomElement(self::MOTIFS);
        $name = "{$item} {$glaze} {$motif}";
        $isUnique = fake()->boolean(20);

        return [
            'production_lot_id' => ProductionLot::factory(),
            // T02: sản phẩm thuộc cùng hộ với lô của nó
            'workshop_id' => fn (array $attr) => ProductionLot::find($attr['production_lot_id'])->workshop_id,
            // B03: tính sau workshop_id (vốn tính từ production_lot_id); chọn trong danh mục của hộ, không có thì dự phòng ngẫu nhiên
            'category_id' => fn (array $attr) => Category::query()
                ->whereHas('workshops', fn ($q) => $q->whereKey($attr['workshop_id']))
                ->inRandomOrder()->value('id')
                ?? Category::query()->inRandomOrder()->value('id'),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 999999),
            'description' => "{$item} phủ {$glaze}, họa tiết {$motif} vẽ tay. Sản phẩm làm tại làng gốm Bát Tràng.",
            'price' => fake()->numberBetween(8, 300) * 10000,   // VNĐ, bội số 10.000
            'unit' => 'chiếc',
            'dimensions' => 'Cao '.fake()->numberBetween(8, 60).' cm',
            'glaze' => Str::ucfirst($glaze),
            'is_unique' => $isUnique,
            'stock' => $isUnique ? 1 : fake()->numberBetween(5, 200),
            'status' => fake()->boolean(90) ? Product::STATUS_PUBLISHED : Product::STATUS_HIDDEN,
            'hidden_by_admin' => false,
            'view_count' => fake()->numberBetween(0, 500),
        ];
    }
}
