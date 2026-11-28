@extends('store.layouts.app')

@section('title', 'Về chúng tôi — ' . store_setting('name'))
@section('meta_description', seo_meta_description(store_setting('about_meta_description')))
@section('canonical', route('about', absolute: true))

@push('json-ld')
    @include('partials.seo.breadcrumb', ['crumbs' => [
        ['name' => 'Trang chủ', 'url' => route('home', absolute: true)],
        ['name' => 'Về chúng tôi', 'url' => route('about', absolute: true)],
    ]])
@endpush

@section('content')
    @php
        $aboutMainUrl = store_media_url($aboutPage['heroImage']);
        $aboutSmallUrl = store_media_url($aboutPage['missionImage']);
    @endphp

    {{-- Hero nhỏ --}}
    <section class="relative flex min-h-[40vh] items-center justify-center overflow-hidden {{ $aboutMainUrl ? '' : 'bg-brand-dark' }}">
        @if ($aboutMainUrl)
            <img src="{{ $aboutMainUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        @endif
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 store-container text-center text-white">
            @if ($aboutPage['heroEyebrow'] !== '')
                <p class="font-display mb-2 italic text-amber-200/90">{{ $aboutPage['heroEyebrow'] }}</p>
            @endif
            @if ($aboutPage['heroTitle'] !== '')
                <h1 class="text-3xl font-bold sm:text-4xl">{{ $aboutPage['heroTitle'] }}</h1>
            @endif
        </div>
    </section>

    <section class="py-16 lg:py-24">
        <div class="store-container grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div>
                @if ($aboutPage['missionTitle'] !== '')
                    <h2 class="mb-4 text-2xl font-bold text-slate-900">{{ $aboutPage['missionTitle'] }}</h2>
                @endif
                @foreach ($missionParagraphs as $paragraph)
                    <p class="{{ $loop->last ? '' : 'mb-4' }} text-slate-600 leading-relaxed">{{ $paragraph }}</p>
                @endforeach
            </div>
            @if ($aboutSmallUrl)
                <img src="{{ $aboutSmallUrl }}" alt="Nông trại" class="aspect-[4/3] w-full rounded-xl object-cover shadow-lg">
            @else
                <div class="aspect-[4/3] w-full overflow-hidden rounded-xl shadow-lg ring-1 ring-slate-200/50">
                    @include('store.partials.media-placeholder')
                </div>
            @endif
        </div>
    </section>

    <section class="bg-slate-50 py-16">
        <div class="store-container text-center">
            @if ($aboutPage['valuesTitle'] !== '')
                <h2 class="mb-10 text-2xl font-bold text-slate-900">{{ $aboutPage['valuesTitle'] }}</h2>
            @endif
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                @foreach ($coreValues as $coreValue)
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 text-brand">
                            @include('store.partials.core-value-icon', ['icon' => $coreValue['icon']])
                        </div>
                        <h3 class="mb-2 font-bold text-slate-800">{{ $coreValue['title'] }}</h3>
                        <p class="text-sm text-slate-600">{{ $coreValue['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
