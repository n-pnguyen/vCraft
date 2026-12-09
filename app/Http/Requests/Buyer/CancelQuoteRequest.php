<?php

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

// Hủy yêu cầu (T03): lý do bắt buộc, lưu vào cancel_reason VARCHAR(255)
class CancelQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('quote')?->buyer_id === $this->user()?->id;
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
