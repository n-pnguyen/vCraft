<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bảng nối N–N workshop ↔ category, khóa chính kép (docs/03 mục 7.1, B03)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_workshop', function (Blueprint $table) {
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['workshop_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_workshop');
    }
};
