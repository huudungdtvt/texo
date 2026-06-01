@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header title="Dịch vụ" subtitle="Giải pháp tư vấn xây dựng toàn diện" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4">
            @if($services->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($services as $service)
                        <x-theme::service-card :service="$service" />
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500">Chưa có dịch vụ nào.</p>
            @endif
        </div>
    </section>
@endsection
