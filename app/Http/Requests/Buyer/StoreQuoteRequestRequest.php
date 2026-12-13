<?php

namespace App\Http\Requests\Buyer;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

// Tạo yêu cầu báo giá (B03, B04); description chỉ là văn bản (D23)
class StoreQuoteRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === User::ROLE_BUYER;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            // B04: slug hộ đặt thẳng; server tự tra hộ active (D12), không tin type gửi lên
            'ho' => ['nullable', 'string', 'max:150'],
            ...$this->quoteRules(),
        ];
    }

    /** @return array<string, mixed> */
    protected function quoteRules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'unit' => ['required', 'string', 'max:20'],
            'budget_per_unit' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'needed_by' => ['required', 'date', 'after:today'],
            'bidding_deadline' => ['required', 'date', 'after:now', 'before:needed_by'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'regex:/^(0|\+84)[0-9]{9,10}$/'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists' => 'Danh mục không hợp lệ.',
            'title.required' => 'Vui lòng nhập tiêu đề yêu cầu.',
            'title.max' => 'Tiêu đề tối đa 200 ký tự.',
            'description.required' => 'Vui lòng mô tả yêu cầu kỹ thuật.',
            'description.max' => 'Mô tả tối đa 5.000 ký tự.',
            'quantity.required' => 'Vui lòng nhập số lượng.',
            'quantity.integer' => 'Số lượng phải là số nguyên.',
            'quantity.min' => 'Số lượng phải từ 1 trở lên.',
            'quantity.max' => 'Số lượng tối đa 1.000.000.',
            'unit.required' => 'Vui lòng nhập đơn vị tính.',
            'unit.max' => 'Đơn vị tính tối đa 20 ký tự.',
            'budget_per_unit.integer' => 'Ngân sách phải là số nguyên (VNĐ).',
            'budget_per_unit.min' => 'Ngân sách không được âm.',
            'budget_per_unit.max' => 'Ngân sách quá lớn.',
            'needed_by.required' => 'Vui lòng chọn hạn giao hàng.',
            'needed_by.date' => 'Hạn giao hàng không hợp lệ.',
            'needed_by.after' => 'Hạn giao hàng phải sau hôm nay.',
            'bidding_deadline.required' => 'Vui lòng chọn hạn nhận chào giá.',
            'bidding_deadline.date' => 'Hạn nhận chào giá không hợp lệ.',
            'bidding_deadline.after' => 'Hạn nhận chào giá phải sau thời điểm hiện tại.',
            'bidding_deadline.before' => 'Hạn nhận chào giá phải trước ngày giao hàng.',
            'delivery_address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'delivery_address.max' => 'Địa chỉ giao hàng tối đa 500 ký tự.',
            'contact_phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'contact_phone.regex' => 'Số điện thoại không hợp lệ (bắt đầu bằng 0 hoặc +84, 10–11 chữ số).',
        ];
    }
}
