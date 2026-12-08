<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\StoreProductionLotRequest;
use App\Http\Requests\Artisan\UpdateProductionLotRequest;
use App\Models\ProductionLot;
use App\Models\Workshop;
use App\Services\ProductionLotService;
use App\Services\QrService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LotController extends Controller
{
    public function index(Request $request): View
    {
        $lots = $this->workshop($request)->productionLots()
            ->with(['materialBatches', 'images'])
            ->withCount('milestones')
            ->latest('started_on')
            ->paginate(24);

        return view('artisan.lots.index', compact('lots'));
    }

    public function create(Request $request): View
    {
        return view('artisan.lots.create', [
            'materials' => $this->materials($this->workshop($request)),
        ]);
    }

    public function store(StoreProductionLotRequest $request, ProductionLotService $service): RedirectResponse
    {
        $lot = $service->create($this->workshop($request), $request->validated());

        return to_route('artisan.lots.edit', $lot)
            ->with('success', 'Đã tạo lô sản xuất. Hãy thêm ảnh và các mốc thời gian.');
    }

    public function edit(Request $request, ProductionLot $lot, QrService $qr): View
    {
        $workshop = $this->authorizeOwner($request, $lot);
        $lot->load(['images', 'milestones.images', 'materialBatches']);

        return view('artisan.lots.edit', [
            'lot' => $lot,
            'materials' => $this->materials($workshop),
            'qrDataUri' => $qr->dataUriForLot($lot),
        ]);
    }

    public function update(
        UpdateProductionLotRequest $request,
        ProductionLot $lot,
        ProductionLotService $service,
    ): RedirectResponse {
        $service->update($lot, $request->validated());

        return to_route('artisan.lots.edit', $lot)->with('success', 'Đã cập nhật lô sản xuất.');
    }

    public function destroy(Request $request, ProductionLot $lot, ProductionLotService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $lot);
        $service->delete($lot);

        return to_route('artisan.lots.index')->with('success', 'Đã xóa lô sản xuất.');
    }

    public function publish(Request $request, ProductionLot $lot, ProductionLotService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $lot);
        $service->publish($lot);

        return to_route('artisan.lots.edit', $lot)->with('success', 'Lô sản xuất đã được công khai.');
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }

    private function authorizeOwner(Request $request, ProductionLot $lot): Workshop
    {
        $workshop = $this->workshop($request);
        abort_unless($lot->workshop_id === $workshop->id, 403);

        return $workshop;
    }

    private function materials(Workshop $workshop)
    {
        return $workshop->materialBatches()->latest('received_on')->get();
    }
}
