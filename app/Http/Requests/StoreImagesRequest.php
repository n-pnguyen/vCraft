<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreImagesRequest extends FormRequest
{
    public const OWNER_TYPES = [
        'product',
        'production_lot',
        'lot_milestone',
        'material_batch',
        'post',
        'workshop',
    ];

    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->role === User::ROLE_ARTISAN
            && $user->status === User::STATUS_ACTIVE
            && $user->workshop()->exists();
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'owner_type' => ['required', 'string', Rule::in(self::OWNER_TYPES)],
            'owner_id' => ['required', 'integer', 'min:1'],
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'owner_type.required' => 'Vui lòng chọn loại dữ liệu nhận ảnh.',
            'owner_type.in' => 'Loại dữ liệu nhận ảnh không hợp lệ.',
            'owner_id.required' => 'Vui lòng chọn dữ liệu nhận ảnh.',
            'owner_id.integer' => 'Mã dữ liệu nhận ảnh không hợp lệ.',
            'owner_id.min' => 'Mã dữ liệu nhận ảnh không hợp lệ.',
            'images.required' => 'Vui lòng chọn ít nhất một ảnh.',
            'images.array' => 'Danh sách ảnh không hợp lệ.',
            'images.min' => 'Vui lòng chọn ít nhất một ảnh.',
            'images.max' => 'Mỗi lần chỉ được tải lên tối đa 20 ảnh.',
            'images.*.required' => 'Tệp ảnh không được để trống.',
            'images.*.file' => 'Tệp tải lên không hợp lệ.',
            'images.*.image' => 'Tệp tải lên phải là ảnh thật.',
            'images.*.mimes' => 'Ảnh phải có định dạng JPEG, PNG hoặc WebP.',
            'images.*.max' => 'Mỗi ảnh không được lớn hơn 10 MB.',
        ];
    }
}
