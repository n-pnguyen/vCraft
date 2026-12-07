<?php

namespace Database\Seeders;

use App\Models\Workshop;
use App\Services\ImageProcessor;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

// Ảnh mẫu cho hộ sản xuất theo D21 (docs/09): đọc manifest.json, mọi ảnh đi qua ImageService (T08)
// Gọi ngay sau WorkshopSeeder. Dòng owner khác "workshop" (lot_milestone, product) để S3-5 xử lý
class WorkshopImageSeeder extends Seeder
{
    // Thư mục ảnh nguồn; test có thể đổi sang thư mục tạm
    public string $sourceDir;

    public function __construct()
    {
        $this->sourceDir = database_path('seeders/images');
    }

    public function run(ImageProcessor $images): void
    {
        Storage::disk('public')->deleteDirectory('uploads/workshops');

        $rows = $this->workshopRows();
        $workshops = $this->validate($rows);

        // GT 6.2.6: nhóm theo slug hộ, lưu theo thứ tự sort để sort_order = 0 là ảnh đại diện
        foreach ($rows->groupBy('key') as $slug => $group) {
            $workshop = $workshops[$slug];

            foreach ($group->sortBy('sort') as $row) {
                $path = $this->sourceDir.DIRECTORY_SEPARATOR.$row['file'];
                $upload = new UploadedFile($path, $row['file'], 'image/jpeg', null, true);

                $image = $images->store($upload, $workshop, 'workshops');
                $image->update(['alt' => $row['alt']]);
            }

            $this->command?->info("  {$slug}: {$group->count()} ảnh");
        }
    }

    /** @return Collection<int, array<string, mixed>> */
    private function workshopRows(): Collection
    {
        $manifestPath = $this->sourceDir.DIRECTORY_SEPARATOR.'manifest.json';

        if (! is_file($manifestPath)) {
            throw new RuntimeException("Không tìm thấy manifest ảnh: {$manifestPath}");
        }

        $data = json_decode((string) file_get_contents($manifestPath), true);

        if (! is_array($data)) {
            throw new RuntimeException('manifest.json không phải JSON hợp lệ: '.json_last_error_msg());
        }

        return collect($data)->filter(fn ($row) => is_array($row) && ($row['owner'] ?? null) === 'workshop')->values();
    }

    // Kiểm tra toàn bộ manifest trước khi lưu ảnh nào, tránh seed dở dang
    /** @return array<string, Workshop> */
    private function validate(Collection $rows): array
    {
        $workshops = Workshop::whereIn('slug', $rows->pluck('key')->unique())->get()->keyBy('slug')->all();
        $seenSorts = [];

        foreach ($rows as $row) {
            $file = (string) ($row['file'] ?? '');
            $slug = (string) ($row['key'] ?? '');

            foreach (['file', 'key', 'sort', 'alt'] as $field) {
                if (! isset($row[$field]) || $row[$field] === '') {
                    throw new RuntimeException("Dòng manifest của tệp \"{$file}\" thiếu trường \"{$field}\".");
                }
            }

            if (basename($file) !== $file || ! is_file($this->sourceDir.DIRECTORY_SEPARATOR.$file)) {
                throw new RuntimeException("Không tìm thấy tệp ảnh \"{$file}\" trong database/seeders/images.");
            }

            if (! isset($workshops[$slug])) {
                throw new RuntimeException("Tệp \"{$file}\": không có hộ nào có slug \"{$slug}\".");
            }

            if ($workshops[$slug]->approved_at === null) {
                throw new RuntimeException("Tệp \"{$file}\": hộ \"{$slug}\" chưa được duyệt.");
            }

            $sortKey = $slug.'#'.$row['sort'];

            if (isset($seenSorts[$sortKey])) {
                throw new RuntimeException("Tệp \"{$file}\" trùng sort {$row['sort']} với \"{$seenSorts[$sortKey]}\" của hộ \"{$slug}\".");
            }

            $seenSorts[$sortKey] = $file;
        }

        return $workshops;
    }
}
