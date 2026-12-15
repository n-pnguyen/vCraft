<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(\App\Services\PublicNewsService $news): View
    {
        return view('public.home', ['headlines' => $news->published()->limit(3)->get()]);
    }
}
