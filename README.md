# Website TEXO — Laravel 12 + Filament 5

Website giới thiệu công ty tư vấn xây dựng TEXO: CMS động, đa ngôn ngữ (VI/EN),
phân quyền, module SEO đầy đủ, và **hệ thống Theme có thể chuyển đổi**.

## Công nghệ

| Thành phần | Phiên bản |
|---|---|
| PHP | 8.3+ |
| Laravel | 12 |
| Filament | 5 (Livewire 4) |
| Phân quyền | bezhanSalleh/filament-shield 4 + spatie/laravel-permission 6 |
| Đa ngôn ngữ | spatie/laravel-translatable 6 + lara-zeus/spatie-translatable 2 |
| Frontend | Blade + TailwindCSS v4 + Alpine.js |
| CSDL | MySQL 8 (production) / SQLite (dev) |

## Cài đặt

```bash
# 1. Cài phụ thuộc
composer install
npm install

# 2. Cấu hình môi trường
cp .env.example .env
php artisan key:generate

# 3. Database
#   - Dev nhanh: dùng SQLite (mặc định DB_CONNECTION=sqlite)
#   - Production: cấu hình MySQL trong .env:
#       DB_CONNECTION=mysql
#       DB_HOST=127.0.0.1
#       DB_PORT=3306
#       DB_DATABASE=texo
#       DB_USERNAME=...
#       DB_PASSWORD=...
php artisan migrate

# 4. Quyền & dữ liệu mẫu
php artisan shield:generate --all --panel=admin   # sinh permission + policy
php artisan db:seed                                # settings, menu, dịch vụ, dự án, tin tức...
php artisan storage:link                           # cho ảnh upload

# 5. Build giao diện & chạy
npm run build        # hoặc: npm run dev
php artisan serve
```

## Tài khoản quản trị mặc định (sau khi seed)

- URL: `/admin`
- Email: `admin@texo.com.vn`
- Mật khẩu: `Texo@2026`  ⚠️ **Đổi ngay trước khi lên production.**

## Vai trò (Roles)

| Role | Quyền |
|---|---|
| `super_admin` | Toàn quyền (qua Gate, không cần gán từng permission) |
| `editor` | Quản lý toàn bộ nội dung, trừ phân quyền/vai trò |
| `seo_manager` | Chỉ xem & cập nhật nội dung (để chỉnh SEO) |

## Tính năng chính

- **CMS động**: Trang, Dịch vụ, Dự án, Tin tức (+ danh mục/thẻ), Chứng chỉ,
  Đánh giá, Số liệu, Menu đa cấp, Liên hệ — quản lý hoàn toàn trong admin.
- **Đa ngôn ngữ VI/EN**: nội dung dịch theo từng entity (LocaleSwitcher trong admin,
  chuyển ngôn ngữ ở frontend).
- **SEO**: meta title/description/keywords, canonical, Open Graph, Twitter Card,
  robots, JSON-LD (Organization/Article/Breadcrumb), `sitemap.xml`, `robots.txt`,
  redirect 301/302, SEO mặc định toàn site trong Cấu hình.
- **Theme System**: xem [README-THEME.md](README-THEME.md).
- **Bảo mật**: CSRF, Eloquent (chống SQLi), escape output (chống XSS),
  rate limit form liên hệ & login, secure headers (CSP, X-Frame-Options...),
  HTTPS enforce ở production, validate file upload.

## Lệnh hữu ích

```bash
php artisan test                         # chạy test (16 test)
php artisan optimize                      # cache config/route/view (production)
php artisan optimize:clear                # xoá cache
php artisan shield:super-admin --user=1   # gán super admin cho user
```

## Cấu trúc thư mục (rút gọn)

```
app/
├── Filament/Resources/      # Resource quản trị (Filament v5)
├── Filament/Pages/          # ManageSettings (cấu hình chung)
├── Http/Controllers/        # controller frontend (mỏng)
├── Http/Middleware/         # HandleRedirects, SetLocale, SecurityHeaders
├── Models/                  # Page, Service, Project, Post, Menu, SeoMeta...
├── Providers/ThemeServiceProvider.php
├── Services/SeoService.php
└── View/Components/SeoMeta.php
resources/views/themes/default/   # giao diện (xem README-THEME.md)
database/seeders/                 # dữ liệu mẫu TEXO
```
