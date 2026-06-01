<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Thẻ SEO động (Phase 4) --}}
    <x-seo-meta
        :model="$seoModel ?? null"
        :overrides="$seoOverrides ?? []"
        :breadcrumbs="$breadcrumbs ?? []"
    />

    @if($fav = setting_image('favicon'))
        <link rel="icon" href="{{ $fav }}">
    @endif

    {{-- Biến thương hiệu (màu/font) lấy động từ Settings --}}
    <style>
        :root {
            --brand: {{ setting('theme_primary_color') ?: '#c2410c' }};
            --brand-font: {{ setting('theme_font') ?: 'Inter, ui-sans-serif, system-ui, sans-serif' }};
        }
        body { font-family: var(--brand-font); }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 antialiased">
    @include('theme::partials.header')

    <main>
        @yield('content')
    </main>

    @include('theme::partials.footer')
</body>
</html>
