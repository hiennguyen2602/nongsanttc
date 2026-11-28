@extends('admin.layouts.app')
@section('title', 'Nội dung trang Nhà phân phối')
@section('page-title', 'Nội dung trang Nhà phân phối')
@section('breadcrumbs')
    @include('admin.partials.breadcrumb', ['items' => admin_breadcrumb([
        ['label' => 'Nội dung trang Nhà phân phối'],
    ])])
@endsection
@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-3xl text-sm leading-6 text-slate-600">
            Chỉnh sửa nội dung theo từng mục. Bố cục trang và biểu mẫu đăng ký được giữ cố định để đảm bảo hiển thị nhất quán trên máy tính và điện thoại.
        </p>
        <a href="{{ route('npp.index') }}" target="_blank" rel="noopener" class="btn btn-secondary">Xem trang Nhà phân phối</a>
    </div>

    <form method="POST" action="{{ route('admin.npp-page.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @foreach ($sections as $section)
            <details class="x_panel group mb-4" @if ($loop->first) open @endif>
                <summary class="x_title cursor-pointer list-none select-none justify-between gap-4 [&::-webkit-details-marker]:hidden">
                    <h2 class="inline">{{ $section['title'] }}</h2>
                    <svg class="h-5 w-5 shrink-0 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </summary>
                <div class="x_content">
                    <p class="mb-4 text-sm text-slate-500">{{ $section['description'] }}</p>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($section['keys'] as $key)
                            @php
                                $item = $settings->get($key);
                                if (! $item) {
                                    continue;
                                }
                                $value = old($key, $item->value);
                                if ($value === '' && isset($editorFallbacks[$key])) {
                                    $legacyValue = (string) ($settings->get($editorFallbacks[$key])?->value ?? '');
                                    $value = $legacyValue !== '' ? nl2br(e($legacyValue)) : '';
                                }
                                $isWide = $item->type === 'textarea'
                                    || $item->type === 'repeater'
                                    || in_array($key, ['npp_phone', 'npp_legal_founded_year'], true);
                            @endphp
                            <div class="mb-2 {{ $isWide ? 'md:col-span-2' : '' }}">
                                @if ($item->type === 'repeater' && isset($repeaterFields[$key]))
                                    @include('admin.settings.partials.npp-repeater', [
                                        'item' => $item,
                                        'fields' => $repeaterFields[$key],
                                    ])
                                @elseif (in_array($key, ['npp_hero_description_html', 'npp_about_story_html', 'npp_policy_content_html'], true))
                                    <label class="form-label">{{ $item->label }}</label>
                                    @include('admin.partials.rich-editor', [
                                        'name' => $key,
                                        'value' => $value,
                                    ])
                                    @error($key)
                                        <p class="field-error">{{ $message }}</p>
                                    @enderror
                                @else
                                    <label for="{{ $key }}" class="form-label">{{ $item->label }}</label>
                                    @if ($item->type === 'textarea')
                                        <textarea id="{{ $key }}" name="{{ $key }}" rows="4" class="form-control">{{ $value }}</textarea>
                                    @else
                                        <input id="{{ $key }}" type="text" name="{{ $key }}" value="{{ $value }}" class="form-control">
                                    @endif
                                    @error($key)
                                        <p class="field-error">{{ $message }}</p>
                                    @enderror
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </details>
        @endforeach

        <button type="submit" class="btn btn-primary">Lưu nội dung</button>
    </form>
@endsection
