<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Dòng thời gian trạng thái yêu cầu báo giá (docs/03 mục 7.3); chỉ có created_at
return new class extends Migration
{
    public function up(): void
    {
        $statuses = ['draft', 'sent', 'bidding', 'accepted', 'in_production', 'delivered', 'cancelled'];

        Schema::create('quote_status_logs', function (Blueprint $table) use ($statuses) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained();
            $table->enum('from_status', $statuses)->nullable();       // null khi tạo nháp
            $table->enum('to_status', $statuses);
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete(); // null = hệ thống
            $table->string('note', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_status_logs');
    }
};
