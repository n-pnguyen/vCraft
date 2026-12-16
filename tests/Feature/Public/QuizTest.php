<?php

namespace Tests\Feature\Public;

use App\Models\QuizQuestion;
use Database\Seeders\QuizQuestionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_explore_and_answer_without_receiving_the_key_first(): void
    {
        $this->seed(QuizQuestionSeeder::class);
        $this->withoutVite()->get('/kham-pha')->assertOk()->assertSee('mascot-root');
        $list = $this->getJson('/api/v1/quiz?limit=2')->assertOk()->assertJsonCount(2, 'data');
        $row = $list->json('data.0');
        $this->assertSame(['id', 'question', 'options', 'hints'], array_keys($row));
        $question = QuizQuestion::findOrFail($row['id']);
        $url = route('api.v1.quiz.answer', $question);
        $this->postJson($url, ['answer_index' => $question->correct_index])->assertOk()->assertJsonPath('correct', true);
        $this->postJson($url, ['answer_index' => ($question->correct_index + 1) % 4])
            ->assertOk()->assertJsonPath('correct', false)->assertJsonPath('explanation', $question->explanation);
        $this->postJson($url, ['answer_index' => 4])->assertUnprocessable();
        $this->postJson($url, ['answer_index' => null])->assertOk()->assertJsonPath('correct', false)
            ->assertJsonPath('correct_index', $question->correct_index);
        $this->postJson($url, [])->assertUnprocessable();
        $question->update(['is_active' => false]);
        $this->getJson('/api/v1/quiz')->assertJsonMissing(['id' => $question->id]);
        $this->postJson($url, ['answer_index' => 0])->assertNotFound();
    }
}
