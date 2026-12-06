<?php

namespace App\Services;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

// GT 6.2.8: giao diện chung để mọi ảnh upload đều đi qua cùng một bộ xử lý.
interface ImageProcessor
{
    public function store(UploadedFile $file, Model $owner, string $folder): Image;

    public function delete(Image $image): void;
}
