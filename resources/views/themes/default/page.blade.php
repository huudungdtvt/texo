@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header :title="$page->title" :breadcrumbs="$breadcrumbs ?? []" />

    <article class="py-12">
        <div class="mx-auto max-w-4xl px-4 prose prose-lg max-w-none">
            {!! $page->content !!}
        </div>
    </article>
@endsection
