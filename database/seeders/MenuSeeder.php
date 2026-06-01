<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Service;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Menu header chính
        $items = [
            ['label' => ['vi' => 'Trang chủ', 'en' => 'Home'], 'type' => 'route', 'route_name' => 'home'],
            ['label' => ['vi' => 'Giới thiệu', 'en' => 'About'], 'type' => 'custom', 'url' => '/gioi-thieu'],
            ['label' => ['vi' => 'Dịch vụ', 'en' => 'Services'], 'type' => 'route', 'route_name' => 'services.index', 'children' => true],
            ['label' => ['vi' => 'Dự án', 'en' => 'Projects'], 'type' => 'route', 'route_name' => 'projects.index'],
            ['label' => ['vi' => 'Năng lực', 'en' => 'Capabilities'], 'type' => 'custom', 'url' => '/nang-luc'],
            ['label' => ['vi' => 'Tin tức', 'en' => 'News'], 'type' => 'route', 'route_name' => 'news.index'],
            ['label' => ['vi' => 'Liên hệ', 'en' => 'Contact'], 'type' => 'route', 'route_name' => 'contact.index'],
        ];

        Menu::query()->delete();

        foreach ($items as $i => $data) {
            $hasChildren = $data['children'] ?? false;
            unset($data['children']);

            $menu = Menu::create([
                ...$data,
                'location' => 'header',
                'sort_order' => $i,
                'is_active' => true,
            ]);

            // Menu con cho "Dịch vụ" = danh sách dịch vụ
            if ($hasChildren) {
                foreach (Service::active()->ordered()->get() as $j => $service) {
                    Menu::create([
                        'parent_id' => $menu->id,
                        'label' => ['vi' => $service->getTranslation('title', 'vi'), 'en' => $service->getTranslation('title', 'en')],
                        'type' => 'custom',
                        'url' => '/services/' . $service->slug,
                        'location' => 'header',
                        'sort_order' => $j,
                        'is_active' => true,
                    ]);
                }
            }
        }

        // Menu footer
        $footer = [
            ['vi' => 'Giới thiệu', 'en' => 'About', 'url' => '/gioi-thieu'],
            ['vi' => 'Dịch vụ', 'en' => 'Services', 'url' => '/services'],
            ['vi' => 'Dự án', 'en' => 'Projects', 'url' => '/projects'],
            ['vi' => 'Liên hệ', 'en' => 'Contact', 'url' => '/contact'],
        ];
        foreach ($footer as $i => $f) {
            Menu::create([
                'label' => ['vi' => $f['vi'], 'en' => $f['en']],
                'type' => 'custom',
                'url' => $f['url'],
                'location' => 'footer',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }
}
