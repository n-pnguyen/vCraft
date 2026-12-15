<?php

namespace Tests\Feature\Public;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_news_is_visible(): void
    {
        $this->withoutVite();
        $author = User::factory()->create(['role' => 'admin']);
        foreach (['published' => now(), 'draft' => null, 'scheduled' => now()->addDay()] as $slug => $date) {
            News::create(['author_id' => $author->id, 'category' => 'chinh_sach', 'title' => 'Tin '.$slug,
                'slug' => $slug, 'published_at' => $date, 'body' => 'Nội dung tin']);
            $this->get(route('news.show', $slug))->assertStatus($slug === 'published' ? 200 : 404);
        }
        foreach (['news.index', 'home'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('Tin published')
                ->assertDontSee('Tin draft')->assertDontSee('Tin scheduled');
        }
    }
}
