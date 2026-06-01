@props([
    'title' => null,
    'subtitle' => null,
    'image' => null,
    'ctaText' => null,
    'ctaUrl' => null,
])

<section class="relative overflow-hidden bg-gray-900 text-white">
    @if($image)
        <img src="{{ $image }}" alt="{{ $title }}" class="absolute inset-0 h-full w-full object-cover opacity-40">
    @endif
    <div class="relative mx-auto max-w-7xl px-4 py-24 md:py-32">
        <div class="max-w-2xl">
            @if($title)
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">{{ $title }}</h1>
            @endif
            @if($subtitle)
                <p class="mt-4 text-lg text-gray-200">{{ $subtitle }}</p>
            @endif
            @if($ctaText && $ctaUrl)
                <a href="{{ $ctaUrl }}"
                   class="mt-8 inline-block rounded-md bg-[var(--brand)] px-6 py-3 font-semibold hover:opacity-90">
                    {{ $ctaText }}
                </a>
            @endif
        </div>
    </div>
</section>
