<?php

namespace App\Services;

use App\Models\QuizQuestion;
use Illuminate\Database\Eloquent\Collection;

class QuizService
{
    public function questions(int $limit): Collection
    {
        return QuizQuestion::where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->limit($limit)
            ->get(['id', 'question', 'options', 'hints']);
    }

    public function answer(QuizQuestion $question, ?int $index): array
    {
        abort_unless($question->is_active, 404);

        return [
            'correct' => $question->correct_index === $index,
            'correct_index' => $question->correct_index,
            'explanation' => $question->explanation,
            'source_url' => $question->source_url,
        ];
    }
}
