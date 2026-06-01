<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // tên người (danh từ riêng, không dịch)
            $table->json('position')->nullable(); // chức vụ (dịch)
            $table->string('company')->nullable();
            $table->json('content');              // nội dung đánh giá (dịch)
            $table->string('avatar')->nullable();
            $table->unsignedTinyInteger('rating')->nullable(); // 1..5 (tuỳ chọn)
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
