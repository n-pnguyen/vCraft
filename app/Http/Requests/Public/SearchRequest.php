<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function rules(): array
    {
        return ['q' => 'nullable|string|max:100', 'loai' => 'nullable|string|in:ho,san-pham'];
    }

    public function messages(): array
    {
        return ['q.max' => 'Nhập tối đa 100 ký tự.', '*.string' => 'Vui lòng nhập văn bản.', 'loai.in' => 'Chọn sản phẩm hoặc hộ sản xuất.'];
    }
}
