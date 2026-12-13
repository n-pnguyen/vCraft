<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProductionLot;
use App\Services\LotTraceService;
use Illuminate\View\View;

class TraceController extends Controller
{
    public function lot(ProductionLot $lot, LotTraceService $service): View
    {
        $lot = $service->findPublic($lot->id);
        return view('public.trace.lot', ['lot' => $lot, 'products' => $service->products($lot)]);
    }
}
