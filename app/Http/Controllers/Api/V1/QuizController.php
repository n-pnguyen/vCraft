<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuizAnswerRequest;
use App\Models\QuizQuestion;
use App\Services\QuizService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request, QuizService $service): JsonResponse
    {
        $limit = max(1, min(30, $request->integer('limit', 10)));

        return response()->json(['data' => $service->questions($limit)]);
    }

    public function answer(QuizAnswerRequest $request, QuizQuestion $question, QuizService $service): JsonResponse
    {
        return response()->json($service->answer($question, $request->filled('answer_index') ? $request->integer('answer_index') : null));
    }
}
