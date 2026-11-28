@extends('store.layouts.app')

@section('title', seo_entity_title($policy->title, null, store_setting('name')))
@section('meta_description', seo_entity_description($policy->content))
@section('canonical', route('policies.show', $policy->slug, absolute: true))

@push('json-ld')
    @include('partials.seo.breadcrumb', ['crumbs' => [
        ['name' => 'Trang chủ', 'url' => route('home', absolute: true)],
        ['name' => 'Chính sách', 'url' => route('home', absolute: true) . '#chinh-sach'],
        ['name' => $policy->title, 'url' => route('policies.show', $policy->slug, absolute: true)],
    ]])
@endpush

@section('content')
    <article class="store-container store-container--article py-10 sm:py-14">
        <nav class="mb-6 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-brand">Trang chủ</a>
            <span class="mx-2">/</span>
            <span>Chính sách</span>
        </nav>

        <h1 class="mb-8 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $policy->title }}</h1>
        @include('partials.rich-content', ['html' => $policy->content])
    </article>
@endsection
