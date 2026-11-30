<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Câu hỏi widget linh thú (docs/03 mục 7.4, B11)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->json('options');                       // 4 phần tử
            $table->unsignedTinyInteger('correct_index');  // 0–3
            $table->json('hints');                         // tối đa 4 gợi ý
            $table->text('explanation')->nullable();
            $table->string('source_url', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
