<?php

namespace App\Http\Requests\Artisan;

use App\Models\LotMilestone;
use Illuminate\Foundation\Http\FormRequest;

class DestroyMilestoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        $milestone = $this->route('milestone');

        return $this->user()?->role === 'artisan'
            && $milestone instanceof LotMilestone
            && $milestone->productionLot?->workshop_id === $this->user()?->workshop?->id;
    }

    public function rules(): array
    {
        return [];
    }
}
