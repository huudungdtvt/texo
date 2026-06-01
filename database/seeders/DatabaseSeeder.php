<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed toàn bộ dữ liệu mẫu cho website TEXO.
     */
    public function run(): void
    {
        $this->call([
            // Cấu hình & nội dung
            SettingsSeeder::class,
            PageSeeder::class,
            ServiceSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            CertificateSeeder::class,
            TestimonialSeeder::class,
            StatisticSeeder::class,
            MenuSeeder::class,        // chạy sau ServiceSeeder (tạo menu con)

            // Tài khoản & phân quyền
            AdminUserSeeder::class,
            RolesAndPermissionsSeeder::class,
        ]);
    }
}
