<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tin tức của Ban quản lý (docs/03 mục 7.4, C02, C03)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users');
            $table->enum('category', ['gia_nguyen_lieu', 'lich_cat_dien', 'chinh_sach', 'xuc_tien']);
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('summary', 300)->nullable();
            $table->text('body');
            $table->boolean('is_featured')->default(false);
            $table->dateTime('published_at')->nullable();              // null = bản nháp
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
