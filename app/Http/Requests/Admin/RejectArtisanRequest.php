<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

// Từ chối đơn hộ: bắt buộc lý do (C01, TC03). Gửi JSON thiếu lý do → 422
class RejectArtisanRequest extends FormRequest
{
    // Quyền Admin đã kiểm tra bằng middleware role:admin
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['reject_reason' => trim((string) $this->input('reject_reason'))]);
    }

    public function rules(): array
    {
        return [
            'reject_reason' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'reject_reason.required' => 'Vui lòng nhập lý do từ chối.',
            'reject_reason.max' => 'Lý do từ chối tối đa 255 ký tự.',
        ];
    }
}
