<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\SearchRequest;
use App\Services\SearchService;

class SearchController extends Controller
{
    public function index(SearchRequest $request, SearchService $service)
    {
        $term = trim((string) $request->validated('q'));
        $type = $request->validated('loai') ?? 'san-pham';
        $results = $term === '' ? null : $service->query($term, $type)->paginate(24)->withQueryString();
        return view('public.search', compact('term', 'type', 'results'));
    }

    public function suggest(SearchRequest $request, SearchService $service)
    {
        return response()->json(['data' => $service->suggestions(trim((string) $request->validated('q')), $request->validated('loai'))]);
    }
}
