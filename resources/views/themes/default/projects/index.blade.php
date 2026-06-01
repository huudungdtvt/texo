@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header title="Dự án" subtitle="Các công trình tiêu biểu TEXO đã triển khai" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4">
            @if($projects->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($projects as $project)
                        <x-theme::project-card :project="$project" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $projects->links() }}</div>
            @else
                <p class="text-center text-gray-500">Chưa có dự án nào.</p>
            @endif
        </div>
    </section>
@endsection
