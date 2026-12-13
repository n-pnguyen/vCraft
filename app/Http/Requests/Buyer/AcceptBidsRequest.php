<?php

namespace App\Http\Requests\Buyer;

use App\Models\QuoteRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

// Chốt chào giá (B05, G06): [{bid_id, allocated_quantity}], tổng = quantity của yêu cầu → sai thì 422
// Trạng thái chào giá (submitted) và ≤ quantity_offered kiểm tra dưới khóa trong BidDecisionService
class AcceptBidsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('quote')?->buyer_id === $this->user()?->id;
    }

    // Form không JS gửi cả dòng để trống/0 → bỏ đi, chỉ giữ hộ được giao số lượng
    protected function prepareForValidation(): void
    {
        $rows = $this->input('allocations');
        if (! is_array($rows)) {
            return;
        }

        $this->merge(['allocations' => array_values(array_filter($rows,
            fn ($row) => ! is_array($row) || ! in_array($row['allocated_quantity'] ?? null, [null, '', '0', 0], true)
        ))]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*' => ['array'],
            'allocations.*.bid_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('bids', 'id')->where('quote_request_id', $this->route('quote')?->id),
            ],
            'allocations.*.allocated_quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var QuoteRequest $quote */
                $quote = $this->route('quote');
                // GT 4.1.3 (phía PHP): cộng dồn số lượng phân bổ
                $total = array_sum(array_map(fn ($row) => (int) $row['allocated_quantity'], $this->input('allocations')));

                if ($total !== $quote->quantity) {
                    $validator->errors()->add('allocations',
                        'Tổng số lượng phân bổ ('.number_format($total, 0, ',', '.').') phải bằng số lượng yêu cầu ('
                        .number_format($quote->quantity, 0, ',', '.').').');
                }
            },
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'allocations.required' => 'Hãy giao số lượng cho ít nhất một hộ.',
            'allocations.array' => 'Dữ liệu phân bổ không hợp lệ.',
            'allocations.min' => 'Hãy giao số lượng cho ít nhất một hộ.',
            'allocations.*.array' => 'Dữ liệu phân bổ không hợp lệ.',
            'allocations.*.bid_id.required' => 'Thiếu mã chào giá.',
            'allocations.*.bid_id.integer' => 'Mã chào giá không hợp lệ.',
            'allocations.*.bid_id.distinct' => 'Mỗi chào giá chỉ được phân bổ một lần.',
            'allocations.*.bid_id.exists' => 'Chào giá không thuộc yêu cầu này.',
            'allocations.*.allocated_quantity.required' => 'Vui lòng nhập số lượng giao.',
            'allocations.*.allocated_quantity.integer' => 'Số lượng giao phải là số nguyên.',
            'allocations.*.allocated_quantity.min' => 'Số lượng giao phải từ 1 trở lên.',
        ];
    }
}
