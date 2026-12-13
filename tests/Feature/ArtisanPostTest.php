<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Post;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtisanPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_can_create_publish_update_and_show_story(): void
    {
        [$user, $workshop] = $this->artisanWorkshop('ba-xoan');

        $this->actingAs($user)->post(route('artisan.posts.store'), [
            'title' => 'Chuyện men lam',
            'excerpt' => 'Câu chuyện về một mẻ men.',
            'body' => '<script>alert("x")</script> Ba đời giữ nghề.',
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();
        $this->assertNull($post->published_at);
        $this->assertSame('chuyen-men-lam', $post->slug);

        $this->actingAs($user)->put(route('artisan.posts.update', $post), [
            'title' => 'Chuyện men lam Bát Tràng',
            'excerpt' => 'Câu chuyện đã cập nhật.',
            'body' => '<script>alert("x")</script> Nội dung đã cập nhật.',
            'is_published' => '1',
        ])->assertRedirect(route('artisan.posts.edit', $post));

        $post->refresh();
        $this->assertNotNull($post->published_at);
        $this->assertSame('chuyen-men-lam-bat-trang', $post->slug);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Chuyện men lam Bát Tràng')
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert', false);

        $this->get(route('workshops.show', $workshop))
            ->assertOk()
            ->assertSee('Chuyện men lam Bát Tràng');
    }

    public function test_draft_or_inactive_workshop_story_returns_404(): void
    {
        [$user, $workshop] = $this->artisanWorkshop('ong-ly');
        $draft = $workshop->posts()->create($this->postData('Bản nháp', null));

        $this->get(route('posts.show', $draft))->assertNotFound();

        $published = $workshop->posts()->create($this->postData('Bài công khai', now()));
        $workshop->update(['approved_at' => null]);
        $this->get(route('posts.show', $published))->assertNotFound();

        $workshop->update(['approved_at' => now()]);
        $user->update(['status' => User::STATUS_LOCKED]);

        $this->get(route('posts.show', $published))->assertNotFound();
    }

    public function test_artisan_cannot_manage_another_workshops_post(): void
    {
        [$firstUser] = $this->artisanWorkshop('mot');
        [, $secondWorkshop] = $this->artisanWorkshop('hai');
        $post = $secondWorkshop->posts()->create($this->postData('Bài của hộ hai', null));

        $this->actingAs($firstUser)->get(route('artisan.posts.edit', $post))->assertForbidden();
        $this->actingAs($firstUser)->put(route('artisan.posts.update', $post), [
            'title' => 'Chiếm quyền', 'body' => 'Không được phép',
        ])->assertForbidden();
        $this->actingAs($firstUser)->delete(route('artisan.posts.destroy', $post))->assertForbidden();
    }

    public function test_deleting_post_removes_images_and_files_through_image_service(): void
    {
        Storage::fake('public');
        [$user, $workshop] = $this->artisanWorkshop('co-anh');
        $post = $workshop->posts()->create($this->postData('Bài có ảnh', now()));

        $this->actingAs($user)->postJson(route('ajax.images.store'), [
            'owner_type' => 'post',
            'owner_id' => $post->id,
            'images' => [UploadedFile::fake()->image('bai-viet.jpg', 1600, 1000)],
        ])->assertCreated();

        $image = Image::query()->firstOrFail();
        Storage::disk('public')->assertExists($image->path_thumb);

        $this->actingAs($user)
            ->delete(route('artisan.posts.destroy', $post))
            ->assertRedirect(route('artisan.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing([
            $image->path_thumb,
            $image->path_medium,
            $image->path_large,
        ]);
    }

    /** @return array{User, Workshop} */
    private function artisanWorkshop(string $suffix): array
    {
        $user = User::factory()->create([
            'email' => "post-{$suffix}@vcraft.test",
            'role' => User::ROLE_ARTISAN,
            'status' => User::STATUS_ACTIVE,
        ]);
        $workshop = Workshop::query()->create([
            'user_id' => $user->id,
            'name' => "Xưởng {$suffix}",
            'slug' => "xuong-{$suffix}",
            'owner_name' => "Nghệ nhân {$suffix}",
            'style' => 'traditional',
            'short_intro' => 'Giới thiệu xưởng.',
            'family_history' => 'Lịch sử gia đình.',
            'address' => 'Bát Tràng, Hà Nội',
            'latitude' => 20.9769,
            'longitude' => 105.9134,
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        return [$user, $workshop];
    }

    /** @return array<string, mixed> */
    private function postData(string $title, $publishedAt): array
    {
        return [
            'title' => $title,
            'slug' => str($title)->slug(),
            'excerpt' => 'Tóm tắt bài viết.',
            'body' => 'Nội dung câu chuyện.',
            'published_at' => $publishedAt,
        ];
    }
}
