<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Chứng nhận của hộ (docs/03 mục 7.1, A01)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('issuer', 200)->nullable();
            $table->date('issued_on')->nullable();
            $table->string('file_path', 255);   // PDF hoặc ảnh, ≤ 5 MB
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
