<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group')->default('general'); // general | contact | social | seo | theme
            $table->string('key')->unique();
            $table->json('value')->nullable();           // giá trị (JSON: hỗ trợ chuỗi, mảng, đối tượng, đa ngôn ngữ)
            $table->string('type')->nullable();          // gợi ý kiểu field cho admin (text, image, color...)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
