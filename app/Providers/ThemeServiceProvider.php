<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

/**
 * Nạp giao diện (theme) đang được kích hoạt.
 *
 * - Theme đang active đọc từ Settings (key "active_theme"), fallback config('theme.default').
 * - Đăng ký namespace view "theme::" trỏ tới resources/views/themes/{active}.
 * - Đăng ký component ẩn danh "<x-theme::...>" của theme đó.
 * - Chia sẻ dữ liệu chung (settings, menu, locale) cho layout.
 *
 * => Đổi giao diện chỉ cần thêm 1 thư mục theme mới và chọn trong Settings,
 *    KHÔNG đụng tới logic/controller.
 */
class ThemeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $theme = $this->activeTheme();
        $themePath = config('theme.path') . DIRECTORY_SEPARATOR . $theme;

        // Nếu theme đã chọn không tồn tại, quay về theme mặc định
        if (! is_dir($themePath)) {
            $theme = config('theme.default', 'default');
            $themePath = config('theme.path') . DIRECTORY_SEPARATOR . $theme;
        }

        // view('theme::home'), view('theme::layouts.app')...
        View::addNamespace('theme', $themePath);

        // <x-theme::hero />, <x-theme::service-card />...
        if (is_dir($themePath . '/components')) {
            Blade::anonymousComponentPath($themePath . '/components', 'theme');
        }

        $this->shareLayoutData();
    }

    /** Đọc theme đang kích hoạt (an toàn khi DB chưa sẵn sàng) */
    protected function activeTheme(): string
    {
        try {
            return Setting::get('active_theme') ?: config('theme.default', 'default');
        } catch (Throwable $e) {
            return config('theme.default', 'default');
        }
    }

    /** Chia sẻ menu + settings cho header/footer của mọi theme */
    protected function shareLayoutData(): void
    {
        View::composer(['theme::partials.header', 'theme::partials.footer', 'theme::layouts.app'], function ($view) {
            try {
                $headerMenus = Menu::query()->active()->location('header')->roots()
                    ->with(['children' => fn ($q) => $q->active()])->get();
                $footerMenus = Menu::query()->active()->location('footer')->roots()
                    ->with(['children' => fn ($q) => $q->active()])->get();
            } catch (Throwable $e) {
                $headerMenus = collect();
                $footerMenus = collect();
            }

            $view->with([
                'headerMenus' => $headerMenus,
                'footerMenus' => $footerMenus,
            ]);
        });
    }
}
