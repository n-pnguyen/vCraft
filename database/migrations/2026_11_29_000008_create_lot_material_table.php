<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bảng nối N–N lô sản xuất ↔ lô nguyên liệu, khóa chính kép (docs/03 mục 7.2)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lot_material', function (Blueprint $table) {
            $table->foreignId('production_lot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_batch_id')->constrained()->cascadeOnDelete();
            $table->primary(['production_lot_id', 'material_batch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lot_material');
    }
};
