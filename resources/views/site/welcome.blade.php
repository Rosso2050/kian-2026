@extends('layouts.site.master')
@section('title', __('lang.home'))

@section('content')
@php
    $user = \Illuminate\Support\Facades\Auth::user();
    // Real hero spotlight product (Product #428 Navy Knitted T-shirt with real image, or top featured)
    $heroProduct = \App\Entities\Product::with(['images', 'variations.images', 'category'])->find(428) 
        ?? ($featuredProducts->first() ?? null);
@endphp

<main class="main kian-homepage">
    @if(!is_null($content) && !is_null($content->logo_video))
        @include('layouts.site.video')
    @endif

    {{-- ================= 1. HERO SECTION (GOLEARN EGYPT AESTHETIC) ================= --}}
    <section class="kian-hero-section position-relative overflow-hidden mb-5" style="background: var(--kian-bg); border-bottom: 1px solid var(--kian-border); padding: 50px 0 60px;">
        {{-- Ambient Glowing Mesh Gradients (GoLearn Signature) --}}
        <div aria-hidden="true" class="gl-mesh"></div>
        <div aria-hidden="true" class="gl-hero-grid-bg"></div>

        {{-- Floating Micro-Emblems with Gentle Breathe Animation --}}
        <div aria-hidden="true" class="gl-hero-icon d-none d-md-block" style="top: 12%; inset-inline-start: 5%; color: var(--kian-indigo);">
            <i class="fa fa-shopping-bag" style="font-size: 28px;"></i>
        </div>
        <div aria-hidden="true" class="gl-hero-icon d-none d-md-block" style="top: 25%; inset-inline-end: 6%; color: #06B6D4; animation-delay: -1.5s;">
            <i class="fa fa-gem" style="font-size: 26px;"></i>
        </div>
        <div aria-hidden="true" class="gl-hero-icon d-none d-md-block" style="bottom: 15%; inset-inline-start: 8%; color: #F59E0B; animation-delay: -3s;">
            <i class="fa fa-chart-line" style="font-size: 24px;"></i>
        </div>
        <div aria-hidden="true" class="gl-hero-icon d-none d-md-block" style="bottom: 12%; inset-inline-end: 10%; color: var(--kian-violet); animation-delay: -2s;">
            <i class="fa fa-award" style="font-size: 28px;"></i>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                {{-- Left Column: Hero Content & CTAs --}}
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div class="pr-lg-4">
                        {{-- GoLearn Floating Badge Pill --}}
                        <div class="gl-hero-badge">
                            <i class="fa fa-sparkles fa-star" style="color: #6366F1;"></i>
                            <span>@lang('lang.welcome_hero_badge')</span>
                        </div>

                        {{-- GoLearn Headline with Highlight Word --}}
                        <h1 class="mb-3 font-weight-bold" style="font-family: 'Alexandria', 'Cairo', sans-serif; font-size: clamp(26px, 3.8vw, 44px); line-height: 1.25; color: var(--kian-text-main); letter-spacing: -1px;">
                            @lang('lang.welcome_hero_title_1') <br/>
                            <span class="gl-word">@lang('lang.welcome_hero_title_2')</span> @lang('lang.welcome_hero_title_3')
                        </h1>

                        {{-- Subtitle --}}
                        <p class="mb-4" style="font-size: 15.5px; line-height: 1.8; color: var(--kian-text-secondary); max-width: 540px;">
                            @lang('lang.welcome_hero_subtitle')
                        </p>

                        {{-- GoLearn Pill CTA Buttons --}}
                        <div class="d-flex flex-wrap align-items-center mb-4" style="gap: 14px;">
                            <a href="{{ route('shop.index') }}" class="gl-cta-primary">
                                <span>@lang('lang.browse_products')</span>
                                <i class="fa fa-arrow-left" style="font-size: 13px;"></i>
                            </a>
                            <a href="{{ route('category.show', 8) }}" class="gl-cta-secondary">
                                <i class="fa fa-gem" style="color: #F59E0B;"></i>
                                <span>@lang('lang.explore_packages')</span>
                            </a>
                        </div>

                        {{-- GoLearn Feature Row --}}
                        <div class="d-flex align-items-center pt-3 flex-wrap" style="gap: 16px; border-top: 1px solid var(--kian-border); font-size: 12px; font-weight: 700; color: var(--kian-text-secondary);">
                            <span><i class="fa fa-check-circle mr-1" style="color: var(--kian-success);"></i> @lang('lang.feature_local_currency')</span>
                            <span><i class="fa fa-check-circle mr-1" style="color: var(--kian-success);"></i> @lang('lang.feature_instant_bv')</span>
                            <span><i class="fa fa-check-circle mr-1" style="color: var(--kian-success);"></i> @lang('lang.feature_reliable_shipping')</span>
                            <span><i class="fa fa-check-circle mr-1" style="color: var(--kian-success);"></i> @lang('lang.feature_support_247')</span>
                        </div>
                    </div>
                </div>

                {{-- Right Column: GoLearn Interactive Journey Card & Product Spotlight --}}
                <div class="col-lg-5">
                    <div class="gl-showcase-card">
                        {{-- Card Header --}}
                        <div class="text-center mb-3">
                            <div style="font-family: 'Alexandria', 'Cairo', sans-serif; font-weight: 900; font-size: 16.5px; color: var(--kian-text-main);">
                                @lang('lang.journey_title')
                            </div>
                            <div style="color: var(--kian-text-muted); font-size: 11.5px; margin-top: 2px;">
                                @lang('lang.journey_subtitle')
                            </div>
                        </div>

                        {{-- GoLearn Step Journey Nodes --}}
                        <div class="d-flex align-items-end justify-content-between mb-4 px-2" style="height: 100px; gap: 8px;">
                            {{-- Step 1: التسجيل --}}
                            <div class="d-flex flex-column align-items-center justify-content-end text-center" style="flex: 1; height: 100%;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #6366F1, #4338CA); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.25); margin-bottom: 6px;">
                                    <i class="fa fa-user-plus"></i>
                                </div>
                                <div style="width: 100%; height: 28px; background: linear-gradient(180deg, rgba(99, 102, 241, 0.3), rgba(99, 102, 241, 0.05)); border: 1px solid rgba(99, 102, 241, 0.4); border-bottom: none; border-radius: 6px 6px 0 0;"></div>
                                <span style="font-size: 10.5px; font-weight: 800; color: var(--kian-indigo); margin-top: 4px;">@lang('lang.step_1_title')</span>
                            </div>

                            {{-- Step 2: تسوق --}}
                            <div class="d-flex flex-column align-items-center justify-content-end text-center" style="flex: 1; height: 100%;">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: var(--kian-surface-soft); border: 1.5px solid var(--kian-border); display: flex; align-items: center; justify-content: center; color: var(--kian-text-secondary); font-size: 11px; margin-bottom: 6px;">
                                    <i class="fa fa-shopping-bag"></i>
                                </div>
                                <div style="width: 100%; height: 42px; background: linear-gradient(180deg, var(--kian-border), transparent); border: 1px solid var(--kian-border); border-bottom: none; border-radius: 6px 6px 0 0;"></div>
                                <span style="font-size: 10.5px; font-weight: 700; color: var(--kian-text-secondary); margin-top: 4px;">@lang('lang.step_2_title')</span>
                            </div>

                            {{-- Step 3: نقاط BV --}}
                            <div class="d-flex flex-column align-items-center justify-content-end text-center" style="flex: 1; height: 100%;">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: var(--kian-surface-soft); border: 1.5px solid var(--kian-border); display: flex; align-items: center; justify-content: center; color: #10B981; font-size: 11px; margin-bottom: 6px;">
                                    <i class="fa fa-gem"></i>
                                </div>
                                <div style="width: 100%; height: 58px; background: linear-gradient(180deg, rgba(16, 185, 129, 0.25), transparent); border: 1px solid rgba(16, 185, 129, 0.35); border-bottom: none; border-radius: 6px 6px 0 0;"></div>
                                <span style="font-size: 10.5px; font-weight: 700; color: var(--kian-text-secondary); margin-top: 4px;">@lang('lang.step_3_title')</span>
                            </div>

                            {{-- Step 4: أرباح وعمولات --}}
                            <div class="d-flex flex-column align-items-center justify-content-end text-center" style="flex: 1; height: 100%;">
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: var(--kian-surface-soft); border: 1.5px solid var(--kian-border); display: flex; align-items: center; justify-content: center; color: #F59E0B; font-size: 11px; margin-bottom: 6px;">
                                    <i class="fa fa-award"></i>
                                </div>
                                <div style="width: 100%; height: 75px; background: linear-gradient(180deg, rgba(245, 158, 11, 0.25), transparent); border: 1px solid rgba(245, 158, 11, 0.35); border-bottom: none; border-radius: 6px 6px 0 0;"></div>
                                <span style="font-size: 10.5px; font-weight: 700; color: var(--kian-text-secondary); margin-top: 4px;">@lang('lang.step_4_title')</span>
                            </div>
                        </div>

                        {{-- Real Spotlight Product Feature --}}
                        @if($heroProduct)
                            @php
                                $heroPrice = $heroProduct->getPriceForGroup();
                                $heroOldPrice = $heroProduct->getBasicPriceForGroup();
                                $heroBv = $heroProduct->getBvForGroup();
                                $heroCurr = $heroProduct->getCurrencyCodeForGroup();
                                $heroImgUrl = kian_product_image_url($heroProduct);
                            @endphp
                            <div class="p-3" style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); border-radius: 18px;">
                                <div class="d-flex align-items-center" style="gap: 14px;">
                                    <a href="{{ route('product.show', $heroProduct->id) }}" style="flex-shrink: 0;">
                                        <div style="width: 82px; height: 82px; border-radius: 16px; background: #0f172a; overflow: hidden; display: flex; align-items: center; justify-content: center; border: 1px solid var(--kian-border); box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                                            <img src="{{ $heroImgUrl }}"
                                                 alt="{{ getDataOfLang($heroProduct->product_name) }}"
                                                 loading="eager"
                                                 style="width: 100%; height: 100%; object-fit: cover; object-position: center; transition: transform 0.4s ease;"
                                                 onmouseover="this.style.transform='scale(1.1)'"
                                                 onmouseout="this.style.transform='scale(1.0)'"
                                                 onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                                        </div>
                                    </a>

                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span style="font-size: 11px; font-weight: 700; color: var(--kian-indigo);">
                                                {{ optional($heroProduct->category)->name ? getDataOfLang($heroProduct->category->name) : 'KIAN Store' }}
                                            </span>
                                            @if($heroBv > 0)
                                                <span class="badge" style="background: rgba(16, 185, 129, 0.12); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 999px; font-size: 10px; font-weight: 800; padding: 2px 7px;">
                                                    <i class="fa fa-gem"></i> {{ number_format($heroBv, 0) }} BV
                                                </span>
                                            @endif
                                        </div>

                                        <h4 class="font-weight-bold mb-1" style="font-size: 13.5px; line-height: 1.3;">
                                            <a href="{{ route('product.show', $heroProduct->id) }}" style="color: var(--kian-text-main); text-decoration: none;">
                                                {{ \Illuminate\Support\Str::limit(getDataOfLang($heroProduct->product_name), 34, '..') }}
                                            </a>
                                        </h4>

                                        <div class="d-flex align-items-baseline" style="gap: 6px;">
                                            <span style="font-size: 16px; font-weight: 900; color: var(--kian-text-main);">
                                                {{ number_format($heroPrice, 2) }} <small style="font-size: 11px; font-weight: 700; color: var(--kian-text-secondary);">{{ $heroCurr }}</small>
                                            </span>
                                            @if($heroOldPrice > $heroPrice)
                                                <span class="kian-price-old" style="font-size: 11px;">{{ number_format($heroOldPrice, 2) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between" style="border-color: var(--kian-border) !important;">
                                    <span style="font-size: 11px; font-weight: 600; color: var(--kian-text-muted);">
                                        <i class="fa fa-check mr-1 text-success"></i> @lang('lang.available_for_instant_shipping')
                                    </span>
                                    <a href="{{ route('product.show', $heroProduct->id) }}" class="btn btn-sm" style="background: linear-gradient(120deg, #6366F1, #4F46E5); color: #fff; font-weight: 800; border-radius: 999px; font-size: 11px; padding: 4px 14px;">
                                        @lang('lang.view_product') <i class="fa fa-arrow-left mr-1"></i>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= LIVE INTERACTIVE TICKER (MOVING ELEMENT) ================= --}}
    <div class="kian-live-ticker-wrap">
        <div class="kian-ticker-track">
            <div class="kian-ticker-item"><span class="kian-pulse-dot"></span> <strong>@lang('lang.ticker_integrated_market')</strong></div>
            <div class="kian-ticker-item">🇸🇦 <strong>السعودية:</strong> ريال سعودي (SAR)</div>
            <div class="kian-ticker-item">🇦🇪 <strong>الإمارات:</strong> درهم إماراتي (AED)</div>
            <div class="kian-ticker-item">🇰🇼 <strong>الكويت:</strong> دينار كويتي (KWD)</div>
            <div class="kian-ticker-item">🇶🇦 <strong>قطر:</strong> ريال قطري (QAR)</div>
            <div class="kian-ticker-item">🇴🇲 <strong>عمان:</strong> ريال عماني (OMR)</div>
            <div class="kian-ticker-item">🇧🇭 <strong>البحرين:</strong> دينار بحريني (BHD)</div>
            <div class="kian-ticker-item">🇯🇴 <strong>الأردن:</strong> دينار أردني (JOD)</div>
            <div class="kian-ticker-item">🇪🇬 <strong>مصر:</strong> جنيه مصري (EGP)</div>
            <div class="kian-ticker-item"><i class="fa fa-gem text-success"></i> @lang('lang.ticker_instant_bv')</div>
            <div class="kian-ticker-item"><i class="fa fa-shield-alt text-primary"></i> @lang('lang.ticker_secure_payment')</div>
            <!-- Loop duplicate for seamless continuous animation -->
            <div class="kian-ticker-item"><span class="kian-pulse-dot"></span> <strong>@lang('lang.ticker_integrated_market')</strong></div>
            <div class="kian-ticker-item">🇸🇦 <strong>السعودية:</strong> ريال سعودي (SAR)</div>
            <div class="kian-ticker-item">🇦🇪 <strong>الإمارات:</strong> درهم إماراتي (AED)</div>
            <div class="kian-ticker-item">🇰🇼 <strong>الكويت:</strong> دينار كويتي (KWD)</div>
            <div class="kian-ticker-item">🇶🇦 <strong>قطر:</strong> ريال قطري (QAR)</div>
            <div class="kian-ticker-item">🇴🇲 <strong>عمان:</strong> ريال عماني (OMR)</div>
            <div class="kian-ticker-item">🇧🇭 <strong>البحرين:</strong> دينار بحريني (BHD)</div>
            <div class="kian-ticker-item">🇯🇴 <strong>الأردن:</strong> دينار أردني (JOD)</div>
            <div class="kian-ticker-item">🇪🇬 <strong>مصر:</strong> جنيه مصري (EGP)</div>
            <div class="kian-ticker-item"><i class="fa fa-gem text-success"></i> @lang('lang.ticker_instant_bv')</div>
        </div>
    </div>

    {{-- Featured Promo Codes Banner --}}
    @include('site.promo_codes.partials.featured_banner')

    {{-- ================= 2. TRUST HIGHLIGHTS BAR ================= --}}
    <section class="container mb-4">
        <div class="row" style="row-gap: 12px;">
            <div class="col-lg-3 col-6">
                <div class="d-flex align-items-center p-3" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: var(--kian-radius-md); gap: 12px; height: 100%;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(67, 56, 202, 0.10); display: flex; align-items: center; justify-content: center; color: var(--kian-indigo); font-size: 16px; flex-shrink: 0;">
                        <i class="fa fa-truck-fast fa-truck"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">@lang('lang.trust_shipping_title')</h6>
                        <small style="font-size: 11px; color: var(--kian-text-secondary);">@lang('lang.trust_shipping_desc')</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="d-flex align-items-center p-3" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: var(--kian-radius-md); gap: 12px; height: 100%;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(16, 185, 129, 0.12); display: flex; align-items: center; justify-content: center; color: var(--kian-success); font-size: 16px; flex-shrink: 0;">
                        <i class="fa fa-gem"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">@lang('lang.trust_bv_title')</h6>
                        <small style="font-size: 11px; color: var(--kian-text-secondary);">@lang('lang.trust_bv_desc')</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="d-flex align-items-center p-3" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: var(--kian-radius-md); gap: 12px; height: 100%;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(59, 130, 246, 0.12); display: flex; align-items: center; justify-content: center; color: #3B82F6; font-size: 16px; flex-shrink: 0;">
                        <i class="fa fa-shield-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">@lang('lang.trust_payment_title')</h6>
                        <small style="font-size: 11px; color: var(--kian-text-secondary);">@lang('lang.trust_payment_desc')</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="d-flex align-items-center p-3" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: var(--kian-radius-md); gap: 12px; height: 100%;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(212, 168, 67, 0.15); display: flex; align-items: center; justify-content: center; color: var(--kian-gold); font-size: 16px; flex-shrink: 0;">
                        <i class="fa fa-headset"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">@lang('lang.trust_support_title')</h6>
                        <small style="font-size: 11px; color: var(--kian-text-secondary);">@lang('lang.trust_support_desc')</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 3. CATEGORIES SECTION (REAL GRAPHICS & BALANCED GRID) ================= --}}
    <section class="container mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <span class="font-weight-bold d-block" style="font-size: 12px; color: var(--kian-indigo); letter-spacing: 0.04em;">@lang('lang.browse_by_categories')</span>
                <h2 class="font-weight-bold m-0" style="color: var(--kian-text-main); font-size: 22px;">@lang('lang.kian_store_categories')</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="kian-btn-secondary" style="font-size: 12px; padding: 6px 14px;">
                @lang('lang.view_all') <i class="fa fa-arrow-left ml-1"></i>
            </a>
        </div>

        <div class="row" style="row-gap: 14px;">
            @foreach($categories->where('id', '>', 0) as $cat)
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="{{ route('category.show', $cat->id) }}" class="kian-category-card">
                        <div class="kian-category-img-wrap">
                            <img src="{{ kian_category_image_url($cat) }}"
                                 alt="{{ getDataOfLang($cat->name) }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                        </div>
                        <h3 class="kian-category-name">
                            {{ getDataOfLang($cat->name) }}
                        </h3>
                        <span class="kian-category-count">
                            {{ $cat->products()->count() }} @lang('lang.products_and_packages')
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= 4. FEATURED PRODUCTS SECTION (STANDARDIZED CARDS & OBJECT-FIT: CONTAIN) ================= --}}
    @if(isset($featuredProducts) && $featuredProducts->count() > 0)
        <section class="container mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="font-weight-bold d-block" style="font-size: 12px; color: var(--kian-indigo);">@lang('lang.featured_picks')</span>
                    <h2 class="font-weight-bold m-0" style="color: var(--kian-text-main); font-size: 22px;">@lang('lang.most_popular_products')</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="kian-btn-primary" style="font-size: 12px; padding: 6px 16px;">
                    @lang('lang.shop_full_catalog') <i class="fa fa-arrow-left ml-1"></i>
                </a>
            </div>

            <div class="kian-products-grid">
                @foreach($featuredProducts->take(8) as $prod)
                    @php
                        $var = available_variations($prod->variations)->first();
                        $imgUrl = kian_product_image_url($prod, $var);
                        $curP = $prod->getPriceForGroup();
                        $oldP = $prod->getBasicPriceForGroup();
                        $hasDisc = $oldP > $curP;
                    @endphp
                    <div class="kian-product-card">
                        {{-- 1. Card Media & Badges --}}
                        <div class="kian-card-media">
                            <a href="{{ route('product.show', $prod->id) }}">
                                <img src="{{ $imgUrl }}"
                                     alt="{{ getDataOfLang($prod->product_name) }}"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                            </a>
                            <div class="kian-card-badges">
                                @if($prod->new == 1)
                                    <span class="kian-badge-new">@lang('lang.New')</span>
                                @endif
                                @if($prod->getBvForGroup() > 0)
                                    <span class="kian-badge-bv"><i class="fa fa-gem"></i> {{ number_format($prod->getBvForGroup(), 0) }} BV</span>
                                @endif
                            </div>
                        </div>

                        {{-- 2. Card Body --}}
                        <div class="kian-card-body">
                            <span class="kian-card-category">{{ optional($prod->category)->name ? getDataOfLang($prod->category->name) : 'KIAN' }}</span>
                            <h4 class="kian-card-title">
                                <a href="{{ route('product.show', $prod->id) }}">{{ getDataOfLang($prod->product_name) }}</a>
                            </h4>

                            <div class="kian-card-price-row">
                                <span class="kian-price-current">
                                    {{ number_format($curP, 2) }} <small style="font-size: 11px; font-weight: 700; color: var(--kian-text-secondary);">{{ $prod->getCurrencyCodeForGroup() }}</small>
                                </span>
                                @if($hasDisc)
                                    <span class="kian-price-old">{{ number_format($oldP, 2) }}</span>
                                @endif
                            </div>

                            <div class="kian-card-actions">
                                <a href="{{ route('product.show', $prod->id) }}" class="kian-btn-cart">
                                    <span>@lang('lang.view_details')</span> <i class="fa fa-arrow-left"></i>
                                </a>
                                @if(\Illuminate\Support\Facades\Auth::check() && $var)
                                    <button type="button" onclick="instant_add_to_cart({{ $var->id }})" class="kian-btn-icon-only" title="@lang('lang.quick_add_to_cart')" aria-label="Add to cart">
                                        <i class="fa fa-shopping-cart"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= 5. PACKAGES SPOTLIGHT SECTION (EXECUTIVE VIP PRESENTATION) ================= --}}
    @if(isset($packageProducts) && $packageProducts->count() > 0)
        <section class="py-4 mb-4" style="background: var(--kian-surface); border-top: 1px solid var(--kian-border); border-bottom: 1px solid var(--kian-border);">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap" style="gap: 12px;">
                    <div>
                        <span class="kian-badge-bv font-weight-bold mb-1 d-inline-flex">
                            <i class="fa fa-gem"></i> @lang('lang.kian_exclusive_packages')
                        </span>
                        <h2 class="font-weight-bold m-0" style="color: var(--kian-text-main); font-size: 24px;">@lang('lang.membership_and_business_packages')</h2>
                        <p class="m-0" style="color: var(--kian-text-secondary); font-size: 13px;">@lang('lang.membership_packages_desc')</p>
                    </div>
                    <a href="{{ route('category.show', 8) }}" class="kian-btn-gold" style="font-size: 13px; padding: 8px 18px;">
                        @lang('lang.view_all_packages') <i class="fa fa-arrow-left ml-1"></i>
                    </a>
                </div>

                <div class="row" style="row-gap: 18px;">
                    @foreach($packageProducts as $pkg)
                        <div class="col-lg-4 col-md-6">
                            <div class="kian-package-card h-100">
                                <div class="kian-package-header">
                                    <span>{{ getDataOfLang($pkg->product_name) }}</span>
                                    <div class="kian-package-bv-ribbon">
                                        <i class="fa fa-gem"></i> {{ number_format($pkg->getBvForGroup(), 0) }} BV
                                    </div>
                                </div>

                                <div class="kian-package-body">
                                    <div class="my-2">
                                        <span class="d-block" style="font-size: 11px; font-weight: 700; color: var(--kian-text-secondary);">@lang('lang.package_price_for_your_region')</span>
                                        <span style="font-size: 26px; font-weight: 900; color: var(--kian-text-main);">
                                            {{ number_format($pkg->getPriceForGroup(), 2) }}
                                            <small style="font-size: 14px; font-weight: 700; color: var(--kian-indigo);">{{ $pkg->getCurrencyCodeForGroup() }}</small>
                                        </span>
                                    </div>

                                    <div class="mb-4 text-left" style="font-size: 13px; line-height: 1.7; color: var(--kian-text-secondary); max-height: 100px; overflow: hidden;">
                                        {!! nl2br(strip_tags(getDataOfLang($pkg->product_desc))) !!}
                                    </div>

                                    <div class="mt-auto">
                                        <a href="{{ route('product.show', $pkg->id) }}" class="kian-btn-gold w-100" style="font-size: 13px; padding: 10px;">
                                            <i class="fa fa-info-circle mr-1"></i> @lang('lang.view_package_details')
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 6. ABOUT BRAND STATEMENT BANNER ================= --}}
    <section class="container mb-4">
        <div class="p-4 p-lg-4" style="background: var(--kian-grad-dark); border-radius: var(--kian-radius-lg); color: #FFFFFF; box-shadow: var(--kian-shadow-md); border: 1px solid rgba(255, 255, 255, 0.08);">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <span class="d-inline-block font-weight-bold mb-2 px-2 py-1" style="background: rgba(212, 168, 67, 0.2); color: #F3D58A; border-radius: 4px; font-size: 11px; letter-spacing: 0.05em;">@lang('lang.about_kian_brand')</span>
                    <h2 class="text-white font-weight-bold mb-2" style="font-size: 22px;">Creed Organization — KIAN</h2>
                    <p class="mb-0" style="font-size: 14px; line-height: 1.7; color: #CBD5E1;">
                        @lang('lang.about_kian_summary')
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <a href="{{ route('about') }}" class="kian-btn-gold" style="font-size: 13px; padding: 10px 20px;">
                        <i class="fa fa-building mr-1"></i> @lang('lang.read_more_about_us')
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 7. NEWS & EDITORIAL UPDATES SECTION (NO TEST STRINGS) ================= --}}
    @php
        $newsList = [];
        if (!is_null($content)) {
            $editorialTitles = [
                1 => (app()->getLocale() == 'en' ? 'Creed Training Organization' : 'منظومة كريد للتدريب والتطوير الجماعي'),
                2 => (app()->getLocale() == 'en' ? 'KIAN Smart E-Commerce Solutions' : 'حلول كيان للتجارة الذكية والعمل المرن'),
                3 => (app()->getLocale() == 'en' ? 'KIAN Premium High-Value Selection' : 'تشكيلة كيان بريميم الفاخرة ذات القيمة العالية'),
            ];

            for ($n = 1; $n <= 3; $n++) {
                $raw = $content->{"news$n"} ?? null;
                if ($raw) {
                    $decoded = is_string($raw) ? json_decode($raw, true) : (array)$raw;
                    $arText = $decoded['ar'] ?? (is_string($raw) ? $raw : '');
                    $enText = $decoded['en'] ?? '';
                    $text = app()->getLocale() == 'en' && !empty($enText) ? $enText : $arText;
                    
                    if (!empty(trim($text))) {
                        $imgField = $content->{"news_img_$n"} ?? null;
                        $newsList[] = [
                            'num' => $n,
                            'title' => $editorialTitles[$n] ?? ('أخبار كيان ' . $n),
                            'desc' => trim($text),
                            'img' => kian_news_image_url($imgField)
                        ];
                    }
                }
            }
        }
    @endphp

    @if(count($newsList) > 0)
        <section class="container mb-4 pb-2">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="font-weight-bold d-block" style="font-size: 12px; color: var(--kian-indigo);">@lang('lang.news_and_events')</span>
                    <h2 class="font-weight-bold m-0" style="color: var(--kian-text-main); font-size: 22px;">@lang('lang.latest_kian_updates')</h2>
                </div>
            </div>

            <div class="row" style="row-gap: 16px;">
                @foreach($newsList as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="kian-news-card">
                            <div class="kian-news-media">
                                <img src="{{ $item['img'] }}"
                                     alt="{{ $item['title'] }}"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='{{ asset('site/images/kian-news-placeholder.svg') }}';">
                            </div>
                            <div class="kian-news-body">
                                <h3 class="kian-news-title">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="kian-news-desc">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item['desc']), 140, '...') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection