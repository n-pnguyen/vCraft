<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\PublicNewsService;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(PublicNewsService $service): View
    {
        return view('public.news.index', ['items' => $service->published()->paginate(24)]);
    }

    public function show(News $news, PublicNewsService $service): View
    {
        return view('public.news.show', ['item' => $service->published()->findOrFail($news->id)]);
    }
}
