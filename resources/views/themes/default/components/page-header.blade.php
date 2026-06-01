@props([
    'title' => null,
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-gray-50 border-b border-gray-100">
    <div class="mx-auto max-w-7xl px-4 py-10">
        @if($title)
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">{{ $title }}</h1>
        @endif
        @if($subtitle)
            <p class="mt-2 text-gray-600">{{ $subtitle }}</p>
        @endif
        <div class="mt-3">
            <x-theme::breadcrumb :items="$breadcrumbs" />
        </div>
    </div>
</section>
