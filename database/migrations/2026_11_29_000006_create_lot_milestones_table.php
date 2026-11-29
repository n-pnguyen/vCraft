<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mốc thời gian của lô (docs/03 mục 7.2, T01)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lot_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_lot_id')->constrained()->cascadeOnDelete();
            $table->enum('stage', [
                'chon_dat', 'nhao_dat', 'tao_hinh', 'phoi_say', 've_hoa_van',
                'trang_men', 'nung', 'hoan_thien', 'khac',
            ]);
            $table->string('title', 150);
            $table->date('happened_on');      // không sớm hơn mốc trước, không sau hôm nay
            $table->text('description');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lot_milestones');
    }
};
