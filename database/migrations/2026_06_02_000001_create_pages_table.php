<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            // Các cột dịch (VI/EN) lưu dạng JSON bởi spatie/laravel-translatable
            $table->json('title');
            $table->json('excerpt')->nullable();
            $table->json('content')->nullable();
            // Tên section/template Blade dùng để render (mặc định trang nội dung thường)
            $table->string('template')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
