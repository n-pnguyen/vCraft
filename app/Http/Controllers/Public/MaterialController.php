<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MaterialBatch;
use App\Services\MaterialTraceService;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function show(MaterialBatch $material, MaterialTraceService $service): View
    {
        $material = $service->findVisible($material->id);
        return view('public.trace.material', ['material' => $material, 'lots' => $service->lots($material)]);
    }
}
