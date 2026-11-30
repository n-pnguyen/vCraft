<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bảng nối N–N yêu cầu báo giá ↔ hộ được mời (docs/03 mục 7.3, C05)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete(); // null = hệ thống tự mời
            $table->dateTime('seen_at')->nullable();
            $table->timestamps();

            $table->unique(['quote_request_id', 'workshop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_invitations');
    }
};
