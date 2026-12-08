<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class PostService
{
    public function __construct(private readonly ImageProcessor $images) {}

    /** @param array<string, mixed> $data */
    public function create(Workshop $workshop, array $data): Post
    {
        $data = $this->fields($data);
        $data['workshop_id'] = $workshop->id;
        $data['slug'] = $this->uniqueSlug($data['title']);

        return Post::query()->create($data);
    }

    /** @param array<string, mixed> $data */
    public function update(Post $post, array $data): Post
    {
        $data = $this->fields($data, $post);

        if ($data['title'] !== $post->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $post->id);
        }

        $post->update($data);

        return $post->refresh();
    }

    public function delete(Post $post): void
    {
        foreach ($post->images()->get() as $image) {
            $this->images->delete($image);
        }

        $post->delete();
    }

    public function findPublished(Post $post): Post
    {
        return Post::query()
            ->whereKey($post->id)
            ->whereNotNull('published_at')
            ->whereHas('workshop', fn (Builder $query) => $query
                ->whereNotNull('approved_at')
                ->whereHas('user', fn (Builder $userQuery) => $userQuery
                    ->where('status', User::STATUS_ACTIVE)))
            ->with(['workshop', 'images'])
            ->firstOrFail();
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function fields(array $data, ?Post $post = null): array
    {
        $published = (bool) $data['is_published'];

        return [
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'published_at' => $published ? ($post?->published_at ?? now()) : null,
        ];
    }

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base = Str::slug($title) ?: 'cau-chuyen';
        $slug = $base;
        $suffix = 2;

        while (Post::query()
            ->when($exceptId, fn (Builder $query) => $query->whereKeyNot($exceptId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
