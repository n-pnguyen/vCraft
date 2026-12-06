<?php

namespace App\Http\Requests\Artisan;

use App\Models\MaterialBatch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaterialBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'artisan' && $this->user()?->workshop !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'material_type' => ['required', Rule::in(array_keys(MaterialBatch::TYPE_LABELS))],
            'source_location' => ['required', 'string', 'max:255'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'received_on' => ['required', 'date', 'before_or_equal:today'],
            'quantity_note' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'material_type.required' => 'Vui lòng chọn loại nguyên liệu.',
            'material_type.in' => 'Loại nguyên liệu không hợp lệ.',
            'source_location.required' => 'Vui lòng nhập nơi lấy nguyên liệu.',
            'received_on.required' => 'Vui lòng chọn ngày nhận nguyên liệu.',
            'received_on.before_or_equal' => 'Ngày nhận không được sau hôm nay.',
        ];
    }
}
