<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'quan-ly-du-an',
                'icon' => 'heroicon-o-clipboard-document-list',
                'title' => ['vi' => 'Quản lý dự án', 'en' => 'Project Management'],
                'excerpt' => ['vi' => 'Quản lý toàn diện dự án từ giai đoạn chuẩn bị đến khi hoàn thành.', 'en' => 'End-to-end project management from preparation to completion.'],
                'content' => ['vi' => '<p>Dịch vụ quản lý dự án chuyên nghiệp, kiểm soát tiến độ, chi phí và chất lượng.</p>', 'en' => '<p>Professional project management controlling schedule, cost and quality.</p>'],
            ],
            [
                'slug' => 'tham-tra-thiet-ke-du-toan',
                'icon' => 'heroicon-o-document-magnifying-glass',
                'title' => ['vi' => 'Thẩm tra thiết kế & dự toán', 'en' => 'Design & Cost Review'],
                'excerpt' => ['vi' => 'Thẩm tra hồ sơ thiết kế và dự toán đảm bảo tuân thủ quy chuẩn.', 'en' => 'Reviewing design and cost estimates for code compliance.'],
                'content' => ['vi' => '<p>Thẩm tra thiết kế kỹ thuật, bản vẽ thi công và dự toán công trình.</p>', 'en' => '<p>Reviewing technical design, shop drawings and cost estimates.</p>'],
            ],
            [
                'slug' => 'giam-sat-thi-cong',
                'icon' => 'heroicon-o-eye',
                'title' => ['vi' => 'Giám sát thi công', 'en' => 'Construction Supervision'],
                'excerpt' => ['vi' => 'Giám sát chất lượng, khối lượng và an toàn lao động tại công trường.', 'en' => 'On-site supervision of quality, quantity and safety.'],
                'content' => ['vi' => '<p>Đội ngũ kỹ sư giám sát giàu kinh nghiệm, đảm bảo công trình đúng thiết kế.</p>', 'en' => '<p>Experienced supervision engineers ensuring works follow design.</p>'],
            ],
            [
                'slug' => 'kiem-dinh-chat-luong',
                'icon' => 'heroicon-o-check-badge',
                'title' => ['vi' => 'Kiểm định chất lượng', 'en' => 'Quality Verification'],
                'excerpt' => ['vi' => 'Kiểm định chất lượng vật liệu và kết cấu công trình.', 'en' => 'Verification of materials and structural quality.'],
                'content' => ['vi' => '<p>Kiểm định chất lượng công trình theo tiêu chuẩn Việt Nam và quốc tế.</p>', 'en' => '<p>Quality verification per Vietnamese and international standards.</p>'],
            ],
            [
                'slug' => 'quan-ly-xay-dung',
                'icon' => 'heroicon-o-building-office-2',
                'title' => ['vi' => 'Quản lý xây dựng', 'en' => 'Construction Management'],
                'excerpt' => ['vi' => 'Quản lý thi công xây dựng tổng thể, tối ưu nguồn lực.', 'en' => 'Overall construction management optimizing resources.'],
                'content' => ['vi' => '<p>Quản lý xây dựng chuyên nghiệp, phối hợp các nhà thầu hiệu quả.</p>', 'en' => '<p>Professional construction management coordinating contractors.</p>'],
            ],
        ];

        foreach ($services as $i => $data) {
            Service::updateOrCreate(['slug' => $data['slug']], [...$data, 'sort_order' => $i, 'is_active' => true]);
        }
    }
}
