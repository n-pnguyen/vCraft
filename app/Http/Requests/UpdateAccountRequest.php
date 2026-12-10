<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccountRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->input('name')), 'phone' => trim((string) $this->input('phone')) ?: null]);
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:100'], 'phone' => ['nullable', 'regex:/^(0|\+84)[0-9]{9,10}$/']];
    }

    public function messages(): array
    {
        return ['name.required' => 'Vui lòng nhập họ tên.', 'name.max' => 'Họ tên không được vượt quá 100 ký tự.', 'phone.regex' => 'Số điện thoại không đúng định dạng.'];
    }
}
