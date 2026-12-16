<?php

namespace App\Http\Requests\Admin;

use App\Models\ActivityLog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Bộ lọc trang nhật ký /quan-tri/nhat-ky (C06): ?hanh-dong=&tu-ngay=&den-ngay=
// Trang GET: lỗi → 302 về trang nhật ký không kèm bộ lọc (tránh vòng lặp khi Referer là chính URL lỗi)
class ActivityLogFilterRequest extends FormRequest
{
    protected $redirectRoute = 'admin.logs.index';

    public function authorize(): bool
    {
        return true;   // route đã có role:admin
    }

    public function rules(): array
    {
        return [
            'hanh-dong' => ['nullable', 'string', Rule::in(array_keys(ActivityLog::ACTIONS))],
            'tu-ngay' => ['nullable', 'date_format:Y-m-d'],
            'den-ngay' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tu-ngay'],
        ];
    }

    public function messages(): array
    {
        return [
            'hanh-dong.in' => 'Hành động không hợp lệ.',
            'tu-ngay.date_format' => 'Từ ngày phải có dạng năm-tháng-ngày.',
            'den-ngay.date_format' => 'Đến ngày phải có dạng năm-tháng-ngày.',
            'den-ngay.after_or_equal' => 'Đến ngày không được trước từ ngày.',
        ];
    }
}
