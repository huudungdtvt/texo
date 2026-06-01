<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Nguyễn Văn An', 'Giám đốc dự án', 'Vingroup', 'TEXO là đối tác tư vấn chuyên nghiệp, tiến độ và chất lượng luôn được đảm bảo.'],
            ['Trần Thị Bình', 'Trưởng ban QLDA', 'Sun Group', 'Đội ngũ kỹ sư giàu kinh nghiệm, phối hợp hiệu quả với chủ đầu tư.'],
            ['Lê Hoàng Cường', 'Tổng giám đốc', 'Mipec', 'Chúng tôi hoàn toàn yên tâm khi giao công trình cho TEXO giám sát.'],
        ];

        foreach ($items as $i => [$name, $position, $company, $content]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                [
                    'position' => ['vi' => $position, 'en' => $position],
                    'company' => $company,
                    'content' => ['vi' => $content, 'en' => $content],
                    'rating' => 5,
                    'is_active' => true,
                    'sort_order' => $i,
                ],
            );
        }
    }
}
