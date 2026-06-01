<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'gioi-thieu',
                'title' => ['vi' => 'Giới thiệu', 'en' => 'About Us'],
                'excerpt' => [
                    'vi' => 'TEXO thành lập tháng 01/2008, hoạt động trong lĩnh vực tư vấn xây dựng.',
                    'en' => 'Founded in January 2008, TEXO operates in the construction consulting field.',
                ],
                'content' => [
                    'vi' => '<h2>Lịch sử hình thành</h2><p>Công ty Cổ phần TEXO được thành lập vào tháng 01/2008, là đơn vị tư vấn xây dựng hàng đầu với hơn 600 nhân sự, triển khai hơn 500 dự án trên 40 tỉnh thành.</p><h2>Tầm nhìn - Sứ mệnh</h2><p>Trở thành công ty tư vấn xây dựng uy tín hàng đầu Việt Nam.</p><h2>Phương châm</h2><p><strong>Uy tín – Chất lượng – Phát triển bền vững.</strong></p>',
                    'en' => '<h2>Our History</h2><p>TEXO was founded in January 2008 and has grown into a leading construction consultancy with over 600 staff and 500+ projects across 40 provinces.</p><h2>Vision &amp; Mission</h2><p>To become the most trusted construction consultancy in Vietnam.</p><h2>Motto</h2><p><strong>Trust – Quality – Sustainable Development.</strong></p>',
                ],
            ],
            [
                'slug' => 'nang-luc',
                'title' => ['vi' => 'Năng lực & Hồ sơ', 'en' => 'Capabilities'],
                'excerpt' => [
                    'vi' => 'Hồ sơ năng lực, chứng chỉ và giấy phép hành nghề tư vấn hạng I.',
                    'en' => 'Capability profile, certificates and Class I consulting licenses.',
                ],
                'content' => [
                    'vi' => '<p>TEXO được Bộ Xây dựng cấp phép tư vấn <strong>hạng I</strong> cho nhiều lĩnh vực: quản lý dự án, giám sát thi công, thẩm tra thiết kế và dự toán, kiểm định chất lượng công trình.</p>',
                    'en' => '<p>TEXO holds <strong>Class I</strong> consulting licenses from the Ministry of Construction across project management, construction supervision, design &amp; cost review, and quality verification.</p>',
                ],
            ],
        ];

        foreach ($pages as $data) {
            Page::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
