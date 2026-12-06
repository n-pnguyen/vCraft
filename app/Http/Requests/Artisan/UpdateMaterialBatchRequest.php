<?php

namespace App\Http\Requests\Artisan;

use App\Models\MaterialBatch;

class UpdateMaterialBatchRequest extends StoreMaterialBatchRequest
{
    public function authorize(): bool
    {
        $material = $this->route('material');

        return parent::authorize()
            && $material instanceof MaterialBatch
            && $material->workshop_id === $this->user()?->workshop?->id;
    }
}
