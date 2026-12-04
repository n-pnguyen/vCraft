<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreImagesRequest;
use App\Models\Image;
use App\Models\LotMilestone;
use App\Models\MaterialBatch;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductionLot;
use App\Models\Workshop;
use App\Services\ImageProcessor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageUploadController extends Controller
{
    /** @var array<string, array{model: class-string<Model>, folder: string}> */
    private const OWNER_CONFIG = [
        'product' => ['model' => Product::class, 'folder' => 'products'],
        'production_lot' => ['model' => ProductionLot::class, 'folder' => 'production-lots'],
        'lot_milestone' => ['model' => LotMilestone::class, 'folder' => 'lot-milestones'],
        'material_batch' => ['model' => MaterialBatch::class, 'folder' => 'material-batches'],
        'post' => ['model' => Post::class, 'folder' => 'posts'],
        'workshop' => ['model' => Workshop::class, 'folder' => 'workshops'],
    ];

    public function store(StoreImagesRequest $request, ImageProcessor $processor): JsonResponse
    {
        $data = $request->validated();
        $workshop = $request->user()->workshop()->firstOrFail();
        $owner = $this->resolveOwner($data['owner_type'], (int) $data['owner_id'], $workshop->id);
        $folder = self::OWNER_CONFIG[$data['owner_type']]['folder'];
        $images = [];

        try {
            foreach ($request->file('images', []) as $file) {
                $image = $processor->store($file, $owner, $folder);
                $images[] = $this->responseData($image);
            }
        } catch (RuntimeException) {
            $this->deleteStoredImages($images);

            return response()->json([
                'message' => 'Không thể xử lý một hoặc nhiều ảnh. Vui lòng kiểm tra tệp và thử lại.',
            ], 422);
        }

        return response()->json(['data' => $images], 201);
    }

    private function resolveOwner(string $type, int $id, int $workshopId): Model
    {
        $modelClass = self::OWNER_CONFIG[$type]['model'];
        $owner = $modelClass::query()->findOrFail($id);

        $belongsToWorkshop = match (true) {
            $owner instanceof Workshop => $owner->id === $workshopId,
            $owner instanceof LotMilestone => $owner->productionLot()
                ->where('workshop_id', $workshopId)
                ->exists(),
            default => (int) $owner->getAttribute('workshop_id') === $workshopId,
        };

        abort_unless($belongsToWorkshop, 403, 'Bạn không có quyền tải ảnh cho dữ liệu này.');

        return $owner;
    }

    /** @return array<string, int|string> */
    private function responseData(Image $image): array
    {
        return [
            'id' => $image->id,
            'thumb' => Storage::disk('public')->url($image->path_thumb),
            'medium' => Storage::disk('public')->url($image->path_medium),
            'large' => Storage::disk('public')->url($image->path_large),
            'width' => $image->width,
            'height' => $image->height,
            'size_kb' => $image->size_kb,
            'alt' => $image->alt,
            'sort_order' => $image->sort_order,
        ];
    }

    /** @param array<int, array<string, int|string>> $images */
    private function deleteStoredImages(array $images): void
    {
        foreach ($images as $storedImage) {
            $image = Image::query()->find($storedImage['id']);

            if ($image !== null) {
                Storage::disk('public')->delete([
                    $image->path_thumb,
                    $image->path_medium,
                    $image->path_large,
                ]);
                $image->delete();
            }
        }
    }
}
