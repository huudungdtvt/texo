<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->unique();
            $table->json('name');
            $table->json('description')->nullable();
            $table->json('issued_by')->nullable(); // cơ quan cấp (dịch)
            $table->date('issued_at')->nullable();
            $table->string('image')->nullable();    // ảnh chứng chỉ
            $table->string('file')->nullable();      // file PDF đính kèm
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
