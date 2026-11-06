@extends('layouts.site.master')
@section('title', getDataOfLang($category->name))

@section('content')
@csrf
<section class="kian-shop-page pt-2 pb-4">
    <div class="container">
        {{-- ================= Shop Header & Breadcrumbs ================= --}}
        <div class="kian-shop-header">
            <ul class="kian-shop-breadcrumbs">
                <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
                <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
                <li><a href="{{ route('shop.index') }}">@lang('lang.shop')</a></li>
                @if(isset($category->id) && $category->id != 0)
                    <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
                    <li class="font-weight-bold" style="color: var(--kian-indigo);">{{ getDataOfLang($category->name) }}</li>
                @endif
            </ul>

            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 12px;">
                <div>
                    <h1 class="kian-shop-title">{{ mb_strtoupper(getDataOfLang($category->name)) }}</h1>
                    <p class="kian-shop-desc">
                        @if(isset($category->id) && $category->id == 8)
                            باقات كيان الحصرية المعتمدة — تمنحك استحقاقات النقاط (BV) والعمولات المباشرة وشيكات التوازن الثنائي.
                        @else
                            اكتشف أرقى المنتجات الحصرية المتاحة لمنطقتك بأفضل الأسعار وأعلى معايير الجودة.
                        @endif
                    </p>
                </div>

                <div class="d-flex align-items-center" style="gap: 10px;">
                    <span class="badge" style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); color: var(--kian-text-main); padding: 7px 14px; border-radius: var(--kian-radius-full); font-size: 12px; font-weight: 700;">
                        <i class="fa fa-box mr-1" style="color: var(--kian-indigo);"></i>
                        <span id="kian-filtered-count">{{ $products->count() }}</span> منتج متاح
                    </span>
                    <button class="btn d-md-none" type="button" data-toggle="collapse" data-target="#kianSidebarCollapse" aria-expanded="false" style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); color: var(--kian-text-main); border-radius: var(--kian-radius-md); font-weight: 700; padding: 6px 12px; font-size: 12px;">
                        <i class="fa fa-sliders-h mr-1"></i> فلاتر
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= Main Content Layout (Sidebar + Products Grid) ================= --}}
        <div class="row">
            {{-- Filter Sidebar --}}
            <aside class="col-lg-3 col-md-4">
                <div class="collapse d-md-block" id="kianSidebarCollapse">
                    {{-- Catalog Search --}}
                    <div class="kian-filter-card">
                        <div class="kian-filter-title">
                            <span><i class="fa fa-search text-warning mr-1"></i> بحث سريع</span>
                        </div>
                        <div class="position-relative">
                            <input type="text" id="kian-catalog-search" class="form-control" placeholder="ابحث بالاسم أو الكود..." style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); color: var(--kian-text-main); border-radius: var(--kian-radius-md); font-size: 13px; padding: 10px 14px;">
                        </div>
                    </div>

                    {{-- Categories Navigation Widget --}}
                    <div class="kian-filter-card">
                        <div class="kian-filter-title">
                            <span><i class="fa fa-layer-group text-warning mr-1"></i> @lang('lang.categories')</span>
                        </div>
                        <ul class="kian-filter-list">
                            <li>
                                <a href="{{ route('shop.index') }}" class="kian-filter-link {{ (!isset($category->id) || $category->id == 0) ? 'active' : '' }}">
                                    <span>جميع المنتجات</span>
                                    <span class="kian-count-badge">الكل</span>
                                </a>
                            </li>
                            @foreach($categories as $item)
                                <li>
                                    <a href="{{ route('category.show', $item->id) }}" class="kian-filter-link {{ (isset($category->id) && $category->id == $item->id) ? 'active' : '' }}">
                                        <span>{{ getDataOfLang($item->name) }}</span>
                                        <span class="kian-count-badge">{{ $item->variations_count ?? $item->products()->count() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Stock & Availability Filter --}}
                    <div class="kian-filter-card">
                        <div class="kian-filter-title">
                            <span><i class="fa fa-check-circle text-success mr-1"></i> التوافر بالمخزون</span>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="kian-filter-instock">
                            <label class="custom-control-label font-weight-bold" for="kian-filter-instock" style="color: var(--kian-text-secondary); font-size: 13px; cursor: pointer;">
                                عرض المتوفر بالمخزون فقط
                            </label>
                        </div>
                    </div>

                    {{-- Currency and Regional Market Info --}}
                    <div class="kian-filter-card" style="background: linear-gradient(135deg, rgba(197, 155, 39, 0.08) 0%, rgba(15, 23, 42, 0.04) 100%);">
                        <div class="kian-filter-title" style="margin-bottom: 8px;">
                            <span><i class="fa fa-globe text-warning mr-1"></i> السوق المعتمد</span>
                        </div>
                        <p class="text-muted mb-2" style="font-size: 12px; line-height: 1.6;">
                            الأسعار المعروضة بالعملة الرسمية لمنطقتك:
                            <strong style="color: var(--kian-accent);">{{ current_currency_code() }}</strong>
                        </p>
                        <small class="text-muted d-block">لحساب العمولات ونقاط BV يتم تطبيق خطة الدولة المختارة.</small>
                    </div>
                </div>
            </aside>

            {{-- Products Area --}}
            <main class="col-lg-9 col-md-8">
                {{-- Toolbar with Sorting and Result Summary --}}
                <div class="kian-shop-toolbar">
                    <div class="kian-shop-count">
                        <i class="fa fa-th mr-1 text-muted"></i>
                        <span>عرض المنتجات المتطابقة</span>
                    </div>

                    <div class="kian-shop-sort">
                        <label for="kian-catalog-sort" class="mb-0 text-muted" style="font-size: 13px; font-weight: 600;">ترتيب حسب:</label>
                        <select id="kian-catalog-sort" class="kian-select">
                            <option value="newest">الأحدث أولاً</option>
                            <option value="price_asc">السعر: من الأقل للأعلى</option>
                            <option value="price_desc">السعر: من الأعلى للأقل</option>
                        </select>
                    </div>
                </div>

                {{-- Empty Results Message (Hidden by default, shown by client filter) --}}
                <div id="kian-catalog-empty" class="kian-empty-state" style="display: none;">
                    <div class="kian-empty-icon"><i class="fa fa-search"></i></div>
                    <div class="kian-empty-title">لا توجد منتجات مطابقة للبحث أو الفلاتر</div>
                    <p class="kian-empty-desc">يرجى تجربة كلمات بحث أخرى أو إزالة الفلاتر المحددة لعرض المنتجات.</p>
                    <a href="{{ route('shop.index') }}" class="kian-btn-primary" style="padding: 8px 20px; font-size: 13px;">
                        إعادة ضبط الفلاتر
                    </a>
                </div>

                {{-- Actual Product Grid --}}
                @if($products->count() > 0)
                    <div class="kian-products-grid">
                        @foreach($products as $product)
                            @if(!$product->isVisibleInGroup())
                                @continue
                            @endif
                            @php
                                $variation = $product->available_variations;
                                $hasProductPromo = app(\App\Services\ProductPromotionService::class)->shouldShowPromotionNotice($product);
                                $primaryImageUrl = kian_product_image_url($product, $variation);

                                $curPrice = $product->getPriceForGroup();
                                $oldPrice = $product->getBasicPriceForGroup();
                                $hasDiscount = $oldPrice > $curPrice;
                                $discountPercent = $hasDiscount && $oldPrice > 0 ? round((($oldPrice - $curPrice) / $oldPrice) * 100) : 0;
                                $bvPoints = $product->getBvForGroup();
                                $isPackage = ($product->product_cat == 8);
                                $inStock = ($variation ? variation_remaining($variation) > 0 : false);
                            @endphp

                            <div class="kian-product-card-wrap"
                                 data-id="{{ $product->id }}"
                                 data-title="{{ is_array($product->product_name) ? ($product->product_name['ar'] ?? $product->product_name['en']) : $product->product_name }}"
                                 data-code="{{ $product->product_code }}"
                                 data-price="{{ $curPrice }}"
                                 data-instock="{{ $inStock ? '1' : '0' }}">
                                <div class="kian-product-card {{ $isPackage ? 'kian-package-highlight' : '' }}">
                                    {{-- Media & Badges --}}
                                    <div class="kian-card-media">
                                        <a href="{{ route('product.show', $product->id) }}">
                                            <img src="{{ $primaryImageUrl }}"
                                                 alt="{{ getDataOfLang($product->product_name) }}"
                                                 loading="lazy"
                                                 onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                                        </a>

                                        <div class="kian-card-badges">
                                            @if($product->new == 1)
                                                <span class="kian-badge-new">@lang('lang.New')</span>
                                            @endif
                                            @if($hasDiscount)
                                                <span class="kian-badge-discount">-{{ $discountPercent }}%</span>
                                            @endif
                                            @if($bvPoints > 0)
                                                <span class="kian-badge-bv" title="نقاط التوازن والحجم التسويقي">
                                                    <i class="fa fa-gem" style="font-size: 10px;"></i> {{ number_format($bvPoints, 0) }} BV
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Card Content --}}
                                    <div class="kian-card-body">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="kian-card-category">
                                                {{ optional($product->category)->name ? getDataOfLang($product->category->name) : 'KIAN' }}
                                            </span>
                                            <span class="text-muted" style="font-size: 11px; font-weight: 600;">
                                                #{{ $product->product_code }}
                                            </span>
                                        </div>

                                        <h3 class="kian-card-title">
                                            <a href="{{ route('product.show', $product->id) }}" title="{{ getDataOfLang($product->product_name) }}">
                                                {{ getDataOfLang($product->product_name) }}
                                            </a>
                                        </h3>

                                        @if($hasProductPromo)
                                            <div class="mb-2">
                                                @include('site.products.partials.promotion_notice')
                                            </div>
                                        @endif

                                        {{-- Price Display --}}
                                        <div class="kian-card-price-row">
                                            <span class="kian-price-current">
                                                {{ number_format($curPrice, 2) }} <small style="font-size: 12px; font-weight: 700;">{{ $product->getCurrencyCodeForGroup() }}</small>
                                            </span>
                                            @if($hasDiscount)
                                                <span class="kian-price-old">
                                                    {{ number_format($oldPrice, 2) }}
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Action Buttons --}}
                                        <div class="kian-card-actions">
                                            <a href="{{ route('product.show', $product->id) }}" class="kian-btn-cart">
                                                <span>@lang('lang.show')</span>
                                                <i class="fa fa-arrow-left"></i>
                                            </a>

                                            @if((Purchase || $product->product_type == 1) && \Illuminate\Support\Facades\Auth::check() && $product->isPurchasableInGroup() && $variation)
                                                <button type="button"
                                                        onclick="instant_add_to_cart({{ $variation->id }})"
                                                        class="kian-btn-icon-only"
                                                        title="@lang('lang.addtocart')">
                                                    <i class="fa fa-shopping-cart"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- Server-Side Empty State --}}
                    <div class="kian-empty-state">
                        <div class="kian-empty-icon"><i class="fa fa-box-open"></i></div>
                        <div class="kian-empty-title">لا توجد منتجات معروضة حالياً</div>
                        <p class="kian-empty-desc">لم يتم العثور على منتجات نشطة في هذا القسم حالياً، تفضل بزيارة الأقسام الأخرى.</p>
                        <a href="{{ route('shop.index') }}" class="kian-btn-primary" style="padding: 10px 24px; font-size: 14px;">
                            <i class="fa fa-store mr-1"></i> تصفح جميع المنتجات
                        </a>
                    </div>
                @endif
            </main>
        </div>
    </div>
</section>
@include('site.products.partials.promo_frame_styles')
@endsection