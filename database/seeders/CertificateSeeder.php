<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Giấy phép tư vấn hạng I', 'Bộ Xây dựng'],
            ['Chứng nhận ISO 9001:2015', 'Tổ chức chứng nhận quốc tế'],
            ['Chứng chỉ năng lực giám sát', 'Bộ Xây dựng'],
            ['Chứng chỉ kiểm định chất lượng', 'Bộ Xây dựng'],
        ];

        foreach ($items as $i => [$name, $issuedBy]) {
            Certificate::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                [
                    'name' => ['vi' => $name, 'en' => $name],
                    'issued_by' => ['vi' => $issuedBy, 'en' => $issuedBy],
                    'description' => ['vi' => '', 'en' => ''],
                    'is_active' => true,
                    'sort_order' => $i,
                ],
            );
        }
    }
}
