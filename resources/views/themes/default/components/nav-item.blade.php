@props(['item'])

@if($item->children->isNotEmpty())
    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
        <a href="{{ $item->resolved_url }}" target="{{ $item->target }}"
           class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-[var(--brand)] inline-flex items-center gap-1">
            {{ $item->label }}
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </a>
        <div x-show="open" x-cloak x-transition
             class="absolute left-0 mt-0 w-56 rounded-md bg-white shadow-lg ring-1 ring-black/5 py-1">
            @foreach($item->children as $child)
                <a href="{{ $child->resolved_url }}" target="{{ $child->target }}"
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-[var(--brand)]">
                    {{ $child->label }}
                </a>
            @endforeach
        </div>
    </div>
@else
    <a href="{{ $item->resolved_url }}" target="{{ $item->target }}"
       class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-[var(--brand)]">
        {{ $item->label }}
    </a>
@endif
