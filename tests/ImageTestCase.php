<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

abstract class ImageTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Migration products có FULLTEXT dành cho MySQL; SQLite test chỉ cần 3 bảng của S1-5.
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'artisan', 'buyer'])->default('buyer');
            $table->enum('status', ['pending', 'active', 'locked', 'rejected'])->default('active');
            $table->unsignedTinyInteger('failed_logins')->default(0);
            $table->dateTime('locked_until')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('owner_name', 100);
            $table->enum('style', ['traditional', 'modern', 'mixed']);
            $table->string('short_intro', 300);
            $table->text('family_history');
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->unsignedTinyInteger('generations')->nullable();
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_open_for_visit')->default(false);
            $table->string('opening_hours', 100)->nullable();
            $table->text('experience_info')->nullable();
            $table->string('video_url')->nullable();
            $table->string('membership_proof_path')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->string('reject_reason')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->morphs('imageable');
            $table->string('path_thumb');
            $table->string('path_medium');
            $table->string('path_large');
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->unsignedInteger('size_kb');
            $table->string('alt', 200);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }
}
