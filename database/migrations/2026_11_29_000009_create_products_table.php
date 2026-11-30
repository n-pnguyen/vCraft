<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Sản phẩm (docs/03 mục 7.2, A02, T02, T09)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained();
            $table->foreignId('category_id')->constrained();
            $table->foreignId('production_lot_id')->constrained();   // bắt buộc (A02); cùng lô cùng QR (T02)
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->text('description');
            $table->decimal('price', 12, 0);                  // VNĐ, ≥ 0
            $table->string('unit', 20)->default('chiếc');
            $table->string('dimensions', 100)->nullable();
            $table->string('glaze', 100)->nullable();
            $table->boolean('is_unique')->default(false);             // độc bản (G05)
            $table->unsignedInteger('stock')->default(1);
            $table->enum('status', ['published', 'hidden'])->default('published');
            $table->boolean('hidden_by_admin')->default(false);
            $table->unsignedInteger('view_count')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index('workshop_id');
            $table->fullText(['name', 'description']);                // tìm kiếm
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
