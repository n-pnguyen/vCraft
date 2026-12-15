<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Models\Workshop;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_six_published_stories_for_the_correct_workshops_without_duplicates(): void
    {
        foreach (['lo-gom-co-ba-xoan', 'xuong-gom-ong-ly'] as $slug) {
            $user = User::factory()->create(['role' => User::ROLE_ARTISAN, 'status' => User::STATUS_ACTIVE]);
            Workshop::create(['user_id' => $user->id, 'name' => $slug, 'slug' => $slug,
                'owner_name' => 'Chủ hộ', 'style' => 'traditional', 'short_intro' => 'Giới thiệu',
                'family_history' => 'Câu chuyện', 'address' => 'Bát Tràng', 'approved_at' => now()]);
        }

        $this->seed(PostSeeder::class);
        $this->seed(PostSeeder::class);
        $this->assertDatabaseCount('posts', 6);
        foreach (['lo-gom-co-ba-xoan', 'xuong-gom-ong-ly'] as $slug) {
            $this->assertSame(3, Post::whereHas('workshop', fn ($query) => $query->where('slug', $slug))->count());
        }
        foreach (['giu-net-rieng-trong-tung-chiec-binh', 'mot-lo-qua-tang-co-the-truy-xuat'] as $slug) {
            $story = Post::where('slug', $slug)->firstOrFail();
            $this->assertNotNull($story->published_at);
            $this->assertStringContainsString('hư cấu', $story->body);
        }
        $post = Post::where('slug', 'net-lam-khong-lap-lai')->firstOrFail();
        $this->assertNotNull($post->published_at);
        $this->assertStringContainsString('BT-2026-0001', $post->body);
        $this->assertStringContainsString('hư cấu', $post->body);
        $this->withoutVite()->get(route('posts.show', $post))->assertOk()->assertSee('Nét lam không lặp lại');
    }
}
