<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductFilterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'danh-muc' => ['nullable', 'string', 'max:255'],
            'ho' => ['nullable', 'string', 'max:255'],
            'gia-tu' => ['nullable', 'integer', 'min:0'],
            'gia-den' => ['nullable', 'integer', 'min:0', Rule::when($this->filled('gia-tu'), ['gte:gia-tu'])],
            'doc-ban' => ['nullable', Rule::in(['1'])],
            'sap-xep' => ['nullable', Rule::in(['moi-nhat', 'gia-tang', 'gia-giam'])],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return ['gia-tu.integer' => 'Giá từ phải là số nguyên.', 'gia-den.integer' => 'Giá đến phải là số nguyên.', 'gia-den.gte' => 'Giá đến phải lớn hơn hoặc bằng giá từ.', '*.min' => 'Giá trị không hợp lệ.', '*.in' => 'Lựa chọn không hợp lệ.'];
    }
}
