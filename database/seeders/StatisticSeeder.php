<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['500+', ['vi' => 'Dự án', 'en' => 'Projects'], 'heroicon-o-briefcase'],
            ['369+', ['vi' => 'Khách hàng', 'en' => 'Clients'], 'heroicon-o-users'],
            ['180+', ['vi' => 'Công trình cấp 1', 'en' => 'Grade-1 works'], 'heroicon-o-building-office-2'],
            ['600+', ['vi' => 'Nhân sự', 'en' => 'Staff'], 'heroicon-o-user-group'],
            ['40+', ['vi' => 'Tỉnh thành', 'en' => 'Provinces'], 'heroicon-o-map-pin'],
        ];

        foreach ($stats as $i => [$value, $label, $icon]) {
            Statistic::updateOrCreate(
                ['value' => $value],
                ['label' => $label, 'icon' => $icon, 'sort_order' => $i, 'is_active' => true],
            );
        }
    }
}
