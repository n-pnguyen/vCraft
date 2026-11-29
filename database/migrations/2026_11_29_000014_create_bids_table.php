<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Chào giá (docs/03 mục 7.3, A03, G06, T04)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained();
            $table->foreignId('workshop_id')->constrained();
            $table->decimal('unit_price', 12, 0);            // > 0
            $table->unsignedInteger('quantity_offered');             // 1 ≤ x ≤ quantity của yêu cầu
            $table->decimal('total_price', 14, 0);           // = unit_price × quantity_offered, tính ở server
            $table->date('delivery_date');
            $table->text('note');                                    // A03
            $table->enum('status', ['submitted', 'withdrawn', 'accepted', 'rejected'])->default('submitted');
            $table->unsignedInteger('allocated_quantity')->nullable();
            $table->foreignId('production_lot_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('confirmed_at')->nullable();
            $table->timestamps();

            $table->unique(['quote_request_id', 'workshop_id']);     // mỗi hộ 1 chào giá/yêu cầu
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
