<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Database\Seeders\NewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_twelve_demo_news_across_four_categories_without_duplicates(): void
    {
        $admin = User::factory()->create(['email' => 'admin@vcraft.test', 'role' => User::ROLE_ADMIN]);
        $this->seed(NewsSeeder::class);
        $this->seed(NewsSeeder::class);

        $this->assertDatabaseCount('news', 12);
        foreach (array_keys(News::CATEGORY_LABELS) as $category) {
            $this->assertSame(3, News::where('category', $category)->count());
        }
        $this->assertSame(0, News::where('author_id', '!=', $admin->id)->count());
        $this->assertSame(0, News::whereNull('published_at')->count());
        $this->assertSame(0, News::where('is_featured', true)->where('category', '!=', News::CATEGORY_XUC_TIEN)->count());
        $this->assertSame(3, News::where('is_featured', true)->count());
        $this->assertSame(12, News::where('title', 'like', 'Dữ liệu demo:%')->count());
    }
}
