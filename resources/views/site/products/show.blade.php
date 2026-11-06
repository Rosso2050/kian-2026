@extends('layouts.site.master')
@section('title', getDataOfLang($product->product_name))

@section('content')
@csrf
@php
    $hasProductPromo = app(\App\Services\ProductPromotionService::class)->shouldShowPromotionNotice($product);
    $images = $curr_variation->images;
    if ($images->isEmpty()) {
        $images = $product->images;
    }
    $firstImageUrl = kian_product_image_url($product, $curr_variation);

    // Filter thumbnail images to only those physically present on disk
    $validImages = $images->filter(function($img) {
        if (!$img || empty($img->url)) return false;
        return file_exists(public_path('uploads/thumbs/lg_thumb_' . $img->url))
            || file_exists(public_path('uploads/' . $img->url))
            || file_exists(public_path('uploads/sources/' . $img->url));
    });

    $curPrice = $product->getPriceForGroup();
    $oldPrice = $product->getBasicPriceForGroup();
    $hasDiscount = $oldPrice > $curPrice;
    $discountPercent = $hasDiscount && $oldPrice > 0 ? round((($oldPrice - $curPrice) / $oldPrice) * 100) : 0;
    $bvPoints = $product->getBvForGroup();
    $remainingStock = getRemaining($curr_variation->id);
    $isAvailable = $remainingStock > 0;
    $isPurchasable = (Purchase || $product->product_type == 1) && \Illuminate\Support\Facades\Auth::check() && $product->isPurchasableInGroup();
@endphp

