<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\WorkshopMapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkshopMapController extends Controller
{
    public function index(Request $request, WorkshopMapService $service): JsonResponse
    {
        return response()->json(['data' => $service->workshops($request->boolean('open'))]);
    }
}
