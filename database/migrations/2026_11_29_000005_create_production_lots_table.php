<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lô sản phẩm (docs/03 mục 7.2, A05, T02)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained();
            $table->string('code', 20)->unique();             // BT-2026-0001
            $table->string('name', 150);
            $table->text('story');                            // A05
            $table->unsignedInteger('quantity');
            $table->date('started_on');
            $table->date('finished_on')->nullable();          // null khi đang làm
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');
            $table->boolean('is_public')->default(false);     // chỉ bật khi đủ điều kiện C04
            $table->char('qr_token', 10)->unique();           // Str::random(10)
            $table->boolean('hidden_by_admin')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_lots');
    }
};
