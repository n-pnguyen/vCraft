<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreImagesRequest;
use App\Models\Image;
use App\Services\ImageProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageController extends Controller
{
    public function store(StoreImagesRequest $request, ImageProcessor $processor): JsonResponse
    {
        $workshop = $request->user()->workshop()->firstOrFail();
        $images = [];

        try {
            foreach ($request->file('images', []) as $file) {
                $image = $processor->store($file, $workshop, 'workshops');
                $images[] = [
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
        } catch (RuntimeException) {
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

            return response()->json([
                'message' => 'Không thể xử lý một hoặc nhiều ảnh. Vui lòng kiểm tra tệp và thử lại.',
            ], 422);
        }

        return response()->json(['data' => $images], 201);
    }
}
