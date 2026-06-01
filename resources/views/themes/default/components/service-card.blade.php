@props(['service'])

<a href="{{ route('services.show', $service->slug) }}"
   class="group block rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-lg hover:-translate-y-1">
    @if($service->image)
        <img src="{{ media($service->image) }}" alt="{{ $service->title }}" class="mb-4 h-16 w-16 object-contain">
    @elseif($service->icon)
        <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-lg bg-[var(--brand)]/10 text-[var(--brand)]">
            <x-dynamic-component :component="$service->icon" class="h-7 w-7" />
        </div>
    @endif
    <h3 class="text-lg font-bold text-gray-900 group-hover:text-[var(--brand)]">{{ $service->title }}</h3>
    @if($service->excerpt)
        <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ $service->excerpt }}</p>
    @endif
    <span class="mt-4 inline-block text-sm font-semibold text-[var(--brand)]">Xem chi tiết →</span>
</a>
