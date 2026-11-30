<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Ảnh đa hình – một bảng cho mọi loại ảnh (docs/03 mục 7.2, T08)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->morphs('imageable');                       // imageable_type, imageable_id + chỉ mục
            $table->string('path_thumb', 255);                 // 400px
            $table->string('path_medium', 255);                // 800px
            $table->string('path_large', 255);                 // 1600px
            $table->unsignedInteger('width');                  // của bản large
            $table->unsignedInteger('height');
            $table->unsignedInteger('size_kb');
            $table->string('alt', 200);
            $table->unsignedSmallInteger('sort_order')->default(0); // ảnh đầu tiên = ảnh đại diện
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
