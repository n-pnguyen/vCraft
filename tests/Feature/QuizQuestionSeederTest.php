<?php

namespace Tests\Feature;

use App\Models\QuizQuestion;
use Database\Seeders\QuizQuestionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizQuestionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_thirty_valid_questions_without_duplicates_on_repeat(): void
    {
        $this->seed(QuizQuestionSeeder::class);
        $this->seed(QuizQuestionSeeder::class);

        $questions = QuizQuestion::orderBy('sort_order')->get();
        $this->assertCount(30, $questions);
        foreach ($questions as $index => $question) {
            $this->assertCount(4, $question->options);
            $this->assertCount(4, $question->hints);
            $this->assertGreaterThanOrEqual(0, $question->correct_index);
            $this->assertLessThanOrEqual(3, $question->correct_index);
            $this->assertSame($index + 1, $question->sort_order);
            $this->assertTrue($question->is_active);
        }
        $this->assertSame('Làm gốm', $questions[0]->options[$questions[0]->correct_index]);
        $this->assertSame('3', $questions[21]->options[$questions[21]->correct_index]);
        $this->assertNotEmpty($questions[0]->source_url);
        $this->assertNull($questions[20]->source_url);
    }
}
