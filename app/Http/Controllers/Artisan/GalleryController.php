<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreImagesRequest;
use App\Models\Image;
use App\Services\ImageProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GalleryController extends Controller
{
    public function store(StoreImagesRequest $request, ImageProcessor $processor): JsonResponse
    {
        $workshop = $request->user()->workshop()->firstOrFail();
        $data = $request->validated();

        abort_unless($data['owner_type'] === 'workshop' && (int) $data['owner_id'] === $workshop->id, 403);
        $stored = [];

        try {
            foreach ($request->file('images', []) as $file) {
                $image = $processor->store($file, $workshop, 'workshops');
                $stored[] = [
                    'id' => $image->id,
                    'thumb' => Storage::disk('public')->url($image->path_thumb),
                    'medium' => Storage::disk('public')->url($image->path_medium),
                    'large' => Storage::disk('public')->url($image->path_large),
                    'alt' => $image->alt,
                ];
            }
        } catch (RuntimeException) {
            $this->deleteImages(collect($stored)->pluck('id')->all());

            return response()->json(['message' => 'Không thể xử lý ảnh xưởng. Vui lòng thử lại.'], 422);
        }

        return response()->json(['data' => $stored], 201);
    }

    public function destroy(Request $request, Image $image): RedirectResponse
    {
        $workshop = $request->user()->workshop()->firstOrFail();
        abort_unless($image->imageable_type === $workshop->getMorphClass() && $image->imageable_id === $workshop->id, 403);
        $this->deleteImages([$image->id]);

        return to_route('artisan.profile.edit')->with('success', 'Đã xóa ảnh xưởng.');
    }

    /** @param array<int, int> $ids */
    private function deleteImages(array $ids): void
    {
        Image::query()->whereKey($ids)->get()->each(function (Image $image): void {
            Storage::disk('public')->delete([$image->path_thumb, $image->path_medium, $image->path_large]);
            $image->delete();
        });
    }
}
