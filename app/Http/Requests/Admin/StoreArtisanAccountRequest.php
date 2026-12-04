<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Auth\ArtisanApplicationRequest;

// Admin tạo thẳng tài khoản hộ (C01, docs/04 mục 8.3 bước 5).
// Dùng lại luật của đơn đăng ký hộ, bỏ mật khẩu (hệ thống sinh) và giấy xác nhận.
// Tọa độ vẫn bắt buộc, trong khung làng, vì hộ được duyệt ngay (A07, T05).
// Quyền Admin đã kiểm tra bằng middleware role:admin.
class StoreArtisanAccountRequest extends ArtisanApplicationRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        unset($rules['password'], $rules['membership_proof']);

        return $rules;
    }
}
