<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

// C05: Admin mời thêm hộ. Hộ active / chưa được mời kiểm tra lại dưới khóa trong QuoteMonitorService
class InviteWorkshopsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'workshop_ids' => ['required', 'array', 'min:1', 'max:50'],
            'workshop_ids.*' => ['integer', 'distinct', 'exists:workshops,id'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'workshop_ids.required' => 'Vui lòng chọn ít nhất một hộ.',
            'workshop_ids.array' => 'Danh sách hộ không hợp lệ.',
            'workshop_ids.min' => 'Vui lòng chọn ít nhất một hộ.',
            'workshop_ids.max' => 'Mỗi lần mời tối đa 50 hộ.',
            'workshop_ids.*.integer' => 'Hộ được chọn không hợp lệ.',
            'workshop_ids.*.distinct' => 'Một hộ bị chọn trùng.',
            'workshop_ids.*.exists' => 'Hộ được chọn không tồn tại.',
        ];
    }
}
