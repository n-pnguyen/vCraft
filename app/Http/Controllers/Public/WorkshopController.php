<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use App\Services\WorkshopDirectoryService;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(WorkshopDirectoryService $service): View
    {
        return view('public.workshops.index', ['workshops' => $service->paginate()]);
    }

    public function show(Workshop $workshop, WorkshopDirectoryService $service): View
    {
        return view('public.workshops.show', ['workshop' => $service->findVisible($workshop->id)]);
    }
}
