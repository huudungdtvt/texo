<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statistics', function (Blueprint $table) {
            $table->id();
            $table->json('label');                  // nhãn, vd "Dự án" / "Projects" (dịch)
            $table->string('value');                // giá trị hiển thị, vd "500+"
            $table->string('icon')->nullable();     // tên heroicon hoặc đường dẫn icon
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistics');
    }
};
