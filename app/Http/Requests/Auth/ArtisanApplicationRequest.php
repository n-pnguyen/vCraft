<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\ValidatesOpeningHours;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

// Đơn đăng ký hộ sản xuất /dang-ky-ho-san-xuat (A08, docs/04 mục 8.3)
class ArtisanApplicationRequest extends FormRequest
{
    use ValidatesOpeningHours;

    // Khung bao quanh đường bao làng ở docs/08 mục 1.3 (A07, T05)
    public const LAT_MIN = 20.9707;
    public const LAT_MAX = 20.9826;
    public const LNG_MIN = 105.9078;
    public const LNG_MAX = 105.9182;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Tài khoản
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(0|\+84)[0-9]{9,10}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],

            // Hồ sơ xưởng (docs/03 mục 7.1)
            'workshop_name' => ['required', 'string', 'max:150'],
            'style' => ['required', Rule::in(['traditional', 'modern', 'mixed'])],
            'short_intro' => ['required', 'string', 'max:300'],
            'family_history' => ['required', 'string', 'max:5000'],
            'founded_year' => ['nullable', 'integer', 'min:1000', 'max:'.now()->year],
            'generations' => ['nullable', 'integer', 'min:1', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            ...$this->openingHoursRules(),   // D22: 3 ô chọn → opening_hours
            'latitude' => ['required', 'numeric', 'between:'.self::LAT_MIN.','.self::LAT_MAX],
            'longitude' => ['required', 'numeric', 'between:'.self::LNG_MIN.','.self::LNG_MAX],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['integer', 'distinct', 'exists:categories,id'],

            // Giấy xác nhận hội viên – lưu disk local, không qua ImageService (D16)
            'membership_proof' => ['required', 'image', 'mimes:jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ tên chủ hộ.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được đăng ký.',
            'phone.required' => 'Vui lòng nhập số điện thoại để Ban quản lý liên hệ.',
            'phone.regex' => 'Số điện thoại phải bắt đầu bằng 0 hoặc +84 và có 10–11 chữ số.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'workshop_name.required' => 'Vui lòng nhập tên hộ/xưởng.',
            'style.required' => 'Vui lòng chọn hướng đi của hộ.',
            'style.in' => 'Hướng đi không hợp lệ.',
            'short_intro.required' => 'Vui lòng nhập giới thiệu ngắn.',
            'short_intro.max' => 'Giới thiệu ngắn tối đa 300 ký tự.',
            'family_history.required' => 'Vui lòng nhập lịch sử gia đình làm nghề.',
            'founded_year.min' => 'Năm thành lập không hợp lệ.',
            'founded_year.max' => 'Năm thành lập không được sau năm nay.',
            'generations.min' => 'Số đời làm nghề phải từ 1 trở lên.',
            'address.required' => 'Vui lòng nhập địa chỉ.',
            'latitude.required' => 'Vui lòng bấm lên bản đồ để chọn vị trí xưởng.',
            'longitude.required' => 'Vui lòng bấm lên bản đồ để chọn vị trí xưởng.',
            'latitude.between' => 'Vị trí phải nằm trong khu làng Bát Tràng.',
            'longitude.between' => 'Vị trí phải nằm trong khu làng Bát Tràng.',
            ...$this->openingHoursMessages(),
            'categories.required' => 'Vui lòng chọn ít nhất một danh mục sản xuất.',
            'categories.min' => 'Vui lòng chọn ít nhất một danh mục sản xuất.',
            'categories.*.exists' => 'Danh mục không tồn tại.',
            'membership_proof.required' => 'Vui lòng tải ảnh giấy xác nhận hội viên làng nghề.',
            'membership_proof.image' => 'Giấy xác nhận phải là tệp ảnh.',
            'membership_proof.mimes' => 'Giấy xác nhận chỉ nhận ảnh JPEG hoặc PNG.',
            'membership_proof.max' => 'Ảnh giấy xác nhận tối đa 5 MB.',
            'membership_proof.uploaded' => 'Tải ảnh thất bại, có thể tệp quá lớn.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->mergeOpeningHours();
    }
}
