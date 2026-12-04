<?php

namespace App\Http\Requests\Artisan;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'artisan';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'unit' => trim((string) $this->input('unit')) ?: 'chiếc',
            'is_unique' => $this->boolean('is_unique'),
        ]);
    }

    public function rules(): array
    {
        $workshopId = $this->user()?->workshop?->id;

        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('category_workshop', 'category_id')->where('workshop_id', $workshopId),
            ],
            'production_lot_id' => [
                'required',
                'integer',
                Rule::exists('production_lots', 'id')->where('workshop_id', $workshopId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'unit' => ['required', 'string', 'max:20'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'glaze' => ['nullable', 'string', 'max:100'],
            'is_unique' => ['required', 'boolean'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in([Product::STATUS_PUBLISHED, Product::STATUS_HIDDEN])],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists' => 'Danh mục không thuộc danh mục sản xuất của xưởng.',
            'production_lot_id.required' => 'Vui lòng chọn lô sản xuất để sản phẩm có nhật ký.',
            'production_lot_id.exists' => 'Lô sản xuất không thuộc xưởng của bạn.',
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'description.required' => 'Vui lòng nhập mô tả sản phẩm.',
            'price.required' => 'Vui lòng nhập giá bán.',
            'price.integer' => 'Giá bán phải là số nguyên VNĐ.',
            'price.min' => 'Giá bán không được âm.',
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'stock.min' => 'Tồn kho không được âm.',
            'status.in' => 'Trạng thái sản phẩm không hợp lệ.',
        ];
    }
}
