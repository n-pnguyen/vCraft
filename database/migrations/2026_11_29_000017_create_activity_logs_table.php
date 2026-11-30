<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nhật ký hoạt động (docs/03 mục 7.4, C06, GT 8.2.3); chỉ có created_at
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 50);            // login_success, login_failed, forbidden_access, ...
            $table->nullableMorphs('subject');       // subject_type, subject_id
            $table->string('ip', 45);
            $table->string('user_agent', 255);
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
