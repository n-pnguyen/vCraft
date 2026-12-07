<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ProductFilterRequest;
use App\Models\Category;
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

    public function loadMore(ProductFilterRequest $request, ProductCatalogService $service): View
    {
        return view('public.products._grid', ['products' => $service->paginate($request->validated())]);
    }

    private function catalog(array $filters, ProductCatalogService $service): View
    {
        return view('public.products.index', ['products' => $service->paginate($filters), 'categories' => $service->categories(), 'workshops' => $service->workshops(), 'filters' => $filters]);
    }
}
