@extends('store.layouts.app')

@section('title', ($settings->get('npp_meta_title') ?: 'Nhà phân phối') . ' — ' . store_setting('name'))
@section('meta_description', $settings->get('npp_meta_description') ?: 'Tìm hiểu về xưởng sản xuất, sản phẩm và cơ hội hợp tác Nhà phân phối cùng ' . store_setting('name') . '.')
@section('canonical', route('npp.index', absolute: true))
@section('main_class', 'pb-0')

@php
    $aboutParagraphs = array_values(array_filter(
        preg_split('/\R\s*\R/u', trim((string) $settings->get('npp_about_story', ''))) ?: [],
        static fn (string $paragraph) => trim($paragraph) !== '',
    ));
    $aboutStory = $settings->get('npp_about_story_html');
    $heroDescription = $settings->get('npp_hero_description_html');
    $policyContent = $settings->get('npp_policy_content_html');
    $legalDetails = [
        'Tên pháp nhân' => $settings->get('npp_legal_company'),
        'Mã số thuế' => $settings->get('npp_legal_tax_id'),
        'Người đại diện' => $settings->get('npp_legal_representative'),
        'Năm thành lập' => $settings->get('npp_legal_founded_year'),
    ];
    $hasLegalDetails = collect($legalDetails)->contains(fn ($value) => filled($value));
@endphp

