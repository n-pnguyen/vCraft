<?php

namespace App\Http\Requests\Artisan;

use App\Models\QuoteRequest;
use App\Models\User;
use App\Services\BidService;
use Illuminate\Foundation\Http\FormRequest;

// Gửi chào giá (A03): đơn giá, số lượng nhận làm, ngày giao, lời chào
// Hộ không có trong quote_invitations → 403 trước khi kiểm tra dữ liệu (docs/05 mục 9.3)
class StoreBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        $quote = $this->route('quote');
        $workshop = $this->user()?->workshop;

        return $this->user()?->role === User::ROLE_ARTISAN
            && $workshop !== null
            && $quote instanceof QuoteRequest
            && app(BidService::class)->isInvited($quote, $workshop);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        // G06: hộ nhận làm một phần, tối đa bằng số lượng của yêu cầu
        $maxQuantity = $this->route('quote')?->quantity ?? 1;

        return [
            'unit_price' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'quantity_offered' => ['required', 'integer', 'min:1', 'max:'.$maxQuantity],
            'delivery_date' => ['required', 'date', 'after:today'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'unit_price.required' => 'Vui lòng nhập đơn giá.',
            'unit_price.integer' => 'Đơn giá phải là số nguyên (VNĐ).',
            'unit_price.min' => 'Đơn giá phải lớn hơn 0.',
            'unit_price.max' => 'Đơn giá quá lớn.',
            'quantity_offered.required' => 'Vui lòng nhập số lượng nhận làm.',
            'quantity_offered.integer' => 'Số lượng phải là số nguyên.',
            'quantity_offered.min' => 'Số lượng nhận làm phải từ 1 trở lên.',
            'quantity_offered.max' => 'Số lượng nhận làm không được vượt quá số lượng của yêu cầu (:max).',
            'delivery_date.required' => 'Vui lòng chọn ngày giao.',
            'delivery_date.date' => 'Ngày giao không hợp lệ.',
            'delivery_date.after' => 'Ngày giao phải sau hôm nay.',
            'note.max' => 'Lời chào tối đa 2.000 ký tự.',
        ];
    }
}
