<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\StoreMaterialBatchRequest;
use App\Http\Requests\Artisan\UpdateMaterialBatchRequest;
use App\Models\MaterialBatch;
use App\Models\Workshop;
use App\Services\MaterialBatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialBatchController extends Controller
{
    public function index(Request $request): View
    {
        $materials = $this->workshop($request)->materialBatches()
            ->with(['productionLots', 'images'])
            ->latest('received_on')
            ->paginate(24);

        return view('artisan.materials.index', compact('materials'));
    }

    public function create(): View
    {
        return view('artisan.materials.create');
    }

    public function store(StoreMaterialBatchRequest $request, MaterialBatchService $service): RedirectResponse
    {
        $material = $service->create($this->workshop($request), $request->validated());

        return to_route('artisan.materials.edit', $material)
            ->with('success', 'Đã tạo lô nguyên liệu. Bạn có thể tải ảnh nguồn nguyên liệu lên.');
    }

    public function edit(Request $request, MaterialBatch $material): View
    {
        $this->authorizeOwner($request, $material);
        $material->load(['images', 'productionLots']);

        return view('artisan.materials.edit', compact('material'));
    }

    public function update(
        UpdateMaterialBatchRequest $request,
        MaterialBatch $material,
        MaterialBatchService $service,
    ): RedirectResponse {
        $service->update($material, $request->validated());

        return to_route('artisan.materials.edit', $material)->with('success', 'Đã cập nhật lô nguyên liệu.');
    }

    public function destroy(Request $request, MaterialBatch $material, MaterialBatchService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $material);
        $service->delete($material);

        return to_route('artisan.materials.index')->with('success', 'Đã xóa lô nguyên liệu.');
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }

    private function authorizeOwner(Request $request, MaterialBatch $material): void
    {
        abort_unless($material->workshop_id === $this->workshop($request)->id, 403);
    }
}
