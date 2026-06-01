<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Tạo các vai trò mẫu và gán quyền dựa trên permission do Filament Shield sinh ra.
 *
 * - super_admin : do Shield quản lý (toàn quyền qua Gate::before), tạo bằng lệnh shield:super-admin.
 * - editor      : toàn quyền nội dung, TRỪ quản lý vai trò/phân quyền (Shield Roles).
 * - seo_manager : chỉ xem + cập nhật các entity nội dung (để chỉnh SEO), không tạo/xoá.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $all = Permission::where('guard_name', $guard)->pluck('name');

        // ----- EDITOR -----
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => $guard]);
        $editorPerms = $all->reject(
            fn (string $name) => Str::contains(Str::lower($name), ['role', 'shield'])
        )->values();
        $editor->syncPermissions($editorPerms);

        // ----- SEO MANAGER -----
        $seo = Role::firstOrCreate(['name' => 'seo_manager', 'guard_name' => $guard]);
        $contentEntities = ['page', 'service', 'project', 'post', 'categor'];
        $seoPerms = $all->filter(function (string $name) use ($contentEntities) {
            $lower = Str::lower($name);
            $isContent = Str::contains($lower, $contentEntities);
            $isViewOrUpdate = Str::contains($lower, ['view', 'update']);

            return $isContent && $isViewOrUpdate;
        })->values();
        $seo->syncPermissions($seoPerms);

        // Đảm bảo có vai trò super_admin và gán cho tài khoản admin mặc định
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => $guard]);
        $admin = \App\Models\User::where('email', 'admin@texo.com.vn')->first();
        if ($admin && ! $admin->hasRole('super_admin')) {
            $admin->assignRole('super_admin');
        }

        $this->command->info("editor       -> {$editorPerms->count()} permissions");
        $this->command->info("seo_manager  -> {$seoPerms->count()} permissions");
        $this->command->info('Roles: ' . Role::pluck('name')->implode(', '));
    }
}
