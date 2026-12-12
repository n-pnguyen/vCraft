<?php

namespace App\Services;

use App\Models\Image;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

// Tin tức cộng đồng của Ban quản lý (C02, C03); ảnh bìa đi qua ImageService (T08)
class NewsService
{
    public function __construct(private ImageProcessor $images) {}

    public function create(User $author, array $data): News
    {
        return DB::transaction(function () use ($author, $data): News {
            $news = new News($this->fields($data));
            $news->author_id = $author->id;
            $news->slug = $this->uniqueSlug($data['title']);
            $news->published_at = ! empty($data['is_published']) ? now() : null;
            $news->save();

            if (($data['cover'] ?? null) instanceof UploadedFile) {
                // Lỗi ảnh → ValidationException → rollback, không để lại tin thiếu ảnh
                $this->storeCover($news, $data['cover']);
            }

            return $news;
        });
    }

    public function update(News $news, array $data): News
    {
        $oldCovers = collect();

        DB::transaction(function () use ($news, $data, &$oldCovers): void {
            if ($news->title !== $data['title']) {
                $news->slug = $this->uniqueSlug($data['title'], $news->id);
            }
            $news->fill($this->fields($data));

            // Bật công bố lần đầu thì ghi thời điểm; đã công bố thì giữ ngày cũ; tắt → null (bản nháp)
            if (empty($data['is_published'])) {
                $news->published_at = null;
            } elseif ($news->published_at === null) {
                $news->published_at = now();
            }
            $news->save();

            if (($data['cover'] ?? null) instanceof UploadedFile) {
                $oldCovers = $news->images()->get();
                $this->storeCover($news, $data['cover']);
            }
        });

        // Xóa tệp ảnh cũ sau khi giao tác đã commit (tệp không rollback được)
        $oldCovers->each(fn (Image $image) => $this->images->delete($image));

        return $news;
    }

    public function delete(News $news): void
    {
        $covers = $news->images()->get();

        DB::transaction(fn () => $news->delete());

        $covers->each(fn (Image $image) => $this->images->delete($image));
    }

    // Chỉ các cột Admin nhập; author_id, slug, published_at do server quyết định
    private function fields(array $data): array
    {
        return [
            'category' => $data['category'],
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'body' => $data['body'],
            // C03 (D26): chỉ tin "Xúc tiến – quảng bá" được nổi bật, chuyên mục khác luôn false
            'is_featured' => $data['category'] === News::CATEGORY_XUC_TIEN && ! empty($data['is_featured']),
        ];
    }

    private function storeCover(News $news, UploadedFile $file): Image
    {
        try {
            $image = $this->images->store($file, $news, 'news');
        } catch (RuntimeException $e) {
            throw ValidationException::withMessages(['cover' => $e->getMessage()]);
        }

        // Alt theo tiêu đề tin thay vì tên tệp
        $image->update(['alt' => Str::limit($news->title, 200, '')]);

        return $image;
    }

    // slug duy nhất từ tiêu đề; trùng thì thêm -2, -3… (giống ProductService)
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title), 200, '') ?: 'tin-tuc';
        $slug = $base;
        $i = 2;

        while (News::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
