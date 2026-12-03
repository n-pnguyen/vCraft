<?php

namespace App\Http\Requests\Artisan;

use Illuminate\Foundation\Http\FormRequest;

class StoreCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'artisan';
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'issuer' => ['nullable', 'string', 'max:200'],
            'issued_on' => ['nullable', 'date', 'before_or_equal:today'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên chứng nhận.',
            'issued_on.before_or_equal' => 'Ngày cấp không được sau hôm nay.',
            'file.required' => 'Vui lòng chọn tệp chứng nhận.',
            'file.mimes' => 'Chứng nhận chỉ nhận PDF hoặc ảnh JPEG, PNG, WebP.',
            'file.max' => 'Tệp chứng nhận tối đa 5 MB.',
            'file.uploaded' => 'Tải tệp thất bại, có thể tệp quá lớn.',
        ];
    }
}
