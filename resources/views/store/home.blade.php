@extends('store.layouts.app')

@section('title', store_setting('name') . ' — ' . store_setting('tagline'))
@section('meta_description', seo_meta_description(store_setting('tagline')))
@section('canonical', route('home', absolute: true))
@section('main_class', 'pb-0')

@push('json-ld')
    @include('partials.seo.json-ld', ['data' => array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => store_setting('name'),
        'url' => route('home', absolute: true),
        'description' => store_setting('tagline'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => route('products.index', ['q' => '{search_term_string}'], absolute: true),
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ], fn ($value) => $value !== null && $value !== '')])
@endpush

@push('head')
    @if ($heroDesktopUrl = store_media_url(store_setting('hero_desktop')))
        <link rel="preload" as="image" href="{{ $heroDesktopUrl }}">
    @endif
@endpush

@section('content')
    {{-- Hero — parallax + entrance animation --}}
    @php
        $heroDesktop = store_setting('hero_desktop');
        $heroMobile = store_setting('hero_mobile') ?: $heroDesktop;
        $heroDesktopUrl = store_media_url($heroDesktop);
        $heroMobileUrl = store_media_url($heroMobile);
        $aboutMainUrl = store_media_url(store_setting('about_main'));
        $aboutSmallUrl = store_media_url(store_setting('about_small'));
    @endphp
    <section
        x-data="heroSection()"
        class="hero-section relative flex min-h-[75vh] items-center justify-center overflow-hidden lg:min-h-[90vh]{{ $heroDesktopUrl ? '' : ' hero-section--placeholder' }}"
    >
        @if ($heroDesktopUrl)
        <div
            class="hero-section__media absolute inset-0 scale-105 will-change-transform"
            :style="`transform: translateY(${parallax}px) scale(1.05)`"
        >
            <picture>
                @if ($heroMobileUrl && $heroMobileUrl !== $heroDesktopUrl)
                    <source media="(max-width: 767px)" srcset="{{ $heroMobileUrl }}">
                @endif
                <img
                    src="{{ $heroDesktopUrl }}"
                    alt="{{ store_setting('name') }}"
                    class="hero-section__image h-full w-full object-cover object-center"
                    fetchpriority="high"
                    decoding="async"
                >
            </picture>
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/70" aria-hidden="true"></div>
        @endif

        <div class="relative z-10 store-container store-container--hero text-center text-white">
            <div class="hero-animate hero-animate-delay-3 flex flex-wrap justify-center gap-3">
                <a href="{{ route('products.index') }}" class="group inline-flex items-center gap-2 rounded-full bg-harvest px-7 py-3.5 text-sm font-semibold uppercase tracking-wide text-white shadow-lg shadow-harvest/30 transition hover:bg-harvest-dark hover:shadow-xl">
                    Khám phá sản phẩm
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('about') }}" class="rounded-full border-2 border-white/70 px-7 py-3.5 text-sm font-semibold uppercase tracking-wide text-white backdrop-blur-sm transition hover:border-white hover:bg-white/10">
                    Câu chuyện thương hiệu
                </a>
            </div>
        </div>

        {{-- Scroll hint --}}
        <a href="#noi-dung" class="scroll-hint absolute bottom-8 left-1/2 z-10 flex -translate-x-1/2 flex-col items-center gap-1 text-white/70 transition hover:text-white">
            <span class="text-[10px] uppercase tracking-[0.2em]">Cuộn xuống</span>
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </a>
    </section>

    @if (count($homeStats) > 0)
        @php
            $homeStatsCount = count($homeStats);
            $homeStatsDesktopColumns = min($homeStatsCount, 4);
            $homeStatsMobileRowsWithBorder = $homeStatsCount - ($homeStatsCount % 2 === 0 ? 2 : 1);
        @endphp
        <section id="noi-dung" class="scroll-section relative z-10 -mt-1 border-b border-brand/10 bg-white shadow-[0_-20px_40px_-20px_rgba(47,115,72,0.15)]">
            <div
                class="store-container home-stats-grid py-6 sm:py-10"
                style="--home-stats-mobile-columns: {{ min($homeStatsCount, 2) }}; --home-stats-desktop-columns: {{ $homeStatsDesktopColumns }};"
                data-reveal-group
            >
                @foreach ($homeStats as $stat)
                    @php
                        $hasMobileRightBorder = $loop->iteration % 2 === 1 && ! $loop->last;
                        $hasMobileBottomBorder = $loop->iteration <= $homeStatsMobileRowsWithBorder;
                        $hasDesktopLeftBorder = ($loop->iteration - 1) % $homeStatsDesktopColumns !== 0;
                    @endphp
                    <div
                        x-data="statCounter({{ $stat['value'] }})"
                        data-stat-suffix="{{ $stat['suffix'] }}"
                        data-reveal="fade-up"
                        class="home-stats-item {{ $hasMobileRightBorder ? 'home-stats-item--mobile-right' : '' }} {{ $hasMobileBottomBorder ? 'home-stats-item--mobile-bottom' : '' }} {{ $hasDesktopLeftBorder ? 'home-stats-item--desktop-left' : '' }}"
                    >
                        <p class="text-[1.75rem] font-bold leading-tight text-brand sm:text-3xl" x-text="current + suffix">0</p>
                        <p class="mt-1 text-xs leading-snug text-slate-500 sm:text-sm">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Giới thiệu --}}
    <section class="scroll-section overflow-hidden bg-white py-20 lg:py-28">
        <div class="store-container grid grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <div data-reveal="fade-left" class="relative">
                <div data-reveal="zoom-in" data-reveal-delay="200" class="absolute -left-4 -top-4 h-24 w-24 rounded-full bg-brand-muted lg:-left-8 lg:-top-8 lg:h-32 lg:w-32"></div>
                @if ($aboutMainUrl)
                    <img
                        src="{{ $aboutMainUrl }}"
                        alt="Nông dân MIVI FOOD"
                        class="relative aspect-[4/5] w-full rounded-2xl object-cover shadow-2xl ring-1 ring-slate-200/50"
                        loading="lazy"
                        decoding="async"
                    >
                @else
                    <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl shadow-2xl ring-1 ring-slate-200/50">
                        @include('store.partials.media-placeholder')
                    </div>
                @endif
                @if ($aboutSmallUrl)
                    <img
                        src="{{ $aboutSmallUrl }}"
                        alt="Thu hoạch"
                        class="absolute -bottom-6 -right-4 hidden w-40 rounded-xl object-cover shadow-xl ring-4 ring-white sm:block lg:-right-8 lg:w-52"
                        loading="lazy"
                        decoding="async"
                    >
                @endif
                @if ($homeAbout['badgeValue'] !== '' || $homeAbout['badgeLabel'] !== '')
                    <div data-reveal="zoom-in" data-reveal-delay="400" class="absolute -bottom-4 left-4 rounded-xl bg-brand px-4 py-3 text-white shadow-lg lg:-bottom-6 lg:left-8">
                        @if ($homeAbout['badgeValue'] !== '')
                            <p class="text-2xl font-bold">{{ $homeAbout['badgeValue'] }}</p>
                        @endif
                        @if ($homeAbout['badgeLabel'] !== '')
                            <p class="text-xs text-white/85">{{ $homeAbout['badgeLabel'] }}</p>
                        @endif
                    </div>
                @endif
            </div>
            <div data-reveal="fade-right" class="lg:pl-4">
                @if ($homeAbout['eyebrow'] !== '')
                    <span class="mb-3 inline-block rounded-full bg-brand-muted px-4 py-1 text-xs font-semibold uppercase tracking-wider text-brand">{{ $homeAbout['eyebrow'] }}</span>
                @endif
                @if ($homeAbout['kicker'] !== '')
                    <p class="font-display mb-2 text-lg italic text-brand">{{ $homeAbout['kicker'] }}</p>
                @endif
                @if ($homeAbout['title'] !== '')
                    <h2 class="mb-5 text-2xl font-bold text-slate-900 sm:text-4xl">{{ $homeAbout['title'] }}</h2>
                @endif
                @foreach ($aboutDescription as $paragraph)
                    <p class="{{ $loop->last ? 'mb-8' : 'mb-4' }} whitespace-pre-line leading-relaxed text-slate-600">{{ $paragraph }}</p>
                @endforeach
                @if (count($aboutCommitments) > 0)
                    <ul class="mb-8 space-y-3" data-reveal-group>
                        @foreach ($aboutCommitments as $item)
                            <li data-reveal="fade-left" class="flex items-center gap-3 text-sm text-slate-700">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($homeAbout['buttonText'] !== '')
                    <a href="{{ route('about') }}" class="group inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white shadow-md transition hover:bg-brand-dark hover:shadow-lg">
                        {{ $homeAbout['buttonText'] }}
                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Sản phẩm --}}
    <section id="san-pham" class="scroll-section bg-gradient-to-b from-brand-muted/50 to-slate-50 pt-20 pb-8 lg:pt-20 lg:pb-10">
        <div class="store-container">
            <div data-reveal="fade-up" class="mb-10 flex items-end justify-between">
                <div>
                    <span data-reveal="line" data-reveal-delay="300" class="mb-2 inline-block h-1 w-10 rounded-full bg-harvest"></span>
                    <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">Top sản phẩm bán chạy</h2>
                    <p class="mt-2 text-sm text-slate-500">Được khách hàng yêu thích nhất tuần này</p>
                </div>
                <a href="{{ route('products.index') }}" class="hidden rounded-full border border-brand/30 px-5 py-2 text-sm font-semibold text-brand transition hover:bg-brand hover:text-white sm:inline-flex sm:items-center sm:gap-1">
                    Xem tất cả
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="product-grid-equal grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 lg:gap-6" data-reveal-group>
                @foreach ($featuredProducts as $product)
                    <div data-reveal="zoom-in" class="h-full">
                        @include('store.partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>

            <div data-reveal="fade-up" data-reveal-delay="200" class="mt-10 text-center sm:hidden">
                <a href="{{ route('products.index') }}" class="inline-block rounded-full bg-brand px-8 py-3 text-sm font-semibold text-white shadow-md hover:bg-brand-dark">
                    Xem tất cả sản phẩm
                </a>
            </div>
        </div>
    </section>

    {{-- Banner CTA — không dùng data-reveal (Safari/iPad hay bị opacity:0) --}}
    @if ($banners->isNotEmpty())
        <section class="banner-cta-section scroll-section bg-slate-50 pt-10 pb-8 lg:pt-12 lg:pb-10">
            <div class="store-container">
                <div class="mb-10 text-center">
                    <span class="mb-2 inline-block rounded-full bg-brand/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand">Khám phá</span>
                </div>
                <div class="banner-cta-grid grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-6">
                    @foreach ($banners as $banner)
                        @php
                            $bannerMobile = store_media_url($banner->image_mobile ?: $banner->image);
                            $bannerDesktop = store_media_url($banner->image);
                        @endphp
                        <a
                            href="{{ $banner->link ?? '#' }}"
                            class="banner-cta-card group relative overflow-hidden rounded-2xl bg-slate-200 shadow-md ring-1 ring-black/5"
                        >
                            <img
                                src="{{ $bannerDesktop }}"
                                @if ($bannerMobile && $bannerMobile !== $bannerDesktop)
                                    srcset="{{ $bannerMobile }} 768w, {{ $bannerDesktop }} 1200w"
                                    sizes="(max-width: 1023px) 100vw, 600px"
                                @endif
                                alt="{{ $banner->title }}"
                                class="banner-cta-card__img object-cover transition duration-700 ease-out group-hover:scale-105"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                decoding="async"
                            >
                            <div class="banner-cta-card__overlay pointer-events-none bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-brand-dark/10 transition duration-500 group-hover:from-brand-dark" aria-hidden="true"></div>
                            <div class="banner-cta-card__body pointer-events-none p-6 sm:p-8">
                                <h3 class="text-xl font-bold text-white transition group-hover:translate-x-0.5 sm:text-2xl">{{ $banner->title }}</h3>
                                @if ($banner->subtitle)
                                    <p class="mt-2 max-w-md text-sm leading-relaxed text-white/90">{{ $banner->subtitle }}</p>
                                @endif
                                <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-harvest">
                                    Khám phá ngay
                                    <svg class="h-3.5 w-3.5 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($promotions->isNotEmpty())
    {{-- Khuyến mãi --}}
    <section class="scroll-section border-y border-slate-100 bg-white py-16">
        <div class="store-container">
            <div data-reveal="fade-up" class="mb-8 text-center">
                <span class="mb-2 inline-block rounded-full bg-harvest/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-harvest-dark">Ưu đãi</span>
                <span data-reveal="line" data-reveal-delay="250" class="mx-auto mt-4 block h-0.5 w-16 rounded-full bg-brand/30"></span>
                <h2 class="mt-4 text-2xl font-bold text-slate-900">Khuyến mãi dành cho bạn</h2>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" data-reveal-group>
                @foreach ($promotions as $promo)
                    <div data-reveal="fade-up" class="promo-card rounded-xl border border-slate-200 bg-white p-5">
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-brand-muted text-brand">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                        </div>
                        <p class="font-semibold text-brand">{{ $promo->title }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $promo->description }}</p>
                        <p class="mt-3 rounded bg-slate-50 px-2 py-1 font-mono text-xs text-slate-500">Mã: {{ $promo->code }}</p>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $promo->code }}'); this.textContent='Đã sao chép!'; setTimeout(() => this.textContent='Sao chép mã', 2000)" class="mt-4 w-full rounded-lg bg-brand py-2.5 text-xs font-semibold uppercase tracking-wide text-white transition hover:bg-brand-dark">
                            Sao chép mã
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Tin tức --}}
    <section class="scroll-section bg-slate-50 pt-10 pb-20 lg:pt-12">
        <div class="store-container">
            <div data-reveal="fade-up" class="mb-12 text-center">
                <span data-reveal="line" data-reveal-delay="250" class="mx-auto mb-3 block h-1 w-12 rounded-full bg-brand"></span>
                <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">
                    <a href="{{ route('posts.index') }}" class="transition-colors hover:text-brand">Tin tức &amp; Bài viết</a>
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3" data-reveal-group>
                @foreach ($posts as $post)
                    <div data-reveal="fade-up" class="h-full">
                        @include('store.partials.post-card', ['post' => $post])
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection
