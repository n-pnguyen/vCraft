<?php

namespace App\Http\Requests\Artisan;

use App\Models\Bid;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Hộ được chọn xác nhận nhận đơn + chọn lô sản xuất (T03)
// Không phải chào giá của mình hoặc không được chọn → 403; lô của xưởng khác / bị Admin ẩn → 422
class ConfirmBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        $bid = $this->route('bid');
        $workshop = $this->user()?->workshop;

        return $bid instanceof Bid
            && $workshop !== null
            && $bid->workshop_id === $workshop->id
            && $bid->status === Bid::STATUS_ACCEPTED;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'production_lot_id' => [
                'required', 'integer',
                Rule::exists('production_lots', 'id')
                    ->where('workshop_id', $this->user()?->workshop?->id)
                    ->where('hidden_by_admin', false),
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'production_lot_id.required' => 'Vui lòng chọn lô sản xuất cho đơn này.',
            'production_lot_id.integer' => 'Lô sản xuất không hợp lệ.',
            'production_lot_id.exists' => 'Lô sản xuất không thuộc xưởng của bạn hoặc đang bị ẩn.',
        ];
    }
}
