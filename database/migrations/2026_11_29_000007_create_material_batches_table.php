<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lô nguyên liệu (docs/03 mục 7.2, A06)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained();
            $table->string('code', 20)->unique();             // NL-2026-0001
            $table->enum('material_type', ['dat_set', 'cao_lanh', 'men', 'chat_dot', 'mau_ve', 'khac']);
            $table->string('source_location', 255);           // đất lấy ở đâu
            $table->string('supplier', 150)->nullable();
            $table->date('received_on');
            $table->string('quantity_note', 100)->nullable();
            $table->text('description')->nullable();
            $table->char('qr_token', 10)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_batches');
    }
};
