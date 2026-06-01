<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            // Menu đa cấp: tự tham chiếu. Xoá cha -> xoá con.
            $table->foreignId('parent_id')->nullable()
                ->constrained('menus')->cascadeOnDelete();
            $table->json('label');                       // nhãn hiển thị (dịch)
            $table->string('location')->default('header'); // header | footer
            // type quyết định nguồn link: custom (url) | route (route_name) | page (page_id)
            $table->string('type')->default('custom');
            $table->string('url')->nullable();
            $table->string('route_name')->nullable();
            $table->foreignId('page_id')->nullable()
                ->constrained('pages')->nullOnDelete();
            $table->string('target')->default('_self');  // _self | _blank
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
