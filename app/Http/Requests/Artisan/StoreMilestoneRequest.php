<?php

namespace App\Http\Requests\Artisan;

use App\Models\LotMilestone;
use App\Models\ProductionLot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreMilestoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        $lot = $this->route('lot');

        return $this->user()?->role === 'artisan'
            && $lot instanceof ProductionLot
            && $lot->workshop_id === $this->user()?->workshop?->id;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'stage' => ['required', Rule::in(array_keys(LotMilestone::STAGE_LABELS))],
            'title' => ['required', 'string', 'max:150'],
            'happened_on' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'max:10000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $lot = $this->route('lot');
            if (! $lot instanceof ProductionLot || ! $this->filled('happened_on')) {
                return;
            }

            $previous = $lot->milestones()->orderByDesc('sort_order')->first();
            if ($previous !== null && $this->date('happened_on')?->lt($previous->happened_on)) {
                $validator->errors()->add('happened_on', 'Ngày của mốc không được sớm hơn mốc trước.');
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'stage.required' => 'Vui lòng chọn công đoạn.',
            'stage.in' => 'Công đoạn không hợp lệ.',
            'title.required' => 'Vui lòng nhập tiêu đề mốc.',
            'happened_on.required' => 'Vui lòng chọn ngày diễn ra.',
            'happened_on.before_or_equal' => 'Ngày của mốc không được sau hôm nay.',
            'description.required' => 'Vui lòng nhập mô tả mốc.',
        ];
    }
}