<section class="kian-product-page pt-2 pb-4">
    <div class="container">
        {{-- Breadcrumbs --}}
        <ul class="kian-shop-breadcrumbs mb-3">
            <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li><a href="{{ route('shop.index') }}">@lang('lang.shop')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li><a href="{{ route('category.show', $product->product_cat) }}">{{ getDataOfLang($product->category->name) }}</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li class="font-weight-bold" style="color: var(--kian-indigo);">{{ getDataOfLang($product->product_name) }}</li>
        </ul>

        {{-- Promotion Notice Banner if Active --}}
        @if($hasProductPromo)
            <div class="mb-4">
                @include('site.products.partials.promotion_notice')
            </div>
        @endif

        {{-- Main 2-Column Product Detail Layout --}}
        <div class="kian-product-detail-wrapper">
            <div class="row">
                {{-- Column 1: Image Gallery --}}
                <div class="col-lg-6 col-md-6 mb-4 mb-md-0">
                    <div class="kian-gallery-main">
                        <img id="kian-main-image"
                             src="{{ $firstImageUrl }}"
                             alt="{{ getDataOfLang($product->product_name) }}"
                             onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                        @if($hasDiscount)
                            <div class="kian-card-badges">
                                <span class="kian-badge-discount">-{{ $discountPercent }}% خصم</span>
                            </div>
                        @endif
                    </div>

                    {{-- Thumbnails Row (Only Valid Disk Images) --}}
                    @if($validImages->count() > 1)
                        <div class="kian-gallery-thumbs">
                            @foreach($validImages as $idx => $img)
                                @php
                                    $thumbPath = file_exists(public_path('uploads/thumbs/md_thumb_' . $img->url))
                                        ? asset('uploads/thumbs/md_thumb_' . $img->url)
                                        : (file_exists(public_path('uploads/thumbs/lg_thumb_' . $img->url))
                                            ? asset('uploads/thumbs/lg_thumb_' . $img->url)
                                            : asset('uploads/' . $img->url));
                                    $fullPath = file_exists(public_path('uploads/thumbs/lg_thumb_' . $img->url))
                                        ? asset('uploads/thumbs/lg_thumb_' . $img->url)
                                        : asset('uploads/' . $img->url);
                                @endphp
                                <div class="kian-thumb-item {{ $idx === 0 ? 'active' : '' }}" data-full-img="{{ $fullPath }}">
                                    <img src="{{ $thumbPath }}"
                                         alt="Thumbnail {{ $idx + 1 }}"
                                         onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Column 2: Product Info & Purchase Form --}}
                <div class="col-lg-6 col-md-6">
                    <div class="kian-meta-badges">
                        <span class="kian-meta-pill">
                            <i class="fa fa-tag text-warning"></i>
                            {{ getDataOfLang($product->category->name) }}
                        </span>
                        <span class="kian-meta-pill">
                            <i class="fa fa-barcode text-muted"></i>
                            كود: #{{ $product->product_code }}
                        </span>
                        @if($bvPoints > 0)
                            <span class="kian-badge-bv font-weight-bold" style="font-size: 12px; padding: 4px 12px;">
                                <i class="fa fa-gem"></i> الحجم التسويقي: {{ number_format($bvPoints, 0) }} BV
                            </span>
                        @endif
                        @if($isAvailable)
                            <span class="badge badge-success py-2 px-3" style="border-radius: var(--kian-radius-full); font-size: 12px;">
                                <i class="fa fa-check-circle mr-1"></i> متوفر بالمخزون ({{ $remainingStock }} قطعة)
                            </span>
                        @else
                            <span class="badge badge-danger py-2 px-3" style="border-radius: var(--kian-radius-full); font-size: 12px;">
                                <i class="fa fa-times-circle mr-1"></i> غير متوفر حالياً
                            </span>
                        @endif
                    </div>

                    <h1 class="kian-detail-title">{{ getDataOfLang($product->product_name) }}</h1>

                    {{-- Price Display Box --}}
                    <div class="kian-detail-price-box">
                        <div>
                            <span class="text-muted d-block" style="font-size: 12px; font-weight: 700;">السعر الحالي:</span>
                            <span class="kian-detail-price">
                                {{ number_format($curPrice, 2) }}
                                <small style="font-size: 15px; font-weight: 800; color: var(--kian-indigo);">{{ $product->getCurrencyCodeForGroup() }}</small>
                            </span>
                        </div>
                        @if($hasDiscount)
                            <div class="ml-3">
                                <span class="text-muted d-block" style="font-size: 12px;">السعر السابق:</span>
                                <span class="kian-detail-old-price">{{ number_format($oldPrice, 2) }}</span>
                                <span class="badge badge-danger ml-2">-{{ $discountPercent }}%</span>
                            </div>
                        @endif
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-4" style="color: var(--kian-text-secondary); font-size: 14px; line-height: 1.8;">
                        {!! nl2br(strip_tags(getDataOfLang($product->product_desc))) !!}
                    </div>

                    {{-- Variations: Colors & Sizes --}}
                    @if($product->product_type != 1 && !empty($common_colors))
                        {{-- Color Selector --}}
                        <div class="kian-option-group">
                            <span class="kian-option-label">
                                <i class="fa fa-palette text-warning mr-1"></i> اختر اللون:
                            </span>
                            <div class="kian-color-swatches">
                                @foreach($common_colors as $color => $var_sizes)
                                    <a href="{{ $curr_color == $color ? '#' : route('product.show', [$product->id, 'variation_id' => key($var_sizes)]) }}"
                                       class="kian-color-swatch {{ $curr_color == $color ? 'active' : '' }}"
                                       style="background-color: {{ $color }};"
                                       title="{{ $color }}"></a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Size Selector --}}
                        @if(isset($common_colors[$curr_color]))
                            <div class="kian-option-group">
                                <span class="kian-option-label">
                                    <i class="fa fa-ruler text-warning mr-1"></i> اختر المقاس:
                                </span>
                                <div class="kian-size-pills">
                                    @foreach($common_colors[$curr_color] as $var_id => $size)
                                        <a href="{{ $curr_variation->id == $var_id ? '#' : route('product.show', [$product->id, 'variation_id' => $var_id]) }}"
                                           class="kian-size-pill {{ $curr_variation->id == $var_id ? 'active' : '' }}">
                                            {{ $size }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- Quantity Selector & Add to Cart Action --}}
                    <div class="kian-purchase-row">
                        <div class="kian-qty-control">
                            <button type="button" class="kian-qty-btn kian-qty-minus">−</button>
                            <input type="number" name="quantity" class="update_cart kian-qty-input" id="update_cart" value="1" min="1" max="{{ $remainingStock > 0 ? $remainingStock : 1 }}">
                            <button type="button" class="kian-qty-btn kian-qty-plus">+</button>
                        </div>

                        @if($isPurchasable)
                            @if($isAvailable)
                                <button type="button" onclick="add_to_cart('{{ $curr_variation->id }}')" class="kian-btn-buy">
                                    <i class="fa fa-shopping-cart"></i>
                                    <span>@lang('lang.addtocart')</span>
                                </button>
                            @else
                                <button class="btn btn-secondary disabled py-2 px-4" disabled style="opacity: 0.6; cursor: not-allowed; border-radius: var(--kian-radius-md);">
                                    نفذت الكمية حالياً
                                </button>
                            @endif
                        @elseif(!\Illuminate\Support\Facades\Auth::check())
                            <a href="{{ route('login') }}" class="kian-btn-buy" style="background: var(--kian-primary);">
                                <i class="fa fa-sign-in-alt"></i>
                                <span>سجل دخولك للشراء</span>
                            </a>
                        @else
                            <button class="btn btn-secondary disabled py-2 px-4" disabled style="opacity: 0.6; cursor: not-allowed; border-radius: var(--kian-radius-md);">
                                غير متاح للشراء في منطقتك
                            </button>
                        @endif
                    </div>

                    {{-- Trust Features Pill --}}
                    <div class="mt-4 pt-3 d-flex flex-wrap" style="gap: 16px; border-top: 1px solid var(--kian-border); font-size: 13px; color: var(--kian-text-muted);">
                        <span><i class="fa fa-truck text-warning mr-1"></i> شحن سريع لباب المنزل</span>
                        <span><i class="fa fa-shield-alt text-success mr-1"></i> دفع إلكتروني آمن 100%</span>
                        <span><i class="fa fa-sync-alt text-info mr-1"></i> سياسة استبدال واسترجاع معتمدة</span>
                    </div>
                </div>
            </div>

            {{-- Tabs Section: Description, Specifications, Shipping --}}
            <div class="mt-5 pt-3">
                <ul class="kian-tabs-nav">
                    <li><button type="button" class="kian-tab-btn active" data-tab-target="tab-description">الوصف والتفاصيل</button></li>
                    <li><button type="button" class="kian-tab-btn" data-tab-target="tab-specs">المواصفات والبيانات الفنية</button></li>
                    <li><button type="button" class="kian-tab-btn" data-tab-target="tab-shipping">معلومات الشحن والاستلام</button></li>
                </ul>

                <div id="tab-description" class="kian-tab-pane active">
                    <div style="font-size: 15px; line-height: 1.8;">
                        {!! nl2br(strip_tags(getDataOfLang($product->product_desc))) !!}
                    </div>
                </div>

                <div id="tab-specs" class="kian-tab-pane">
                    <table class="table table-bordered" style="color: var(--kian-text-main); border-color: var(--kian-border);">
                        <tbody>
                            <tr>
                                <th style="width: 30%; background: var(--kian-surface-soft);">كود المنتج (SKU)</th>
                                <td>{{ $product->product_code }}</td>
                            </tr>
                            <tr>
                                <th style="background: var(--kian-surface-soft);">القسم الرئيسي</th>
                                <td>{{ getDataOfLang($product->category->name) }}</td>
                            </tr>
                            <tr>
                                <th style="background: var(--kian-surface-soft);">نقاط BV (الحجم التسويقي)</th>
                                <td>{{ number_format($bvPoints, 2) }} BV</td>
                            </tr>
                            <tr>
                                <th style="background: var(--kian-surface-soft);">العملة المعتمدة</th>
                                <td>{{ $product->getCurrencyCodeForGroup() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="tab-shipping" class="kian-tab-pane">
                    <p>يتم توصيل طلبات كيان عبر أفضل شركات الشحن السريع في الشرق الأوسط ومصر.</p>
                    <ul>
                        <li>مدة التوصيل المعتادة: من يومين إلى 5 أيام عمل حسب المحافظة أو الدولة.</li>
                        <li>يتم إشعارك برقم تتبع الشحنة فور إصدار الفاتورة وتجهيز الطلب.</li>
                        <li>لأي استفسار يرجى التواصل مع فريق الدعم الفني عبر نظام التذاكر أو <a href="mailto:info@kianorg.com">info@kianorg.com</a>.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Related Products Section --}}
        @if(isset($other_products) && $other_products->count() > 0)
            <div class="mt-5 pt-3">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3 class="font-weight-bold m-0" style="color: var(--kian-text-main); font-size: 22px;">
                        <i class="fa fa-sparkles text-warning mr-2"></i> منتجات مشابهة من نفس القسم
                    </h3>
                    <a href="{{ route('category.show', $product->product_cat) }}" class="text-warning font-weight-bold" style="font-size: 14px;">
                        عرض المزيد <i class="fa fa-arrow-left ml-1"></i>
                    </a>
                </div>

                <div class="kian-products-grid">
                    @foreach($other_products->take(4) as $relProduct)
                        @php
                            $relVar = available_variations($relProduct->variations)->first();
                            $relImgUrl = kian_product_image_url($relProduct, $relVar);
                        @endphp
                        <div class="kian-product-card">
                            <div class="kian-card-media">
                                <a href="{{ route('product.show', $relProduct->id) }}">
                                    <img src="{{ $relImgUrl }}"
                                         alt="{{ getDataOfLang($relProduct->product_name) }}"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('site/images/kian-product-placeholder.svg') }}';">
                                </a>
                                @if($relProduct->getBvForGroup() > 0)
                                    <div class="kian-card-badges">
                                        <span class="kian-badge-bv"><i class="fa fa-gem"></i> {{ number_format($relProduct->getBvForGroup(), 0) }} BV</span>
                                    </div>
                                @endif
                            </div>
                            <div class="kian-card-body">
                                <h4 class="kian-card-title">
                                    <a href="{{ route('product.show', $relProduct->id) }}">{{ getDataOfLang($relProduct->product_name) }}</a>
                                </h4>
                                <div class="kian-card-price-row">
                                    <span class="kian-price-current">
                                        {{ number_format($relProduct->getPriceForGroup(), 2) }} {{ $relProduct->getCurrencyCodeForGroup() }}
                                    </span>
                                </div>
                                <div class="kian-card-actions">
                                    <a href="{{ route('product.show', $relProduct->id) }}" class="kian-btn-cart">
                                        <span>عرض التفاصيل</span> <i class="fa fa-arrow-left"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@include('site.products.partials.promo_frame_styles')
@endsection