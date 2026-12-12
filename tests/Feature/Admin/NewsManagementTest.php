<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// S2-4 (C02, C03): Admin CRUD tin tức + ảnh bìa qua ImageService (TC25, D26)
class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => News::CATEGORY_LICH_CAT_DIEN,
            'title' => 'Lịch cắt điện thôn 3 ngày 15/12',
            'summary' => 'Các lò gas cần sắp xếp lịch nung.',
            'body' => 'Điện lực Gia Lâm thông báo cắt điện từ 8:00 đến 17:00.',
            'is_published' => '1',
        ], $overrides);
    }

    private function news(User $author, array $overrides = []): News
    {
        return News::create(array_merge([
            'author_id' => $author->id,
            'category' => News::CATEGORY_CHINH_SACH,
            'title' => 'Chính sách hỗ trợ lò gas',
            'slug' => 'chinh-sach-ho-tro-lo-gas',
            'body' => 'Nội dung',
        ], $overrides));
    }

    public function test_non_admin_gets_403(): void
    {
        $buyer = User::factory()->create(['role' => User::ROLE_BUYER, 'status' => User::STATUS_ACTIVE]);

        $this->actingAs($buyer)->get(route('admin.news.index'))->assertForbidden();
        $this->actingAs($buyer)->post(route('admin.news.store'), $this->payload())->assertForbidden();
        $this->assertDatabaseCount('news', 0);
    }

    public function test_admin_creates_published_news_with_cover_resized(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.news.store'), $this->payload([
                'cover' => UploadedFile::fake()->image('anh-goc.jpg', 2000, 2000),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $news = News::with('images')->sole();
        $this->assertSame($admin->id, $news->author_id);
        $this->assertSame('lich-cat-dien-thon-3-ngay-1512', $news->slug);
        $this->assertNotNull($news->published_at);
        $this->assertFalse($news->is_featured);

        // T08: 3 cỡ, không giữ ảnh gốc
        $this->assertCount(1, $news->images);
        $this->assertSame($news->title, $news->images[0]->alt);
        $this->assertCount(3, Storage::disk('public')->allFiles("uploads/news/{$news->id}"));
    }

    public function test_draft_has_null_published_at_and_duplicate_title_gets_new_slug(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.news.store'), $this->payload(['is_published' => '0']));
        $this->actingAs($admin)->post(route('admin.news.store'), $this->payload(['is_published' => '0']));

        $this->assertSame(
            ['lich-cat-dien-thon-3-ngay-1512', 'lich-cat-dien-thon-3-ngay-1512-2'],
            News::orderBy('id')->pluck('slug')->all(),
        );
        $this->assertSame(0, News::whereNotNull('published_at')->count());
    }

    public function test_only_xuc_tien_can_be_featured(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.news.store'), $this->payload(['is_featured' => '1']));
        $this->actingAs($admin)->post(route('admin.news.store'), $this->payload([
            'category' => News::CATEGORY_XUC_TIEN,
            'title' => 'Hội chợ gốm Bát Tràng 2026',
            'is_featured' => '1',
        ]));

        $this->assertFalse(News::where('category', News::CATEGORY_LICH_CAT_DIEN)->sole()->is_featured);
        $this->assertTrue(News::where('category', News::CATEGORY_XUC_TIEN)->sole()->is_featured);
    }

    public function test_validation_errors_are_vietnamese(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.news.store'), $this->payload([
                'category' => 'khong-co',
                'title' => '',
                'cover' => UploadedFile::fake()->create('tai-lieu.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors([
                'category' => 'Chuyên mục không hợp lệ.',
                'title' => 'Vui lòng nhập tiêu đề.',
                'cover' => 'Ảnh bìa phải là tệp ảnh.',
            ]);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_update_keeps_publish_time_and_replaces_cover(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.news.store'), $this->payload([
            'cover' => UploadedFile::fake()->image('cu.jpg', 800, 600),
        ]));
        $news = News::sole();
        $news->forceFill(['published_at' => now()->subDay()])->save();
        $publishedAt = $news->published_at->toDateTimeString();
        $oldPath = $news->images()->value('path_large');

        $this->actingAs($admin)
            ->put(route('admin.news.update', $news), $this->payload([
                'title' => 'Lịch cắt điện đã đổi sang 16/12',
                'cover' => UploadedFile::fake()->image('moi.jpg', 800, 600),
            ]))
            ->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame('lich-cat-dien-da-doi-sang-1612', $news->slug);
        $this->assertSame($publishedAt, $news->published_at->toDateTimeString());
        $this->assertSame(1, $news->images()->count());
        Storage::disk('public')->assertMissing($oldPath);
        $this->assertCount(3, Storage::disk('public')->allFiles("uploads/news/{$news->id}"));
    }

    public function test_unpublish_sets_published_at_null(): void
    {
        $admin = $this->admin();
        $news = $this->news($admin, ['published_at' => now()]);

        $this->actingAs($admin)->put(route('admin.news.update', $news), $this->payload([
            'title' => $news->title,
            'is_published' => '0',
        ]));

        $this->assertNull($news->fresh()->published_at);
        $this->assertSame('chinh-sach-ho-tro-lo-gas', $news->fresh()->slug);   // không đổi tên thì giữ slug
    }

    public function test_admin_deletes_news_and_its_cover(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.news.store'), $this->payload([
            'cover' => UploadedFile::fake()->image('bia.jpg', 800, 600),
        ]));
        $news = News::sole();

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseCount('news', 0);
        $this->assertDatabaseCount('images', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('uploads/news'));
    }

    public function test_index_filters_by_category_and_status(): void
    {
        $admin = $this->admin();
        $this->news($admin, ['title' => 'Tin chính sách đã đăng', 'slug' => 'a', 'published_at' => now()]);
        $this->news($admin, ['title' => 'Tin giá đất nháp', 'slug' => 'b', 'category' => News::CATEGORY_GIA_NGUYEN_LIEU]);

        $this->actingAs($admin)
            ->get(route('admin.news.index', ['trang-thai' => 'nhap']))
            ->assertOk()
            ->assertSee('Tin giá đất nháp')
            ->assertDontSee('Tin chính sách đã đăng');

        $this->actingAs($admin)
            ->get(route('admin.news.index', ['chuyen-muc' => News::CATEGORY_CHINH_SACH]))
            ->assertSee('Tin chính sách đã đăng')
            ->assertDontSee('Tin giá đất nháp');
    }

    public function test_create_and_edit_pages_render(): void
    {
        $admin = $this->admin();
        $news = $this->news($admin);

        $this->actingAs($admin)->get(route('admin.news.create'))->assertOk()->assertSee('Tạo tin tức');
        $this->actingAs($admin)->get(route('admin.news.edit', $news))->assertOk()->assertSee($news->title);
    }
}
