@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header :title="$service->title" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 grid gap-10 lg:grid-cols-3">
            <article class="lg:col-span-2">
                @if($service->image)
                    <img src="{{ media($service->image) }}" alt="{{ $service->title }}" class="mb-6 w-full rounded-xl object-cover">
                @endif
                @if($service->excerpt)
                    <p class="text-lg text-gray-600 mb-6">{{ $service->excerpt }}</p>
                @endif
                <div class="prose prose-lg max-w-none">{!! $service->content !!}</div>
            </article>

            <aside>
                <div class="rounded-xl bg-gray-50 p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Dịch vụ khác</h3>
                    <ul class="space-y-2">
                        @foreach($others as $other)
                            <li>
                                <a href="{{ route('services.show', $other->slug) }}"
                                   class="text-gray-700 hover:text-[var(--brand)]">→ {{ $other->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact.index') }}"
                       class="mt-6 block rounded-md bg-[var(--brand)] px-4 py-3 text-center font-semibold text-white hover:opacity-90">
                        Tư vấn miễn phí
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
