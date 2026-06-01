@props([
    'title' => null,
    'subtitle' => null,
    'bg' => 'white',
])

<section class="py-16 {{ $bg === 'gray' ? 'bg-gray-50' : 'bg-white' }}">
    <div class="mx-auto max-w-7xl px-4">
        @if($title)
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900">{{ $title }}</h2>
                @if($subtitle)
                    <p class="mt-3 text-gray-600 max-w-2xl mx-auto">{{ $subtitle }}</p>
                @endif
                <div class="mx-auto mt-4 h-1 w-20 rounded bg-[var(--brand)]"></div>
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
