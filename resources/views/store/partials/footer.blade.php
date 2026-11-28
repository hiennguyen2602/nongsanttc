<footer id="lien-he" class="mt-auto bg-slate-100 text-slate-600">
    <div class="border-b border-slate-200 bg-slate-100">
        <div class="store-container py-8 sm:py-10">
            <div class="relative overflow-hidden rounded-2xl bg-[#174d35] px-6 py-8 text-white shadow-[0_12px_35px_rgba(23,77,53,0.16)] sm:px-10 sm:py-10 lg:px-12">
                <div class="absolute -right-16 -top-24 h-64 w-64 rounded-full border-[36px] border-white/[0.035]"></div>
                <div class="absolute -bottom-28 right-28 h-48 w-48 rounded-full border-[26px] border-white/[0.035]"></div>

                <div class="relative grid items-center gap-7 md:grid-cols-[1fr_auto]">
                    <div class="flex items-center gap-5">
                        <div class="hidden h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/15 sm:flex" aria-hidden="true">
                            <svg class="h-8 w-8 text-[#f4cd67]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 21V10"></path>
                                <path d="M12 10C12 5.8 14.7 3 19 3c.2 4.3-2.6 7-7 7Z"></path>
                                <path d="M12 14c0-3.2-2.5-5.3-6-5.3-.2 3.3 2.2 5.3 6 5.3Z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-[#f4cd67]">Đồng hành cùng nông sản Việt</p>
                            <h3 class="text-2xl font-bold leading-tight sm:text-3xl">Cùng MIVI FOOD phát triển hệ thống phân phối</h3>
                            <p class="mt-2 max-w-xl text-sm leading-6 text-white/70">Đăng ký để nhận tư vấn sản phẩm, chính sách hỗ trợ và cơ hội hợp tác lâu dài.</p>
                        </div>
                    </div>

                    <a href="{{ route('npp.index') }}#npp-registration" class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-[#f4cd67] px-6 py-3.5 text-sm font-bold text-[#174d35] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#ffe08a] md:w-auto">
                        Đăng ký nhà phân phối
                        <span class="text-lg leading-none" aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.5h9m-9 4h6m-9 7 2.2-3.3A8 8 0 1 1 18 17.8c-2.8 1.5-6.1 1.2-8.5-.3L4.5 19.5Z"></path>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Kết nối với chúng tôi</p>
                        <p class="mt-0.5 text-xs text-slate-500">Theo dõi MIVI FOOD trên mạng xã hội</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if (store_setting('facebook'))
                    @include('store.partials.social-icon-link', [
                        'platform' => 'facebook',
                        'href' => store_setting('facebook'),
                        'label' => 'Facebook',
                        'showLabel' => true,
                    ])
                    @endif
                    @if (store_setting('zalo'))
                    @include('store.partials.social-icon-link', [
                        'platform' => 'zalo',
                        'href' => store_setting('zalo'),
                        'label' => 'Zalo',
                        'showLabel' => true,
                    ])
                    @endif
                    @if (store_setting('youtube'))
                    <a href="{{ store_setting('youtube') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-full bg-slate-50 px-3 text-sm font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-white hover:text-brand hover:shadow-sm" aria-label="YouTube">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[0.55rem] font-bold text-white">YT</span>
                        <span>YouTube</span>
                    </a>
                    @endif
                    @if (store_setting('tiktok'))
                    <a href="{{ store_setting('tiktok') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-full bg-slate-50 px-3 text-sm font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-white hover:text-brand hover:shadow-sm" aria-label="TikTok">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-slate-900 text-[0.55rem] font-bold text-white">TT</span>
                        <span>TikTok</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="store-container pt-6 pb-10 sm:pt-8 sm:pb-12">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Brand --}}
            <div>
                <div class="mb-4 flex items-center gap-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded bg-brand text-[0.65rem] font-bold text-white">MIVI</div>
                    <span class="text-lg font-bold text-slate-800">{{ store_setting('name') }}</span>
                </div>
                <ul class="space-y-2 text-sm">
                    @if (store_setting('company_name'))
                        <li class="font-semibold text-slate-800">{{ store_setting('company_name') }}</li>
                    @endif
                    @if (store_setting('address'))
                        <li>{{ store_setting('address') }}</li>
                    @endif
                    <li>Điện thoại: <a href="tel:{{ preg_replace('/\s+/', '', store_setting('phone')) }}" class="text-brand hover:underline">{{ store_setting('phone') }}</a></li>
                    <li>Email: <a href="mailto:{{ store_setting('email') }}" class="text-brand hover:underline">{{ store_setting('email') }}</a></li>
                </ul>
            </div>

            {{-- Useful links --}}
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-slate-800">Liên kết</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-brand">Về chúng tôi</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand">Sản phẩm</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-brand">Tin tức</a></li>
                    <li><a href="{{ route('npp.index') }}" class="hover:text-brand">Nhà phân phối</a></li>
                </ul>
            </div>

            {{-- Categories --}}
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-slate-800">Danh mục</h3>
                <ul class="space-y-2 text-sm">
                    @forelse ($footerCategories as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="hover:text-brand">
                                {{ $category->name }}
                            </a>
                        </li>
                    @empty
                        <li class="text-slate-400">Chưa có danh mục</li>
                    @endforelse
                </ul>
            </div>

            <div id="chinh-sach">
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-slate-800">Chính sách</h3>
                <ul class="space-y-2 text-sm">
                    @foreach ($footerPolicies as $policy)
                        <li>
                            <a href="{{ route('policies.show', $policy->slug) }}" class="hover:text-brand">
                                {{ $policy->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-200 bg-white py-4">
        <div class="store-container text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ store_setting('name') }}. All rights reserved.
        </div>
    </div>
</footer>
