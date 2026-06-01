<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // general
            'site_name' => ['general', 'TEXO'],
            'site_tagline' => ['general', 'Tư vấn xây dựng chuyên nghiệp'],
            'copyright' => ['general', '© ' . date('Y') . ' Công ty Cổ phần TEXO. All rights reserved.'],
            // contact
            'company_name' => ['contact', 'CÔNG TY CỔ PHẦN TEXO'],
            'contact_address' => ['contact', 'Tầng 12, Tòa nhà ABC, Quận Cầu Giấy, Hà Nội'],
            'contact_phone' => ['contact', '024 1234 5678'],
            'contact_email' => ['contact', 'info@texo.com.vn'],
            'working_hours' => ['contact', 'Thứ 2 - Thứ 7: 8:00 - 17:30'],
            // social
            'facebook_url' => ['social', 'https://facebook.com/texo'],
            'youtube_url' => ['social', 'https://youtube.com/@texo'],
            'linkedin_url' => ['social', 'https://linkedin.com/company/texo'],
            // seo
            'seo_default_title' => ['seo', 'TEXO - Tư vấn xây dựng chuyên nghiệp'],
            'seo_default_description' => ['seo', 'TEXO cung cấp dịch vụ quản lý dự án, giám sát thi công, thẩm tra thiết kế, kiểm định chất lượng công trình. Uy tín - Chất lượng - Phát triển bền vững.'],
            'seo_organization_name' => ['seo', 'Công ty Cổ phần TEXO'],
            'seo_default_noindex' => ['seo', false],
            // theme
            'active_theme' => ['theme', 'default'],
            'theme_primary_color' => ['theme', '#c2410c'],
            'theme_font' => ['theme', 'Inter, ui-sans-serif, system-ui, sans-serif'],
        ];

        foreach ($settings as $key => [$group, $value]) {
            Setting::set($key, $value, $group);
        }
    }
}
