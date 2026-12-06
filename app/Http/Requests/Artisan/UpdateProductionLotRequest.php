<?php

namespace App\Http\Requests\Artisan;

use App\Models\ProductionLot;

class UpdateProductionLotRequest extends StoreProductionLotRequest
{
    public function authorize(): bool
    {
        $lot = $this->route('lot');

        return parent::authorize()
            && $lot instanceof ProductionLot
            && $lot->workshop_id === $this->user()?->workshop?->id;
    }
}
