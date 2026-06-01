@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header title="Tin tức" subtitle="Cập nhật hoạt động & kiến thức ngành" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4">
            @if($posts->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $post)
                        <x-theme::post-card :post="$post" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $posts->links() }}</div>
            @else
                <p class="text-center text-gray-500">Chưa có bài viết nào.</p>
            @endif
        </div>
    </section>
@endsection
