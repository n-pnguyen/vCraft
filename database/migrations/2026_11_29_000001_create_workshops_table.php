<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Hồ sơ xưởng; 1 user artisan ↔ 1 workshop (docs/03 mục 7.1)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained();   // quan hệ 1–1
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('owner_name', 100);
            $table->enum('style', ['traditional', 'modern', 'mixed']); // B12
            $table->string('short_intro', 300);                      // popup bản đồ
            $table->text('family_history');                          // A01
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->unsignedTinyInteger('generations')->nullable();
            $table->string('address', 255);
            $table->decimal('latitude', 10, 7)->nullable();          // bắt buộc khi duyệt (A07, T05)
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_open_for_visit')->default(false);    // B02
            $table->string('opening_hours', 100)->nullable();
            $table->text('experience_info')->nullable();
            $table->string('video_url', 255)->nullable();
            $table->string('membership_proof_path', 255)->nullable(); // C01; null khi Admin tạo thẳng tài khoản
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('approved_at')->nullable();
            $table->string('reject_reason', 255)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
