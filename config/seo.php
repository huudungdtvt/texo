<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Giá trị SEO mặc định (fallback cuối cùng)
    |--------------------------------------------------------------------------
    | Thứ tự ưu tiên khi resolve: override truyền vào > SEO của entity >
    | tiêu đề trang > cấu hình trong Settings (admin) > giá trị dưới đây.
    */

    'title' => env('APP_NAME', 'TEXO'),

    'title_suffix' => ' | TEXO',

    'description' => 'TEXO - Công ty tư vấn xây dựng chuyên nghiệp. Quản lý dự án, giám sát thi công, thẩm tra thiết kế, kiểm định chất lượng công trình.',

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'locale' => 'vi_VN',

    // Thông tin tổ chức cho schema.org Organization (fallback nếu Settings trống)
    'organization' => [
        'name' => 'TEXO',
        'founding_date' => '2008-01',
    ],
];
