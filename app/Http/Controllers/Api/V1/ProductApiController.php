<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::query()->with(['category', 'workshop', 'images'])
            ->where('status', Product::STATUS_PUBLISHED)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->active())
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->string('category'))))
            ->when($request->filled('workshop'), fn ($q) => $q->whereHas('workshop', fn ($w) => $w->where('slug', $request->string('workshop'))))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest('id')->paginate(24);

        return response()->json(['data' => $products->getCollection()->map(fn (Product $product) => [
            'slug' => $product->slug, 'name' => $product->name, 'price' => $product->price, 'unit' => $product->unit,
            'category' => $product->category?->name, 'workshop' => $product->workshop?->name,
            'thumb' => $product->images->first()?->path_thumb,
        ])->values(), 'meta' => ['current_page' => $products->currentPage(), 'last_page' => $products->lastPage(), 'total' => $products->total()]]);
    }
}
