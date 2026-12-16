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
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'workshop' => ['nullable', 'string', 'max:100'],
            'q' => ['nullable', 'string', 'max:160'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $products = Product::query()->with(['category', 'workshop', 'images'])
            ->where('status', Product::STATUS_PUBLISHED)->where('hidden_by_admin', false)
            ->whereHas('workshop', fn ($q) => $q->active())
            ->when(isset($filters['category']), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $filters['category'])))
            ->when(isset($filters['workshop']), fn ($q) => $q->whereHas('workshop', fn ($w) => $w->where('slug', $filters['workshop'])))
            ->when(isset($filters['q']), fn ($q) => $q->where('name', 'like', '%'.$filters['q'].'%'))
            ->latest('id')->paginate(24, ['*'], 'page', $filters['page'] ?? 1);

        return response()->json(['data' => $products->getCollection()->map(fn (Product $product) => [
            'slug' => $product->slug, 'name' => $product->name, 'price' => $product->price, 'unit' => $product->unit,
            'category' => $product->category?->name, 'workshop' => $product->workshop?->name,
            'thumb' => $product->images->first()?->path_thumb,
        ])->values(), 'meta' => ['current_page' => $products->currentPage(), 'last_page' => $products->lastPage(), 'total' => $products->total()]]);
    }
}
