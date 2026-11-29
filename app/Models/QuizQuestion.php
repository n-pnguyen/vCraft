<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Câu hỏi widget linh thú (docs/03 mục 7.4, B11)
class QuizQuestion extends Model
{
    protected $fillable = [
        'question',
        'options',
        'correct_index',
        'hints',
        'explanation',
        'source_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',       // 4 phần tử
            'correct_index' => 'integer',
            'hints' => 'array',         // tối đa 4 gợi ý
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
