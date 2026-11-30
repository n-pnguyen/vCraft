<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();             // dùng đăng nhập
            $table->string('phone', 20)->nullable();
            $table->string('password');                         // bcrypt, Hash::make (GT 8.2.4)
            $table->enum('role', ['admin', 'artisan', 'buyer'])->default('buyer');
            $table->enum('status', ['pending', 'active', 'locked', 'rejected'])->default('active'); // artisan đăng ký = pending
            $table->unsignedTinyInteger('failed_logins')->default(0); // ≥ 5 lần thì khóa 15 phút
            $table->dateTime('locked_until')->nullable();
            $table->rememberToken();                            // cookie "Ghi nhớ đăng nhập"
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
