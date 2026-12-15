<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Tạo tin tức (C02, C03); quyền Admin đã kiểm tra ở middleware role:admin
class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(array_keys(News::CATEGORY_LABELS))],
            'title' => ['required', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:20000'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:10240'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'category.required' => 'Vui lòng chọn chuyên mục.',
            'category.in' => 'Chuyên mục không hợp lệ.',
            'title.required' => 'Vui lòng nhập tiêu đề.',
            'title.max' => 'Tiêu đề tối đa 200 ký tự.',
            'summary.max' => 'Tóm tắt tối đa 300 ký tự.',
            'body.required' => 'Vui lòng nhập nội dung.',
            'body.max' => 'Nội dung tối đa 20.000 ký tự.',
            'is_published.boolean' => 'Trạng thái công bố không hợp lệ.',
            'is_featured.boolean' => 'Giá trị nổi bật không hợp lệ.',
            'cover.image' => 'Ảnh bìa phải là tệp ảnh.',
            'cover.mimes' => 'Ảnh bìa chỉ nhận JPEG, PNG hoặc WebP.',
            'cover.max' => 'Ảnh bìa tối đa 10 MB.',
        ];
    }
}
