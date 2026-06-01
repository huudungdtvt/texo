<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    /**
     * Lấy giá trị cấu hình từ bảng settings.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (! function_exists('setting_image')) {
    /**
     * Lấy URL ảnh từ một setting (đường dẫn lưu ở public disk).
     */
    function setting_image(string $key, ?string $default = null): ?string
    {
        $path = setting($key);

        if (blank($path)) {
            return $default;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('media')) {
    /**
     * Chuyển đường dẫn ảnh (lưu ở public disk) thành URL hiển thị.
     */
    function media(?string $path, ?string $default = null): ?string
    {
        if (blank($path)) {
            return $default;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('theme_view')) {
    /**
     * Tên view trong theme đang kích hoạt: theme_view('home') => 'theme::home'.
     */
    function theme_view(string $name): string
    {
        return 'theme::' . $name;
    }
}

if (! function_exists('locales')) {
    /**
     * Danh sách ngôn ngữ hỗ trợ ở frontend.
     *
     * @return array<string, string>
     */
    function locales(): array
    {
        return [
            'vi' => 'Tiếng Việt',
            'en' => 'English',
        ];
    }
}
