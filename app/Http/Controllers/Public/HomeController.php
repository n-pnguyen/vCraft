<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ProductCatalogService;
use App\Services\PublicNewsService;
use App\Services\WorkshopDirectoryService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(PublicNewsService $news, WorkshopDirectoryService $workshops, ProductCatalogService $products): View
    {
        return view('public.home', [
            'headlines' => $news->published()->limit(3)->get(),
            'featuredWorkshops' => $workshops->featured(),
            'featuredProducts' => $products->featured(),
        ]);
    }
}
