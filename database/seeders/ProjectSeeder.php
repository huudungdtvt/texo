<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['Wyndham Soleil Đà Nẵng', 'Đà Nẵng', 'PPC An Thịnh', '2018-2020'],
            ["D'. El Dorado Tây Hồ", 'Hà Nội', 'Tân Hoàng Minh', '2017-2019'],
            ['Mipec Complex Tower', 'Hà Nội', 'Mipec', '2016-2018'],
            ['Grand Plaza', 'Hà Nội', 'Charmvit Group', '2015-2017'],
            ['Vinhomes Metropolis', 'Hà Nội', 'Vingroup', '2016-2019'],
            ['Sun Grand City', 'Quảng Ninh', 'Sun Group', '2019-2021'],
        ];

        foreach ($projects as $i => [$name, $location, $investor, $year]) {
            Project::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                [
                    'name' => ['vi' => $name, 'en' => $name],
                    'location' => ['vi' => $location, 'en' => $location],
                    'investor' => ['vi' => $investor, 'en' => $investor],
                    'scope' => ['vi' => 'Tư vấn giám sát & quản lý dự án', 'en' => 'Supervision & project management'],
                    'description' => ['vi' => "Dự án {$name} tại {$location}.", 'en' => "{$name} project located in {$location}."],
                    'content' => ['vi' => "<p>TEXO cung cấp dịch vụ tư vấn cho dự án <strong>{$name}</strong>.</p>", 'en' => "<p>TEXO provided consulting services for <strong>{$name}</strong>.</p>"],
                    'year' => $year,
                    'is_featured' => $i < 3,
                    'is_active' => true,
                    'sort_order' => $i,
                ],
            );
        }
    }
}
