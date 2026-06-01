@extends('theme::layouts.app')

@section('content')
    <x-theme::page-header title="Liên hệ" subtitle="Hãy để lại thông tin, chúng tôi sẽ phản hồi sớm nhất" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 grid gap-10 lg:grid-cols-2">
            {{-- Thông tin liên hệ --}}
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ setting('company_name', setting('site_name', 'TEXO')) }}</h2>
                <ul class="space-y-4 text-gray-700">
                    @if($a = setting('contact_address'))<li>📍 {{ $a }}</li>@endif
                    @if($p = setting('contact_phone'))<li>📞 {{ $p }}</li>@endif
                    @if($e = setting('contact_email'))<li>✉️ {{ $e }}</li>@endif
                    @if($h = setting('working_hours'))<li>🕒 {{ $h }}</li>@endif
                </ul>
                @if($map = setting('map_embed'))
                    <div class="mt-6 aspect-video overflow-hidden rounded-xl">{!! $map !!}</div>
                @endif
            </div>

            {{-- Form liên hệ --}}
            <div class="rounded-xl bg-gray-50 p-6 md:p-8">
                @if(session('contact_success'))
                    <div class="mb-6 rounded-md bg-green-100 px-4 py-3 text-green-800">
                        {{ session('contact_success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Họ tên *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]">
                            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]">
                            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tiêu đề</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nội dung *</label>
                        <textarea name="message" rows="5" required
                                  class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit"
                            class="rounded-md bg-[var(--brand)] px-6 py-3 font-semibold text-white hover:opacity-90">
                        Gửi liên hệ
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
