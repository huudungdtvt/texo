<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('name');                 // tên dự án (dịch)
            $table->json('location')->nullable(); // địa điểm (dịch)
            $table->json('investor')->nullable(); // chủ đầu tư (dịch)
            $table->json('scope')->nullable();    // hạng mục / phạm vi (dịch)
            $table->json('description')->nullable(); // mô tả ngắn (dịch)
            $table->json('content')->nullable();     // nội dung chi tiết (dịch)
            $table->string('year', 9)->nullable();   // năm thực hiện, vd "2019" hoặc "2018-2020"
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();     // mảng đường dẫn ảnh
            $table->boolean('is_featured')->default(false); // dự án tiêu biểu (trang chủ)
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
