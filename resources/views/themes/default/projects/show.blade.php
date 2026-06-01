@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header :title="$project->name" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 grid gap-10 lg:grid-cols-3">
            <article class="lg:col-span-2">
                @if($project->featured_image)
                    <img src="{{ media($project->featured_image) }}" alt="{{ $project->name }}" class="mb-6 w-full rounded-xl object-cover">
                @endif
                @if($project->description)
                    <p class="text-lg text-gray-600 mb-6">{{ $project->description }}</p>
                @endif
                <div class="prose prose-lg max-w-none">{!! $project->content !!}</div>

                {{-- Thư viện ảnh --}}
                @if(!empty($project->gallery))
                    <div class="mt-8 grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($project->gallery as $img)
                            <img src="{{ media($img) }}" alt="{{ $project->name }}" class="rounded-lg object-cover aspect-square">
                        @endforeach
                    </div>
                @endif
            </article>

            <aside class="space-y-6">
                <div class="rounded-xl bg-gray-50 p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Thông tin dự án</h3>
                    <dl class="space-y-3 text-sm">
                        @if($project->investor)<div><dt class="text-gray-500">Chủ đầu tư</dt><dd class="font-medium">{{ $project->investor }}</dd></div>@endif
                        @if($project->location)<div><dt class="text-gray-500">Địa điểm</dt><dd class="font-medium">{{ $project->location }}</dd></div>@endif
                        @if($project->scope)<div><dt class="text-gray-500">Hạng mục</dt><dd class="font-medium">{{ $project->scope }}</dd></div>@endif
                        @if($project->year)<div><dt class="text-gray-500">Năm thực hiện</dt><dd class="font-medium">{{ $project->year }}</dd></div>@endif
                    </dl>
                </div>
            </aside>
        </div>

        @if($related->isNotEmpty())
            <div class="mx-auto max-w-7xl px-4 mt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Dự án liên quan</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($related as $r)
                        <x-theme::project-card :project="$r" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