@section('content')
    <section id="npp-hero" class="overflow-hidden bg-brand-dark text-white">
        <div class="store-container grid gap-10 py-12 sm:py-16 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:py-20">
            <div class="max-w-2xl">
                <p class="mb-4 inline-flex rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-orange-200">
                    {{ $settings->get('npp_hero_label', 'Nhà sản xuất trực tiếp') }}
                </p>
                <h1 class="font-display text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">
                    {{ $settings->get('npp_hero_title', 'Đồng hành cùng Nhà phân phối') }}
                </h1>
                @if (filled($heroDescription))
                    <div class="npp-rich-content prose prose-invert mt-5 max-w-xl text-white/75 sm:prose-lg">
                        {!! $heroDescription !!}
                    </div>
                @elseif (filled($settings->get('npp_hero_description')))
                    <p class="mt-5 max-w-xl text-base leading-7 text-white/75 sm:text-lg">
                        {{ $settings->get('npp_hero_description') }}
                    </p>
                @endif
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#npp-registration" class="rounded bg-orange-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-black/10 transition hover:bg-orange-600">
                        {{ $settings->get('npp_hero_primary_button') ?: 'Nhận catalogue & bảng giá' }}
                    </a>
                    <a href="#npp-products" class="rounded border border-white/40 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        {{ $settings->get('npp_hero_secondary_button') ?: 'Xem danh mục sản phẩm' }}
                    </a>
                </div>
            </div>

            <div class="grid min-h-64 grid-cols-3 gap-3 sm:min-h-80">
                @forelse ($content['npp_hero_images'] as $image)
                    <figure class="{{ $loop->first ? 'col-span-2 row-span-2' : '' }} overflow-hidden rounded-xl bg-white/10">
                        <img src="{{ store_media_url($image['image'], $loop->first ? 'large' : 'medium') }}"
                             alt="{{ $image['caption'] ?: 'Xưởng sản xuất MIVI FOOD' }}"
                             class="h-full min-h-32 w-full object-cover"
                             @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </figure>
                @empty
                    <div class="col-span-3 flex items-center justify-center rounded-xl border border-dashed border-white/25 bg-white/5 px-6 text-center text-sm text-white/60">
                        {{ $settings->get('npp_hero_images_empty_message') ?: 'Ảnh xưởng sẽ hiển thị tại đây sau khi được tải lên.' }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @if (count($content['npp_stats']))
        <section class="border-b border-slate-200 bg-white">
            <div class="store-container grid grid-cols-2 gap-4 py-7 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($content['npp_stats'] as $stat)
                    <div class="rounded-lg bg-slate-50 px-4 py-5 text-center">
                        <p class="font-display text-2xl font-bold text-brand sm:text-3xl">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-xs font-medium leading-5 text-slate-600 sm:text-sm">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section id="npp-about" class="store-container scroll-mt-24 py-14 sm:py-20">
        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $settings->get('npp_about_label') ?: 'Về xưởng' }}</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-slate-900 sm:text-4xl">
                    {{ $settings->get('npp_about_title', 'Về xưởng MIVI FOOD') }}
                </h2>
                @if (filled($aboutStory))
                    <div class="npp-rich-content prose prose-slate mt-5 max-w-none">
                        {!! $aboutStory !!}
                    </div>
                @else
                    @foreach ($aboutParagraphs as $paragraph)
                        <p class="mt-5 leading-7 text-slate-600">{{ trim($paragraph) }}</p>
                    @endforeach
                @endif
            </div>

            @if (count($content['npp_trust_cards']))
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($content['npp_trust_cards'] as $card)
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-full bg-green-50 text-brand">
                                @switch($card['icon'] ?? '')
                                    @case('factory')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21V8l6 3V8l6 3V5l6 3v13H3Zm4-4h2m3 0h2m3 0h2"/></svg>
                                        @break
                                    @case('leaf')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 4c-8 0-13 3-13 9a5 5 0 0 0 5 5c6 0 9-6 8-14ZM4 21c2-5 5-8 10-11"/></svg>
                                        @break
                                    @case('shield')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8 3v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6l8-3Zm-3 9 2 2 4-4"/></svg>
                                        @break
                                    @default
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                @endswitch
                            </div>
                            <h3 class="font-semibold text-slate-900">{{ $card['title'] }}</h3>
                            @if (filled($card['description'] ?? null))
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $card['description'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section id="npp-process" class="scroll-mt-24 bg-slate-50 py-14 sm:py-20">
        <div class="store-container">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $settings->get('npp_process_label') ?: 'Minh bạch trong sản xuất' }}</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-slate-900 sm:text-4xl">{{ $settings->get('npp_process_title', 'Quy trình sản xuất') }}</h2>
            </div>
            @if (count($content['npp_process_steps']))
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($content['npp_process_steps'] as $step)
                        <article class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                            @if (filled($step['image'] ?? null))
                                <img src="{{ store_media_url($step['image'], 'medium') }}" alt="{{ $step['title'] }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            @endif
                            <div class="p-5">
                                <span class="text-xs font-bold uppercase tracking-wider text-brand">Công đoạn {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-2 font-semibold text-slate-900">{{ $step['title'] }}</h3>
                                @if (filled($step['description'] ?? null))
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $step['description'] }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-8 text-center text-sm text-slate-500">{{ $settings->get('npp_process_empty_message') ?: 'Thông tin các công đoạn sẽ được cập nhật.' }}</p>
            @endif
        </div>
    </section>

    <section id="npp-products" class="store-container scroll-mt-32 py-14 sm:py-20" x-data="{ category: '' }">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $settings->get('npp_products_label') ?: 'Danh mục hợp tác' }}</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-slate-900 sm:text-4xl">{{ $settings->get('npp_products_title', 'Danh mục sản phẩm') }}</h2>
            </div>
            @if ($categories->isNotEmpty())
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="rounded-full px-4 py-2 text-sm font-semibold" :class="category === '' ? 'bg-brand text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" @click="category = ''">Tất cả</button>
                    @foreach ($categories as $category)
                        <button type="button" class="rounded-full px-4 py-2 text-sm font-medium" :class="category === @js((string) $category->id) ? 'bg-brand text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" @click="category = @js((string) $category->id)">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($products->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    @php $productDescription = trim(strip_tags((string) $product->description)); @endphp
                    <article x-show="category === '' || category === @js((string) $product->category_id)" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        @if ($product->image)
                            <img src="{{ store_media_url($product->image, 'large') }}" alt="{{ $product->name }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
                        @endif
                        <div class="p-5">
                            @if ($product->npp_label)
                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-brand">{{ $product->npp_label }}</span>
                            @endif
                            <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $product->name }}</h3>
                            @if ($productDescription !== '')
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($productDescription, 180) }}</p>
                            @endif
                            <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                                @if ($product->packaging_spec)
                                    <div class="flex gap-2"><dt class="shrink-0 font-semibold text-slate-700">Quy cách:</dt><dd class="text-slate-600">{{ $product->packaging_spec }}</dd></div>
                                @endif
                                @if ($product->carton_spec)
                                    <div class="flex gap-2"><dt class="shrink-0 font-semibold text-slate-700">Quy cách thùng:</dt><dd class="text-slate-600">{{ $product->carton_spec }}</dd></div>
                                @endif
                                @if ($product->shelf_life)
                                    <div class="flex gap-2"><dt class="shrink-0 font-semibold text-slate-700">Hạn sử dụng:</dt><dd class="text-slate-600">{{ $product->shelf_life }}</dd></div>
                                @endif
                            </dl>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="mt-8 rounded-xl bg-slate-50 p-8 text-center text-slate-500">{{ $settings->get('npp_products_empty_message') ?: 'Chưa có sản phẩm được bật hiển thị trong danh mục Nhà phân phối.' }}</p>
        @endif
        <p class="mt-5 text-xs text-slate-500">{{ $settings->get('npp_products_note') ?: 'Trang dành cho đối tác phân phối; không hiển thị giá bán lẻ hoặc chức năng mua hàng.' }}</p>
    </section>

    <section id="npp-certifications" class="scroll-mt-24 bg-brand-dark py-14 text-white sm:py-20">
        <div class="store-container">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-200">{{ $settings->get('npp_certifications_label') ?: 'Hồ sơ năng lực' }}</p>
                <h2 class="mt-3 font-display text-3xl font-bold sm:text-4xl">{{ $settings->get('npp_certifications_title') ?: 'Chứng nhận & pháp lý' }}</h2>
            </div>

            @if (count($content['npp_certifications']))
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($content['npp_certifications'] as $certificate)
                        <article class="overflow-hidden rounded-xl bg-white text-slate-800">
                            @if (filled($certificate['image'] ?? null))
                                <a href="{{ store_media_url($certificate['image'], 'original') }}" target="_blank" rel="noopener" aria-label="Phóng to {{ $certificate['title'] ?: 'chứng nhận' }}">
                                    <img src="{{ store_media_url($certificate['image'], 'medium') }}" alt="{{ $certificate['title'] ?: 'Chứng nhận MIVI FOOD' }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                                </a>
                            @endif
                            <div class="p-4">
                                @if (filled($certificate['title'] ?? null))
                                    <h3 class="font-bold">{{ $certificate['title'] }}</h3>
                                @endif
                                @foreach (['Số hiệu' => 'reference', 'Ngày cấp' => 'issued_at', 'Cơ quan cấp' => 'authority'] as $label => $field)
                                    @if (filled($certificate[$field] ?? null))
                                        <p class="mt-2 text-sm text-slate-600"><span class="font-semibold">{{ $label }}:</span> {{ $certificate[$field] }}</p>
                                    @endif
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-8 text-center text-sm text-white/65">{{ $settings->get('npp_certifications_empty_message') ?: 'Thông tin chứng nhận sẽ được cập nhật.' }}</p>
            @endif

            @if ($hasLegalDetails)
                <div class="mt-10 rounded-xl border border-white/15 bg-white/5 p-5 sm:p-7">
                    <h3 class="text-lg font-bold">{{ $settings->get('npp_legal_title') ?: 'Thông tin pháp nhân' }}</h3>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($legalDetails as $label => $value)
                            @if (filled($value))
                                <div><dt class="text-xs text-white/60">{{ $label }}</dt><dd class="mt-1 font-semibold">{{ $value }}</dd></div>
                            @endif
                        @endforeach
                    </dl>
                </div>
            @endif
        </div>
    </section>

    <section id="npp-materials" class="store-container scroll-mt-24 py-14 sm:py-20">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $settings->get('npp_materials_label') ?: 'Nguồn gốc nguyên liệu' }}</p>
            <h2 class="mt-3 font-display text-3xl font-bold text-slate-900 sm:text-4xl">{{ $settings->get('npp_materials_title', 'Vùng nguyên liệu') }}</h2>
        </div>
        @if (count($content['npp_materials']))
            <div class="mt-10 grid gap-5 md:grid-cols-2">
                @foreach ($content['npp_materials'] as $material)
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        @if (filled($material['image'] ?? null))
                            <img src="{{ store_media_url($material['image'], 'large') }}" alt="{{ $material['title'] ?: 'Vùng nguyên liệu' }}" class="aspect-[16/9] w-full object-cover" loading="lazy">
                        @endif
                        <div class="p-5">
                            @if (filled($material['title'] ?? null))
                                <h3 class="text-lg font-bold text-slate-900">{{ $material['title'] }}</h3>
                            @endif
                            @if (filled($material['description'] ?? null))
                                <p class="mt-2 leading-7 text-slate-600">{{ $material['description'] }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="mt-8 text-center text-sm text-slate-500">{{ $settings->get('npp_materials_empty_message') ?: 'Thông tin vùng nguyên liệu sẽ được cập nhật.' }}</p>
        @endif
    </section>

    <section class="bg-orange-50 py-12 sm:py-16">
        <div class="store-container flex flex-col gap-5 rounded-2xl bg-brand px-6 py-8 text-white sm:flex-row sm:items-center sm:justify-between sm:px-10 sm:py-10">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold">{{ $settings->get('npp_policy_title', 'Chính sách hợp tác Nhà phân phối') }}</h2>
                @if (filled($policyContent))
                    <div class="npp-rich-content prose prose-invert mt-3 max-w-none text-white/80">
                        {!! $policyContent !!}
                    </div>
                @elseif (filled($settings->get('npp_policy_content')))
                    <p class="mt-3 leading-7 text-white/80">{{ $settings->get('npp_policy_content') }}</p>
                @endif
            </div>
            <a href="#npp-registration" class="inline-flex shrink-0 justify-center rounded bg-white px-5 py-3 text-sm font-bold text-brand transition hover:bg-orange-50">
                {{ $settings->get('npp_policy_button', 'Đặt lịch tư vấn') }}
            </a>
        </div>
    </section>

    <section id="npp-registration" class="scroll-mt-24 bg-slate-50 py-14 sm:py-20">
        <div class="store-container grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $settings->get('npp_registration_label') ?: 'Hợp tác cùng MIVI FOOD' }}</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-slate-900 sm:text-4xl">{{ $settings->get('npp_registration_title') ?: 'Đăng ký Nhà phân phối' }}</h2>
                <p class="mt-4 leading-7 text-slate-600">{{ $settings->get('npp_registration_description') ?: 'Để lại thông tin, đội ngũ MIVI FOOD sẽ liên hệ trao đổi về sản phẩm và nhu cầu hợp tác.' }}</p>

                <div class="mt-6 space-y-3 text-sm text-slate-700">
                    @if (store_setting('npp_address'))
                        <p><span class="font-semibold">Địa chỉ xưởng:</span> {{ store_setting('npp_address') }}</p>
                    @endif
                    @if (store_setting('npp_phone'))
                        <p><span class="font-semibold">Hotline NPP:</span> <a class="text-brand hover:underline" href="tel:{{ preg_replace('/\s+/', '', store_setting('npp_phone')) }}">{{ store_setting('npp_phone') }}</a></p>
                    @endif
                    @if (store_setting('email'))
                        <p><span class="font-semibold">Email:</span> <a class="text-brand hover:underline" href="mailto:{{ store_setting('email') }}">{{ store_setting('email') }}</a></p>
                    @endif
                </div>

                @if (store_setting('google_maps_embed'))
                    <div class="npp-map mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
                        {!! store_setting('google_maps_embed') !!}
                    </div>
                @endif
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('npp.store') }}" class="space-y-5">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="npp-name" class="mb-1.5 block text-sm font-semibold text-slate-800">Họ và tên <span class="text-red-600">*</span></label>
                            <input id="npp-name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="npp-phone" class="mb-1.5 block text-sm font-semibold text-slate-800">Số điện thoại / Zalo <span class="text-red-600">*</span></label>
                            <input id="npp-phone" name="phone" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="npp-company" class="mb-1.5 block text-sm font-semibold text-slate-800">Tên công ty / cửa hàng</label>
                            <input id="npp-company" name="company" value="{{ old('company') }}" maxlength="255" autocomplete="organization" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                            @error('company')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="npp-province" class="mb-1.5 block text-sm font-semibold text-slate-800">Khu vực phân phối <span class="text-red-600">*</span></label>
                            <select id="npp-province" name="province" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                                <option value="">Chọn tỉnh/thành</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>
                                @endforeach
                            </select>
                            @error('province')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="npp-channel" class="mb-1.5 block text-sm font-semibold text-slate-800">Kênh bán chính <span class="text-red-600">*</span></label>
                            <select id="npp-channel" name="sales_channel" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                                <option value="">Chọn kênh bán</option>
                                @foreach ($salesChannels as $channel)
                                    <option value="{{ $channel }}" @selected(old('sales_channel') === $channel)>{{ $channel }}</option>
                                @endforeach
                            </select>
                            @error('sales_channel')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="npp-need" class="mb-1.5 block text-sm font-semibold text-slate-800">Nhu cầu <span class="text-red-600">*</span></label>
                            <select id="npp-need" name="need" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                                <option value="">Chọn nhu cầu</option>
                                @foreach ($needs as $need)
                                    <option value="{{ $need }}" @selected(old('need') === $need)>{{ $need }}</option>
                                @endforeach
                            </select>
                            @error('need')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="npp-notes" class="mb-1.5 block text-sm font-semibold text-slate-800">Ghi chú</label>
                        <textarea id="npp-notes" name="notes" rows="4" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">{{ old('notes') }}</textarea>
                        @error('notes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-brand px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-dark sm:w-auto">
                        Gửi đăng ký hợp tác
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
