# Hệ thống Theme — Hướng dẫn thay đổi giao diện

Website TEXO tách biệt hoàn toàn **logic** (Controller/Model/Service) và **giao diện**
(Blade trong theme). Bạn có thể đổi toàn bộ giao diện — kể cả khi mua một template
HTML/Tailwind sẵn — **mà không cần sửa một dòng logic nào**.

## 1. Cách hoạt động

- Theme nằm trong: `resources/views/themes/{ten-theme}/`
- `App\Providers\ThemeServiceProvider` đọc theme đang kích hoạt từ **Settings**
  (key `active_theme`), rồi:
  - Đăng ký namespace view `theme::` → thư mục theme đó.
  - Đăng ký component `<x-theme::...>` từ `themes/{theme}/components/`.
  - Chia sẻ `headerMenus`, `footerMenus` cho header/footer.
- Controller chỉ gọi `view('theme::home', [...])` → tự trỏ tới theme đang bật.
- Đổi theme: vào **Admin → Hệ thống → Cấu hình chung → tab Giao diện**, chọn theme,
  Lưu. Không cần deploy lại code.

## 2. Cấu trúc một theme

```
resources/views/themes/default/
├── layouts/
│   └── app.blade.php          # khung HTML: <head> (+ <x-seo-meta>), header, @yield('content'), footer
├── partials/
│   ├── header.blade.php       # nhận $headerMenus
│   └── footer.blade.php       # nhận $footerMenus
├── components/                # các <x-theme::*> (chỉ nhận props, KHÔNG query DB)
│   ├── hero.blade.php
│   ├── section.blade.php
│   ├── service-card.blade.php
│   ├── project-card.blade.php
│   ├── post-card.blade.php
│   ├── stat.blade.php
│   ├── breadcrumb.blade.php
│   ├── page-header.blade.php
│   └── nav-item.blade.php
├── home.blade.php
├── page.blade.php             # trang CMS động
├── services/{index,show}.blade.php
├── projects/{index,show}.blade.php
├── news/{index,show}.blade.php
└── contact.blade.php
```

## 3. Dữ liệu mỗi view nhận được

| View | Biến chính |
|------|-----------|
| `home` | `$statistics, $services, $projects, $testimonials, $certificates, $posts` |
| `services.index` | `$services` |
| `services.show` | `$service, $others` |
| `projects.index` | `$projects` (paginate) |
| `projects.show` | `$project, $related` |
| `news.index` | `$posts` (paginate), `$categories` |
| `news.show` | `$post, $related` |
| `page` | `$page` |
| `contact` | (settings qua helper) |

Mọi view còn nhận `$seoModel`, `$seoOverrides`, `$breadcrumbs` để `<x-seo-meta>` dùng.

### Helper dùng trong Blade
- `setting('key', $default)` — giá trị cấu hình (tên site, liên hệ, social...).
- `setting_image('logo')` — URL ảnh từ một setting.
- `media($path)` — URL ảnh từ đường dẫn lưu trong DB (public disk).
- `locales()` — danh sách ngôn ngữ `['vi'=>'Tiếng Việt','en'=>'English']`.

## 4. Tạo theme mới (hoặc nhúng template HTML mua sẵn)

1. **Tạo thư mục**: copy `themes/default` thành `themes/modern` (giữ nguyên cấu trúc file).
2. **Dán HTML template**: thay nội dung trong `layouts/app.blade.php`, `partials/*`,
   và các trang. Giữ nguyên **3 chỗ bắt buộc** trong `layouts/app.blade.php`:
   ```blade
   <x-seo-meta :model="$seoModel ?? null" :overrides="$seoOverrides ?? []" :breadcrumbs="$breadcrumbs ?? []" />
   @vite(['resources/css/app.css', 'resources/js/app.js'])
   @yield('content')   {{-- hoặc {{ $slot }} nếu bạn dùng component layout --}}
   ```
3. **Đặt asset của template**:
   - Ảnh/đồ họa tĩnh → `public/themes/modern/...` rồi gọi `asset('themes/modern/img/...')`.
   - CSS/JS riêng của template → import vào `resources/css/app.css` & `resources/js/app.js`,
     hoặc tạo entry Vite mới trong `vite.config.js`.
4. **Map dữ liệu động**: thay các đoạn text/ảnh cứng trong template bằng biến tương ứng
   (bảng ở mục 3) và helper `setting()/media()`. Ví dụ:
   ```blade
   {{-- template gốc: <h1>Company Name</h1> --}}
   <h1>{{ setting('site_name', 'TEXO') }}</h1>

   {{-- lặp dịch vụ --}}
   @foreach($services as $service)
       <x-theme::service-card :service="$service" />
   @endforeach
   ```
5. **Kích hoạt**: Admin → Cấu hình chung → Giao diện → chọn `Modern` → Lưu.
6. **Build asset**: `npm run build` (hoặc `npm run dev` khi phát triển).

## 5. Nguyên tắc quan trọng

- **Component chỉ nhận props, KHÔNG tự truy vấn DB** → dễ tái sử dụng & test.
- **Không hard-code nội dung** trong Controller/Model → mọi text/ảnh/màu/font lấy từ
  Settings hoặc DB.
- Màu thương hiệu & font lấy động qua biến CSS `--brand`, `--brand-font`
  (đặt trong `layouts/app.blade.php` từ Settings). Trong template dùng
  `bg-[var(--brand)]`, `text-[var(--brand)]`...
- Tailwind tự quét file blade trong `resources/**` (khai báo `@source` trong
  `resources/css/app.css`), nên class trong theme mới sẽ được biên dịch.
