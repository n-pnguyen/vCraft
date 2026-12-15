<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ProductFilterRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\QrService;
use App\Services\ProductCatalogService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(ProductFilterRequest $request, ProductCatalogService $service): View
    {
        return $this->catalog($request->validated(), $service);
    }

    public function byCategory(Category $category, ProductFilterRequest $request, ProductCatalogService $service): View
    {
        return $this->catalog(array_merge($request->validated(), ['danh-muc' => $category->slug]), $service);
    }

    public function show(Product $product, ProductCatalogService $service, QrService $qrService, \App\Repositories\StatsRepository $stats): View
    {
        $product = $service->findVisible($product);
        $stats->incrementView($product->id);
        $lot = $product->productionLot;
        $lotQr = $lot && $lot->is_public && ! $lot->hidden_by_admin
            ? $qrService->dataUriForLot($lot)
            : null;

        return view('public.products.show', [
            'product' => $product,
            'relatedProducts' => $service->relatedByLot($product),
            'recent' => $service->recentlyViewed($product),
            'lotQr' => $lotQr,
        ]);
    }

    public function loadMore(ProductFilterRequest $request, ProductCatalogService $service): View
    {
        return view('partials.product-grid', ['products' => $service->paginate($request->validated())]);
    }

    private function catalog(array $filters, ProductCatalogService $service): View
    {
        return view('public.products.index', ['products' => $service->paginate($filters), 'categories' => $service->categories(), 'workshops' => $service->workshops(), 'filters' => $filters]);
    }
}
