<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="mx-auto max-w-7xl px-4 py-12 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
        {{-- Cột giới thiệu --}}
        <div>
            <h3 class="text-xl font-extrabold text-white mb-3">{{ setting('site_name', 'TEXO') }}</h3>
            <p class="text-sm leading-relaxed">{{ setting('site_tagline', 'Uy tín – Chất lượng – Phát triển bền vững') }}</p>
            <div class="flex gap-3 mt-4">
                @foreach(['facebook_url' => 'Facebook', 'youtube_url' => 'YouTube', 'linkedin_url' => 'LinkedIn', 'zalo_url' => 'Zalo'] as $key => $name)
                    @if($url = setting($key))
                        <a href="{{ $url }}" target="_blank" rel="noopener"
                           class="text-sm hover:text-white">{{ $name }}</a>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Liên hệ --}}
        <div>
            <h4 class="font-semibold text-white mb-3">Liên hệ</h4>
            <ul class="space-y-2 text-sm">
                @if($a = setting('contact_address'))<li>📍 {{ $a }}</li>@endif
                @if($p = setting('contact_phone'))<li>📞 {{ $p }}</li>@endif
                @if($e = setting('contact_email'))<li>✉️ {{ $e }}</li>@endif
                @if($h = setting('working_hours'))<li>🕒 {{ $h }}</li>@endif
            </ul>
        </div>

        {{-- Menu footer động --}}
        <div>
            <h4 class="font-semibold text-white mb-3">Liên kết</h4>
            <ul class="space-y-2 text-sm">
                @forelse($footerMenus as $item)
                    <li><a href="{{ $item->resolved_url }}" target="{{ $item->target }}" class="hover:text-white">{{ $item->label }}</a></li>
                @empty
                    <li><a href="{{ route('services.index') }}" class="hover:text-white">Dịch vụ</a></li>
                    <li><a href="{{ route('projects.index') }}" class="hover:text-white">Dự án</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-white">Tin tức</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-white">Liên hệ</a></li>
                @endforelse
            </ul>
        </div>

        {{-- Bản đồ --}}
        <div>
            <h4 class="font-semibold text-white mb-3">Bản đồ</h4>
            @if($map = setting('map_embed'))
                <div class="aspect-video overflow-hidden rounded">{!! $map !!}</div>
            @endif
        </div>
    </div>

    <div class="border-t border-gray-800 py-4 text-center text-sm text-gray-400">
        {{ setting('copyright') ?: '© ' . date('Y') . ' ' . setting('site_name', 'TEXO') . '. All rights reserved.' }}
    </div>
</footer>
