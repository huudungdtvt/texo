@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header :title="$post->title" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-3xl px-4">
            <div class="mb-6 text-sm text-gray-500">
                @if($post->category)<span class="font-semibold text-[var(--brand)]">{{ $post->category->name }}</span> ·@endif
                @if($post->published_at){{ $post->published_at->format('d/m/Y') }}@endif
            </div>
            @if($post->featured_image)
                <img src="{{ media($post->featured_image) }}" alt="{{ $post->title }}" class="mb-8 w-full rounded-xl object-cover">
            @endif
            <article class="prose prose-lg max-w-none">{!! $post->content !!}</article>
        </div>

        @if($related->isNotEmpty())
            <div class="mx-auto max-w-7xl px-4 mt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Bài viết liên quan</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($related as $r)
                        <x-theme::post-card :post="$r" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
