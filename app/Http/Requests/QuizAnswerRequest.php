<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizAnswerRequest extends FormRequest
{
    public function rules(): array
    {
        return ['answer_index' => ['present', 'nullable', 'integer', 'between:0,3']];
    }

    public function messages(): array
    {
        return ['answer_index.*' => 'Vui lòng chọn một trong bốn đáp án.'];
    }
}
