<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

// 7 danh mục sản phẩm (docs/03 mục 7.1)
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // GT 6.2.6: mảng slug => [tên, mô tả]
        $categories = [
            'bat-dia' => ['Bát đĩa', 'Bát, đĩa, đồ gia dụng hằng ngày'],
            'am-chen' => ['Ấm chén', 'Ấm trà, chén, bộ trà, cốc'],
            'binh-lo' => ['Bình lọ', 'Bình hoa, lọ, chóe'],
            'do-tho-cung' => ['Đồ thờ cúng', 'Lư hương, chân nến, bát hương'],
            'gom-trang-tri' => ['Gốm trang trí', 'Đĩa cảnh, tượng, chậu cây, đồ trang trí'],
            'qua-tang-in-logo' => ['Quà tặng in logo', 'Cốc, bộ quà tặng cá nhân hóa cho doanh nghiệp'],
            'gach-gom' => ['Gạch gốm', 'Gạch ốp, gạch trang trí'],
        ];

        $order = 0;
        foreach ($categories as $slug => [$name, $description]) {
            Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'sort_order' => ++$order,
            ]);
        }
    }
}
