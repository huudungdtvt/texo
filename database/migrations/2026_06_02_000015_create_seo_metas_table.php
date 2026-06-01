<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_metas', function (Blueprint $table) {
            $table->id();
            // Quan hệ đa hình (polymorphic): dùng chung cho pages/services/projects/posts...
            $table->morphs('seoable'); // tạo seoable_type + seoable_id + index
            // Các cột văn bản SEO có dịch (VI/EN) lưu JSON
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            // Open Graph
            $table->json('og_title')->nullable();
            $table->json('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('og_type')->default('website');
            // Twitter Card
            $table->string('twitter_card')->default('summary_large_image');
            // Robots meta
            $table->boolean('robots_noindex')->default(false);
            $table->boolean('robots_nofollow')->default(false);
            // JSON-LD schema tuỳ chỉnh (ghi đè schema mặc định nếu có)
            $table->json('json_ld')->nullable();
            $table->timestamps();

            $table->unique(['seoable_type', 'seoable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metas');
    }
};
