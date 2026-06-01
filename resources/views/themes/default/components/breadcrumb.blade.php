@props(['items' => []])

@if(!empty($items))
    <nav aria-label="Breadcrumb" class="text-sm text-gray-500">
        <ol class="flex flex-wrap items-center gap-2">
            @foreach($items as $i => $item)
                <li class="flex items-center gap-2">
                    @if(!$loop->last)
                        <a href="{{ $item['url'] }}" class="hover:text-[var(--brand)]">{{ $item['name'] }}</a>
                        <span>/</span>
                    @else
                        <span class="text-gray-700 font-medium">{{ $item['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
