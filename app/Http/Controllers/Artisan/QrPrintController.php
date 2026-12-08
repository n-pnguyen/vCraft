<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\ProductionLot;
use App\Services\QrService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QrPrintController extends Controller
{
    public function show(Request $request, ProductionLot $lot, QrService $qr): View
    {
        abort_unless($lot->workshop_id === $request->user()->workshop?->id, 403);
        $lot->load('workshop:id,name');

        return view('artisan.lots.print', [
            'lot' => $lot,
            'qrDataUri' => $qr->dataUriForLot($lot, 320),
        ]);
    }
}
