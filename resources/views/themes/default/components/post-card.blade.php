@props(['post'])

<a href="{{ route('news.show', $post->slug) }}"
   class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-lg">
    <div class="aspect-video overflow-hidden bg-gray-100">
        @if($post->featured_image)
            <img src="{{ media($post->featured_image) }}" alt="{{ $post->title }}"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @endif
    </div>
    <div class="p-5">
        @if($post->category)
            <span class="text-xs font-semibold uppercase text-[var(--brand)]">{{ $post->category->name }}</span>
        @endif
        <h3 class="mt-1 font-bold text-gray-900 group-hover:text-[var(--brand)] line-clamp-2">{{ $post->title }}</h3>
        @if($post->published_at)
            <p class="mt-2 text-sm text-gray-500">{{ $post->published_at->format('d/m/Y') }}</p>
        @endif
    </div>
</a>
