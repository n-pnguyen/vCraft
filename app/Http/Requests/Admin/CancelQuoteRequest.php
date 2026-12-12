<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

// C05: Admin hủy yêu cầu vi phạm; lý do bắt buộc, lưu vào cancel_reason VARCHAR(255)
class CancelQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'reason.required' => 'Vui lòng nhập lý do hủy.',
            'reason.max' => 'Lý do hủy tối đa 255 ký tự.',
        ];
    }
}
