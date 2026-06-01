<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Tạo tài khoản Super Admin mặc định để đăng nhập panel.
     * Việc gán vai trò super_admin được thực hiện riêng qua lệnh shield:super-admin.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@texo.com.vn'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Texo@2026'),
                'email_verified_at' => now(),
            ],
        );

        $this->command->info("Super Admin user id = {$user->id} (email: admin@texo.com.vn)");
    }
}
