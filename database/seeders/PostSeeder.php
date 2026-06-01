<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $category = PostCategory::updateOrCreate(
            ['slug' => 'tin-cong-ty'],
            ['name' => ['vi' => 'Tin công ty', 'en' => 'Company News'], 'is_active' => true],
        );

        $posts = [
            ['TEXO trúng thầu tư vấn giám sát dự án mới', 'TEXO wins supervision contract for new project'],
            ['Hội thảo nâng cao năng lực quản lý dự án 2026', 'Project management capability workshop 2026'],
            ['TEXO mở rộng hoạt động tại miền Trung', 'TEXO expands operations in Central Vietnam'],
        ];

        foreach ($posts as $i => [$vi, $en]) {
            Post::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($vi)],
                [
                    'post_category_id' => $category->id,
                    'title' => ['vi' => $vi, 'en' => $en],
                    'excerpt' => ['vi' => 'Cập nhật hoạt động mới nhất của TEXO.', 'en' => 'Latest updates from TEXO.'],
                    'content' => ['vi' => "<p>{$vi}.</p>", 'en' => "<p>{$en}.</p>"],
                    'is_active' => true,
                    'published_at' => now()->subDays($i + 1),
                ],
            );
        }
    }
}
