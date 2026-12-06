<?php

namespace App\Services;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ImageService implements ImageProcessor
{
    private const QUALITY = 80;

    /** @var array<string, int> */
    private const SIZES = [
        'thumb' => 400,
        'medium' => 800,
        'large' => 1600,
    ];

    private ImageManager $manager;

    public function __construct(?ImageManager $manager = null)
    {
        $this->manager = $manager ?? ImageManager::gd();
    }

    public function store(UploadedFile $file, Model $owner, string $folder): Image
    {
        $relation = $this->imageRelation($owner);
        $folder = trim($folder, '/');

        if (! preg_match('/^[a-z0-9_-]+$/', $folder)) {
            throw new InvalidArgumentException('Thư mục lưu ảnh không hợp lệ.');
        }

        $directory = "uploads/{$folder}/{$owner->getKey()}";
        $uuid = (string) Str::uuid();
        $storedPaths = [];

        try {
            $source = $this->manager->read($file->getPathname())->orient();
            $variants = [];

            foreach (self::SIZES as $name => $maxSize) {
                $variant = clone $source;
                $variant->scaleDown(width: $maxSize, height: $maxSize);
                $encoded = $variant->encode(new JpegEncoder(quality: self::QUALITY, strip: true));
                $path = "{$directory}/{$uuid}_{$name}.jpg";

                if (! Storage::disk('public')->put($path, (string) $encoded)) {
                    throw new RuntimeException('Không thể ghi tệp ảnh vào bộ nhớ.');
                }

                $storedPaths[] = $path;
                $variants[$name] = [
                    'path' => $path,
                    'width' => $variant->width(),
                    'height' => $variant->height(),
                    'bytes' => $encoded->size(),
                ];
            }

            $lastSortOrder = $relation->max('sort_order');

            return $relation->create([
                'path_thumb' => $variants['thumb']['path'],
                'path_medium' => $variants['medium']['path'],
                'path_large' => $variants['large']['path'],
                'width' => $variants['large']['width'],
                'height' => $variants['large']['height'],
                'size_kb' => (int) ceil($variants['large']['bytes'] / 1024),
                'alt' => Str::limit(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 200, ''),
                'sort_order' => $lastSortOrder === null ? 0 : ((int) $lastSortOrder + 1),
            ]);
        } catch (Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw new RuntimeException(
                'Không thể xử lý ảnh. Vui lòng kiểm tra tệp và thử lại.',
                previous: $exception,
            );
        }
    }

    public function delete(Image $image): void
    {
        Storage::disk('public')->delete([
            $image->path_thumb,
            $image->path_medium,
            $image->path_large,
        ]);
        $image->delete();
    }

    // Ảnh chứng nhận có cột file_path riêng, vẫn phải được tối ưu qua ImageService (A01, T08).
    public function storeDocumentImage(UploadedFile $file, string $folder, int $ownerId): string
    {
        $folder = trim($folder, '/');

        if (! preg_match('/^[a-z0-9_-]+$/', $folder)) {
            throw new InvalidArgumentException('Thư mục lưu ảnh không hợp lệ.');
        }

        $path = "uploads/{$folder}/{$ownerId}/".Str::uuid().'.jpg';

        try {
            $image = $this->manager->read($file->getPathname())->orient();
            $image->scaleDown(width: self::SIZES['large'], height: self::SIZES['large']);
            $encoded = $image->encode(new JpegEncoder(quality: self::QUALITY, strip: true));

            if (! Storage::disk('public')->put($path, (string) $encoded)) {
                throw new RuntimeException('Không thể ghi ảnh chứng nhận vào bộ nhớ.');
            }

            return $path;
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw new RuntimeException(
                'Không thể xử lý ảnh chứng nhận. Vui lòng kiểm tra tệp và thử lại.',
                previous: $exception,
            );
        }
    }

    private function imageRelation(Model $owner): MorphMany
    {
        if (! $owner->exists || ! method_exists($owner, 'images')) {
            throw new InvalidArgumentException('Đối tượng nhận ảnh không hợp lệ.');
        }

        $relation = $owner->images();

        if (! $relation instanceof MorphMany) {
            throw new InvalidArgumentException('Đối tượng không hỗ trợ quan hệ ảnh đa hình.');
        }

        return $relation;
    }
}
