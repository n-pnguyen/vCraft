<?php

namespace App\Http\Requests\Artisan;

use App\Models\LotMilestone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateMilestoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        $milestone = $this->route('milestone');

        return $this->user()?->role === 'artisan'
            && $milestone instanceof LotMilestone
            && $milestone->productionLot?->workshop_id === $this->user()?->workshop?->id;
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
            $milestone = $this->route('milestone');
            if (! $milestone instanceof LotMilestone || ! $this->filled('happened_on')) {
                return;
            }

            $date = $this->date('happened_on');
            $previous = $milestone->productionLot->milestones()
                ->where('sort_order', '<', $milestone->sort_order)
                ->orderByDesc('sort_order')->first();
            $next = $milestone->productionLot->milestones()
                ->where('sort_order', '>', $milestone->sort_order)
                ->orderBy('sort_order')->first();

            if ($previous !== null && $date?->lt($previous->happened_on)) {
                $validator->errors()->add('happened_on', 'Ngày của mốc không được sớm hơn mốc trước.');
            }
            if ($next !== null && $date?->gt($next->happened_on)) {
                $validator->errors()->add('happened_on', 'Ngày của mốc không được muộn hơn mốc tiếp theo.');
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return (new StoreMilestoneRequest)->messages();
    }
}
