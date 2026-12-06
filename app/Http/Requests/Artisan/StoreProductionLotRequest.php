<?php

namespace App\Http\Requests\Artisan;

use App\Models\ProductionLot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreProductionLotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'artisan' && $this->user()?->workshop !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $workshopId = $this->user()?->workshop?->id;

        return [
            'name' => ['required', 'string', 'max:150'],
            'story' => ['required', 'string', 'max:20000'],
            'quantity' => ['required', 'integer', 'min:1'],
            'started_on' => ['required', 'date', 'before_or_equal:today'],
            'finished_on' => ['nullable', 'date', 'after_or_equal:started_on', 'before_or_equal:today'],
            'status' => ['required', Rule::in([
                ProductionLot::STATUS_IN_PROGRESS,
                ProductionLot::STATUS_COMPLETED,
            ])],
            'material_batch_ids' => ['nullable', 'array'],
            'material_batch_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('material_batches', 'id')->where('workshop_id', $workshopId),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('status') === ProductionLot::STATUS_COMPLETED && ! $this->filled('finished_on')) {
                $validator->errors()->add('finished_on', 'Vui lòng nhập ngày hoàn thành cho lô đã hoàn thành.');
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên lô sản xuất.',
            'story.required' => 'Vui lòng nhập câu chuyện sản xuất.',
            'quantity.required' => 'Vui lòng nhập số lượng sản phẩm.',
            'quantity.min' => 'Số lượng sản phẩm phải lớn hơn 0.',
            'started_on.required' => 'Vui lòng chọn ngày bắt đầu.',
            'started_on.before_or_equal' => 'Ngày bắt đầu không được sau hôm nay.',
            'finished_on.after_or_equal' => 'Ngày hoàn thành không được trước ngày bắt đầu.',
            'finished_on.before_or_equal' => 'Ngày hoàn thành không được sau hôm nay.',
            'status.in' => 'Trạng thái lô không hợp lệ.',
            'material_batch_ids.*.exists' => 'Lô nguyên liệu không thuộc xưởng của bạn.',
            'material_batch_ids.*.distinct' => 'Lô nguyên liệu bị chọn trùng.',
        ];
    }
}
