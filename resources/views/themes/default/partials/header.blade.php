@php($currentLocale = app()->getLocale())
<header x-data="{ open: false }" class="sticky top-0 z-50 bg-white shadow-sm">
    {{-- Thanh thông tin trên cùng --}}
    <div class="hidden md:block bg-[var(--brand)] text-white text-sm">
        <div class="mx-auto max-w-7xl px-4 py-2 flex justify-between items-center">
            <div class="flex gap-6">
                @if($phone = setting('contact_phone'))
                    <span>📞 {{ $phone }}</span>
                @endif
                @if($email = setting('contact_email'))
                    <span>✉️ {{ $email }}</span>
                @endif
            </div>
            <div class="flex gap-3 items-center">
                @foreach(locales() as $code => $label)
                    <a href="{{ route('locale.switch', $code) }}"
                       class="{{ $currentLocale === $code ? 'font-bold underline' : 'opacity-80 hover:opacity-100' }}">
                        {{ strtoupper($code) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Thanh điều hướng chính --}}
    <nav class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                @if($logo = setting_image('logo'))
                    <img src="{{ $logo }}" alt="{{ setting('site_name', 'TEXO') }}" class="h-10 w-auto">
                @else
                    <span class="text-2xl font-extrabold text-[var(--brand)]">{{ setting('site_name', 'TEXO') }}</span>
                @endif
            </a>

            {{-- Menu desktop --}}
            <div class="hidden lg:flex items-center gap-1">
                @foreach($headerMenus as $item)
                    <x-theme::nav-item :item="$item" />
                @endforeach
                <a href="{{ route('contact.index') }}"
                   class="ml-3 rounded-md bg-[var(--brand)] px-4 py-2 text-white text-sm font-semibold hover:opacity-90">
                    {{ __('Liên hệ') }}
                </a>
            </div>

            {{-- Nút mobile --}}
            <button @click="open = !open" class="lg:hidden p-2" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Menu mobile --}}
        <div x-show="open" x-cloak class="lg:hidden pb-4 space-y-1">
            @foreach($headerMenus as $item)
                <a href="{{ $item->resolved_url }}" target="{{ $item->target }}"
                   class="block px-2 py-2 rounded hover:bg-gray-100">{{ $item->label }}</a>
                @foreach($item->children as $child)
                    <a href="{{ $child->resolved_url }}" target="{{ $child->target }}"
                       class="block px-6 py-2 text-sm text-gray-600 hover:bg-gray-100">— {{ $child->label }}</a>
                @endforeach
            @endforeach
        </div>
    </nav>
</header>
