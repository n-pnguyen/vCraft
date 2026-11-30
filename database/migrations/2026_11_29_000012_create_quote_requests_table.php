<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Yêu cầu báo giá (docs/03 mục 7.3, B03, B04, T03)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();                  // YC-2026-0001
            $table->foreignId('buyer_id')->constrained('users');
            $table->enum('type', ['open', 'direct']);              // B03 / B04
            $table->foreignId('target_workshop_id')->nullable()->constrained('workshops')->nullOnDelete(); // bắt buộc khi direct
            $table->foreignId('category_id')->constrained();
            $table->string('title', 200);
            $table->text('description');
            $table->unsignedInteger('quantity');                   // ≥ 1
            $table->string('unit', 20);
            $table->decimal('budget_per_unit', 12, 0)->nullable();
            $table->date('needed_by');                             // sau hôm nay
            $table->dateTime('bidding_deadline');                  // trước needed_by
            $table->text('delivery_address');                      // cast encrypted (GT 8.2.4)
            $table->text('contact_phone');                         // cast encrypted (GT 8.2.4)
            $table->enum('status', [
                'draft', 'sent', 'bidding', 'accepted', 'in_production', 'delivered', 'cancelled',
            ])->default('draft');                                  // chỉ đổi qua QuoteStateMachine
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('production_started_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancel_reason', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
