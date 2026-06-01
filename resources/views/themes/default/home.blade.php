@extends('theme::layouts.app')

@section('content')
    <x-theme::hero
        :title="setting('site_name', 'TEXO') . ' – ' . setting('site_tagline', 'Tư vấn xây dựng chuyên nghiệp')"
        subtitle="Uy tín – Chất lượng – Phát triển bền vững. Đồng hành cùng hàng trăm dự án trên khắp Việt Nam."
        :image="setting_image('home_hero_image')"
        ctaText="Khám phá dịch vụ"
        :ctaUrl="route('services.index')"
    />

    {{-- Số liệu thống kê --}}
    @if($statistics->isNotEmpty())
        <section class="py-14 bg-white">
            <div class="mx-auto max-w-7xl px-4 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
                @foreach($statistics as $stat)
                    <x-theme::stat :value="$stat->value" :label="$stat->label" :icon="$stat->icon" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Dịch vụ --}}
    @if($services->isNotEmpty())
        <x-theme::section title="Dịch vụ của chúng tôi" subtitle="Giải pháp tư vấn xây dựng toàn diện" bg="gray">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $service)
                    <x-theme::service-card :service="$service" />
                @endforeach
            </div>
        </x-theme::section>
    @endif

    {{-- Dự án tiêu biểu --}}
    @if($projects->isNotEmpty())
        <x-theme::section title="Dự án tiêu biểu" subtitle="Những công trình chúng tôi đã đồng hành">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($projects as $project)
                    <x-theme::project-card :project="$project" />
                @endforeach
            </div>
            <div class="text-center mt-10">
                <a href="{{ route('projects.index') }}" class="inline-block rounded-md border border-[var(--brand)] px-6 py-3 font-semibold text-[var(--brand)] hover:bg-[var(--brand)] hover:text-white transition">
                    Xem tất cả dự án
                </a>
            </div>
        </x-theme::section>
    @endif

    {{-- Đánh giá khách hàng --}}
    @if($testimonials->isNotEmpty())
        <x-theme::section title="Khách hàng nói gì" bg="gray">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($testimonials as $t)
                    <figure class="rounded-xl bg-white p-6 shadow-sm">
                        <blockquote class="text-gray-700 italic">“{{ $t->content }}”</blockquote>
                        <figcaption class="mt-4 flex items-center gap-3">
                            @if($t->avatar)
                                <img src="{{ media($t->avatar) }}" alt="{{ $t->name }}" class="h-10 w-10 rounded-full object-cover">
                            @endif
                            <div>
                                <div class="font-semibold text-gray-900">{{ $t->name }}</div>
                                <div class="text-sm text-gray-500">{{ $t->position }}{{ $t->company ? ', ' . $t->company : '' }}</div>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </x-theme::section>
    @endif

    {{-- Chứng chỉ --}}
    @if($certificates->isNotEmpty())
        <x-theme::section title="Năng lực & Chứng chỉ">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 items-center">
                @foreach($certificates as $cert)
                    <div class="rounded-lg border border-gray-100 p-4 text-center">
                        @if($cert->image)
                            <img src="{{ media($cert->image) }}" alt="{{ $cert->name }}" class="mx-auto h-28 object-contain">
                        @endif
                        <p class="mt-2 text-sm font-medium text-gray-700">{{ $cert->name }}</p>
                    </div>
                @endforeach
            </div>
        </x-theme::section>
    @endif

    {{-- Tin tức mới --}}
    @if($posts->isNotEmpty())
        <x-theme::section title="Tin tức mới nhất" bg="gray">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $post)
                    <x-theme::post-card :post="$post" />
                @endforeach
            </div>
        </x-theme::section>
    @endif
@endsection
