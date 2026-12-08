<?php

namespace App\Http\Requests\Artisan;

use App\Http\Requests\Auth\ArtisanApplicationRequest;
use App\Http\Requests\Concerns\ValidatesOpeningHours;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    use ValidatesOpeningHours;

    public function authorize(): bool
    {
        return $this->user()?->role === 'artisan';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'owner_name' => ['required', 'string', 'max:100'],
            'style' => ['required', Rule::in(['traditional', 'modern', 'mixed'])],
            'short_intro' => ['required', 'string', 'max:300'],
            'family_history' => ['required', 'string', 'max:5000'],
            'founded_year' => ['nullable', 'integer', 'min:1000', 'max:'.now()->year],
            'generations' => ['nullable', 'integer', 'min:1', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:'.ArtisanApplicationRequest::LAT_MIN.','.ArtisanApplicationRequest::LAT_MAX],
            'longitude' => ['required', 'numeric', 'between:'.ArtisanApplicationRequest::LNG_MIN.','.ArtisanApplicationRequest::LNG_MAX],
            'is_open_for_visit' => ['nullable', 'boolean'],
            ...$this->openingHoursRules(),
            'experience_info' => ['nullable', 'string', 'max:5000'],
            'video_url' => ['nullable', 'url:http,https', 'max:255'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['integer', 'distinct', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên hộ hoặc xưởng.',
            'owner_name.required' => 'Vui lòng nhập tên chủ hộ hoặc nghệ nhân.',
            'style.in' => 'Hướng đi của xưởng không hợp lệ.',
            'short_intro.required' => 'Vui lòng nhập phần giới thiệu ngắn.',
            'short_intro.max' => 'Giới thiệu ngắn tối đa 300 ký tự.',
            'family_history.required' => 'Vui lòng nhập lịch sử gia đình làm nghề.',
            'address.required' => 'Vui lòng nhập địa chỉ xưởng.',
            'latitude.required' => 'Vui lòng bấm lên bản đồ để chọn vị trí xưởng.',
            'longitude.required' => 'Vui lòng bấm lên bản đồ để chọn vị trí xưởng.',
            'latitude.between' => 'Vị trí phải nằm trong khu vực làng Bát Tràng.',
            'longitude.between' => 'Vị trí phải nằm trong khu vực làng Bát Tràng.',
            ...$this->openingHoursMessages(),
            'categories.required' => 'Vui lòng chọn ít nhất một danh mục sản xuất.',
            'categories.*.exists' => 'Danh mục sản xuất không tồn tại.',
            'video_url.url' => 'Liên kết video phải là địa chỉ HTTP hoặc HTTPS hợp lệ.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->mergeOpeningHours();
    }
}
