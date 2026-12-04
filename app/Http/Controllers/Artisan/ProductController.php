<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artisan\StoreProductRequest;
use App\Http\Requests\Artisan\UpdateProductRequest;
use App\Models\Product;
use App\Models\Workshop;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $workshop = $this->workshop($request);
        $products = $workshop->products()
            ->with(['category', 'productionLot', 'images'])
            ->latest()
            ->paginate(24);

        return view('artisan.products.index', compact('products'));
    }

    public function create(Request $request): View
    {
        return view('artisan.products.create', $this->formData($this->workshop($request)));
    }

    public function store(StoreProductRequest $request, ProductService $service): RedirectResponse
    {
        $product = $service->create($this->workshop($request), $request->validated());

        return to_route('artisan.products.edit', $product)
            ->with('success', 'Đã tạo sản phẩm. Bạn có thể tải ảnh sản phẩm lên.');
    }

    public function edit(Request $request, Product $product): View
    {
        $workshop = $this->authorizeOwner($request, $product);
        $product->load('images');

        return view('artisan.products.edit', [
            ...$this->formData($workshop),
            'product' => $product,
        ]);
    }

    public function update(
        UpdateProductRequest $request,
        Product $product,
        ProductService $service,
    ): RedirectResponse {
        $this->authorizeOwner($request, $product);
        $service->update($product, $request->validated());

        return to_route('artisan.products.edit', $product)->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Request $request, Product $product, ProductService $service): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $service->delete($product);

        return to_route('artisan.products.index')->with('success', 'Đã xóa sản phẩm.');
    }

    private function workshop(Request $request): Workshop
    {
        return $request->user()->workshop()->firstOrFail();
    }

    private function authorizeOwner(Request $request, Product $product): Workshop
    {
        $workshop = $this->workshop($request);
        abort_unless($product->workshop_id === $workshop->id, 403);

        return $workshop;
    }

    /** @return array<string, mixed> */
    private function formData(Workshop $workshop): array
    {
        return [
            'categories' => $workshop->categories()->orderBy('sort_order')->orderBy('name')->get(),
            'lots' => $workshop->productionLots()->latest('started_on')->latest()->get(),
        ];
    }
}
