@if(isset($featuredPromos) && $featuredPromos->count() > 0)
@php
    $themes = [
        [
            'id' => 'gold',
            'class' => 'promo-theme-gold',
            'color' => '#f59e0b',
            'secondary' => '#fbbf24',
            'gradient' => 'linear-gradient(135deg, #150f02 0%, #2b1903 50%, #1c1202 100%)',
            'border' => 'rgba(245, 158, 11, 0.5)',
            'hover_border' => '#f59e0b',
            'glow' => 'rgba(245, 158, 11, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
            'badge_color' => '#0f172a',
            'btn_bg' => '#f59e0b',
            'btn_color' => '#0f172a',
            'btn_hover_bg' => '#fbbf24',
            'btn_hover_color' => '#000000',
            'icon' => 'fa-star',
        ],
        [
            'id' => 'emerald',
            'class' => 'promo-theme-emerald',
            'color' => '#10b981',
            'secondary' => '#34d399',
            'gradient' => 'linear-gradient(135deg, #021a13 0%, #064030 50%, #03241b 100%)',
            'border' => 'rgba(16, 185, 129, 0.5)',
            'hover_border' => '#10b981',
            'glow' => 'rgba(16, 185, 129, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
            'badge_color' => '#ffffff',
            'btn_bg' => '#10b981',
            'btn_color' => '#ffffff',
            'btn_hover_bg' => '#34d399',
            'btn_hover_color' => '#022c22',
            'icon' => 'fa-gift',
        ],
        [
            'id' => 'sapphire',
            'class' => 'promo-theme-sapphire',
            'color' => '#3b82f6',
            'secondary' => '#60a5fa',
            'gradient' => 'linear-gradient(135deg, #091326 0%, #1a3268 50%, #0b1731 100%)',
            'border' => 'rgba(59, 130, 246, 0.5)',
            'hover_border' => '#3b82f6',
            'glow' => 'rgba(59, 130, 246, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
            'badge_color' => '#ffffff',
            'btn_bg' => '#3b82f6',
            'btn_color' => '#ffffff',
            'btn_hover_bg' => '#60a5fa',
            'btn_hover_color' => '#091326',
            'icon' => 'fa-tag',
        ],
        [
            'id' => 'violet',
            'class' => 'promo-theme-violet',
            'color' => '#a855f7',
            'secondary' => '#c084fc',
            'gradient' => 'linear-gradient(135deg, #190929 0%, #3d0c64 50%, #200836 100%)',
            'border' => 'rgba(168, 85, 247, 0.5)',
            'hover_border' => '#a855f7',
            'glow' => 'rgba(168, 85, 247, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #a855f7 0%, #7e22ce 100%)',
            'badge_color' => '#ffffff',
            'btn_bg' => '#a855f7',
            'btn_color' => '#ffffff',
            'btn_hover_bg' => '#c084fc',
            'btn_hover_color' => '#190929',
            'icon' => 'fa-bolt',
        ],
        [
            'id' => 'ruby',
            'class' => 'promo-theme-ruby',
            'color' => '#f43f5e',
            'secondary' => '#fb7185',
            'gradient' => 'linear-gradient(135deg, #240810 0%, #5e0c22 50%, #300612 100%)',
            'border' => 'rgba(244, 63, 94, 0.5)',
            'hover_border' => '#f43f5e',
            'glow' => 'rgba(244, 63, 94, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #f43f5e 0%, #be123c 100%)',
            'badge_color' => '#ffffff',
            'btn_bg' => '#f43f5e',
            'btn_color' => '#ffffff',
            'btn_hover_bg' => '#fb7185',
            'btn_hover_color' => '#240810',
            'icon' => 'fa-fire',
        ],
        [
            'id' => 'cyan',
            'class' => 'promo-theme-cyan',
            'color' => '#06b6d4',
            'secondary' => '#22d3ee',
            'gradient' => 'linear-gradient(135deg, #031c20 0%, #0d4a58 50%, #05262c 100%)',
            'border' => 'rgba(6, 182, 212, 0.5)',
            'hover_border' => '#06b6d4',
            'glow' => 'rgba(6, 182, 212, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #06b6d4 0%, #0891b2 100%)',
            'badge_color' => '#ffffff',
            'btn_bg' => '#06b6d4',
            'btn_color' => '#ffffff',
            'btn_hover_bg' => '#22d3ee',
            'btn_hover_color' => '#031c20',
            'icon' => 'fa-snowflake',
        ],
        [
            'id' => 'orange',
            'class' => 'promo-theme-orange',
            'color' => '#f97316',
            'secondary' => '#fb923c',
            'gradient' => 'linear-gradient(135deg, #241103 0%, #582405 50%, #2e1201 100%)',
            'border' => 'rgba(249, 115, 22, 0.5)',
            'hover_border' => '#f97316',
            'glow' => 'rgba(249, 115, 22, 0.25)',
            'badge_bg' => 'linear-gradient(135deg, #f97316 0%, #c2410c 100%)',
            'badge_color' => '#ffffff',
            'btn_bg' => '#f97316',
            'btn_color' => '#ffffff',
            'btn_hover_bg' => '#fb923c',
            'btn_hover_color' => '#241103',
            'icon' => 'fa-trophy',
        ],
    ];
@endphp

<style>
    .featured-promo-section {
        margin: 25px 0 35px;
    }
    .promo-banner-card {
        border-radius: 18px;
        padding: 26px 30px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        border-width: 2px;
        border-style: solid;
        margin-bottom: 22px;
    }
    .promo-banner-card:hover {
        transform: translateY(-3px);
    }
    .promo-banner-card::before {
        content: '';
        position: absolute;
        top: -60px;
        left: -60px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        pointer-events: none;
    }
    .promo-banner-card::after {
        content: '';
        position: absolute;
        bottom: -70px;
        right: -70px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        pointer-events: none;
        opacity: 0.5;
    }

    .promo-badge-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 800;
        font-size: 13px;
        padding: 5px 16px;
        border-radius: 50px;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }
    .promo-banner-title {
        font-size: 26px;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 6px;
        line-height: 1.35;
    }
    .promo-banner-discount {
        font-size: 32px;
        font-weight: 900;
        line-height: 1.2;
    }
    .promo-banner-desc {
        color: #e2e8f0;
        opacity: 0.9;
        font-size: 14px;
        max-width: 650px;
        margin-bottom: 0;
        line-height: 1.6;
    }
    .hero-code-wrapper {
        background: rgba(0, 0, 0, 0.4);
        border: 2px dashed;
        border-radius: 12px;
        padding: 10px 18px;
        display: inline-flex;
        align-items: center;
        gap: 14px;
        backdrop-filter: blur(8px);
    }
    .hero-code-val {
        font-family: 'Courier New', Courier, monospace;
        font-size: 24px;
        font-weight: 900;
        letter-spacing: 2px;
    }
    .btn-hero-copy-quick {
        font-weight: 800;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        cursor: pointer;
        transition: all .2s ease;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-hero-copy-quick:hover {
        transform: scale(1.04);
    }
    .btn-promo-toggle {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        padding: 9px 22px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 13px;
        transition: all .2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-promo-toggle:hover {
        background: rgba(255, 255, 255, 0.22);
        border-color: #ffffff;
        color: #ffffff;
        transform: translateY(-2px);
    }
    .btn-promo-toggle.active {
        background: rgba(255, 255, 255, 0.25);
        border-color: #ffffff;
    }

    {{-- Themes CSS Generation --}}
    @foreach($themes as $idx => $t)
    .{{ $t['class'] }} {
        background: {{ $t['gradient'] }};
        border-color: {{ $t['border'] }};
        box-shadow: 0 10px 28px rgba(0,0,0,0.3), 0 0 25px {{ $t['glow'] }};
    }
    .{{ $t['class'] }}:hover {
        border-color: {{ $t['hover_border'] }};
        box-shadow: 0 16px 36px rgba(0,0,0,0.4), 0 0 35px {{ $t['glow'] }};
    }
    .{{ $t['class'] }}::before {
        background: radial-gradient(circle, {{ $t['glow'] }} 0%, transparent 70%);
    }
    .{{ $t['class'] }}::after {
        background: radial-gradient(circle, {{ $t['glow'] }} 0%, transparent 70%);
    }
    .{{ $t['class'] }} .promo-badge-tag {
        background: {{ $t['badge_bg'] }};
        color: {{ $t['badge_color'] }};
        box-shadow: 0 4px 12px {{ $t['glow'] }};
    }
    .{{ $t['class'] }} .promo-banner-discount {
        color: {{ $t['secondary'] }};
        text-shadow: 0 2px 14px {{ $t['glow'] }};
    }
    .{{ $t['class'] }} .hero-code-wrapper {
        border-color: {{ $t['secondary'] }};
    }
    .{{ $t['class'] }} .hero-code-val {
        color: {{ $t['secondary'] }};
    }
    .{{ $t['class'] }} .btn-hero-copy-quick {
        background: {{ $t['btn_bg'] }};
        color: {{ $t['btn_color'] }};
    }
    .{{ $t['class'] }} .btn-hero-copy-quick:hover {
        background: {{ $t['btn_hover_bg'] }};
        color: {{ $t['btn_hover_color'] }};
    }
    .{{ $t['class'] }} .promo-divider-theme {
        border-top: 1px dashed {{ $t['border'] }};
    }
    .{{ $t['class'] }} .promo-icon-theme {
        color: {{ $t['secondary'] }};
    }
    @endforeach

    /* Inline Expandable Details Panel */
    .promo-card-details-panel {
        display: none;
        margin-top: 22px;
        padding-top: 22px;
        animation: promoPanelFadeIn 0.35s ease;
    }
    .promo-card-details-panel.is-open {
        display: block;
    }
    @keyframes promoPanelFadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .promo-inner-term-card {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        padding: 12px 16px;
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        backdrop-filter: blur(8px);
        transition: all .2s ease;
    }
    .promo-inner-term-card:hover {
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.3);
    }
    .promo-term-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.12);
    }
    .promo-term-content-box {
        flex-grow: 1;
    }
    .promo-term-label-text {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 700;
        margin-bottom: 2px;
        display: block;
    }
    .promo-term-val-text {
        font-size: 14px;
        font-weight: 800;
        color: #ffffff;
        word-break: break-word;
        line-height: 1.4;
    }
    .promo-tag-pill-inline {
        display: inline-block;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        margin: 2px 2px 2px 0;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }
    .btn-promo-share-link {
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s ease;
    }
</style>

<div class="featured-promo-section">
    <div class="container">
        @foreach($featuredPromos as $index => $promo)
            @php
                $theme = $themes[$index % count($themes)];
                $panelId = 'promo-details-' . $promo->id;
                $currency = $promo->currency_code;
                $shareMessage = "🎉 كود خصم مميز من متجر كيان: {$promo->code}\n"
                    . "💰 قيمة الخصم: {$promo->formatted_discount}\n"
                    . ($promo->countryGroup ? "🌍 المنطقة: {$promo->countryGroup->name_ar}\n" : "")
                    . ($promo->min_order_total > 0 ? "🛒 الحد الأدنى للطلب: " . number_format($promo->min_order_total, 2) . " {$currency}\n" : "🛒 الحد الأدنى: بدون حد أدنى\n")
                    . "📂 الأقسام المشمولة: " . ($promo->category_scope === 'specific' ? implode('، ', $promo->category_names) : 'جميع أقسام المتجر') . "\n"
                    . "🔗 تفاصيل العرض: " . route('site.promo.show', $promo->code);
            @endphp
            <div class="promo-banner-card {{ $theme['class'] }}" id="promo-card-{{ $promo->id }}">
                {{-- Top Card Row --}}
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-7 text-right">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                            <span class="promo-badge-tag ml-2">
                                <i class="fa {{ $theme['icon'] }}"></i> {{ $promo->featured_badge ?: 'عرض خاص ومميز' }}
                            </span>
                            @if($promo->countryGroup)
                                <span class="badge badge-info text-white font-weight-bold px-2 py-1" style="font-size:12px; border-radius: 12px;">
                                    {{ country_group_flag($promo->countryGroup) }} {{ $promo->countryGroup->name_ar }}
                                </span>
                            @endif
                        </div>
                        <h2 class="promo-banner-title">{{ $promo->title }}</h2>
                        <div class="promo-banner-discount mb-2">
                            خصم {{ $promo->formatted_discount }}
                        </div>
                        @if($promo->description)
                            <p class="promo-banner-desc">
                                {{ Str::limit(strip_tags($promo->description), 130) }}
                            </p>
                        @endif
                    </div>

                    <div class="col-lg-5 col-md-5 text-center mt-3 mt-md-0">
                        <div class="hero-code-wrapper">
                            <span class="hero-code-val">{{ $promo->code }}</span>
                            <button type="button" class="btn-hero-copy-quick" onclick="copyPromoCodeDirect('{{ $promo->code }}', this)">
                                <i class="fa fa-copy"></i> نسخ الكود
                            </button>
                        </div>

                        <div class="mt-3">
                            <button type="button" 
                                    class="btn-promo-toggle" 
                                    data-target="{{ $panelId }}"
                                    onclick="togglePromoCardDetails('{{ $panelId }}', this)">
                                <i class="fa fa-info-circle promo-icon-theme"></i>
                                <span class="toggle-text">عرض التفاصيل والشروط</span>
                                <i class="fa fa-chevron-down mr-1 toggle-icon" style="font-size: 11px;"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Expandable Inline Details Section --}}
                <div id="{{ $panelId }}" class="promo-card-details-panel promo-divider-theme">
                    <div class="row">
                        {{-- 1. Discount Value --}}
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="promo-inner-term-card">
                                <div class="promo-term-icon-box" style="color: #34d399;">
                                    <i class="fa fa-percent"></i>
                                </div>
                                <div class="promo-term-content-box text-right">
                                    <span class="promo-term-label-text">قيمة الخصم</span>
                                    <span class="promo-term-val-text">{{ $promo->formatted_discount }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Minimum Order Total --}}
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="promo-inner-term-card">
                                <div class="promo-term-icon-box" style="color: #60a5fa;">
                                    <i class="fa fa-shopping-cart"></i>
                                </div>
                                <div class="promo-term-content-box text-right">
                                    <span class="promo-term-label-text">الحد الأدنى للطلب</span>
                                    <span class="promo-term-val-text">
                                        {{ $promo->min_order_total > 0 ? number_format($promo->min_order_total, 2) . ' ' . $currency : 'بدون حد أدنى للطلب' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Validity Period --}}
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="promo-inner-term-card">
                                <div class="promo-term-icon-box" style="color: #fbbf24;">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <div class="promo-term-content-box text-right">
                                    <span class="promo-term-label-text">فترة الصلاحية</span>
                                    <span class="promo-term-val-text" style="font-size: 13px;">
                                        @if($promo->start_date && $promo->end_date)
                                            من {{ $promo->start_date->format('Y-m-d') }} إلى {{ $promo->end_date->format('Y-m-d') }}
                                        @elseif($promo->end_date)
                                            ساري حتى: {{ $promo->end_date->format('Y-m-d H:i') }}
                                        @elseif($promo->start_date)
                                            يبدأ من: {{ $promo->start_date->format('Y-m-d') }}
                                        @else
                                            مفتوح الصلاحية بدون تاريخ انتهاء
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- 4. Covered Categories --}}
                        <div class="col-md-12 col-lg-6 mb-3">
                            <div class="promo-inner-term-card">
                                <div class="promo-term-icon-box" style="color: #f472b6;">
                                    <i class="fa fa-th-large"></i>
                                </div>
                                <div class="promo-term-content-box text-right">
                                    <span class="promo-term-label-text">الأقسام المشمولة بالخصم</span>
                                    <div class="mt-1">
                                        @if($promo->category_scope === 'specific')
                                            @foreach($promo->category_names as $cname)
                                                <span class="promo-tag-pill-inline">{{ $cname }}</span>
                                            @endforeach
                                        @else
                                            <span class="promo-tag-pill-inline" style="background: rgba(16, 185, 129, 0.35); border-color: rgba(16, 185, 129, 0.6);">
                                                <i class="fa fa-check"></i> جميع أقسام ومنتجات المتجر
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 5. Payment Methods --}}
                        <div class="col-md-12 col-lg-6 mb-3">
                            <div class="promo-inner-term-card">
                                <div class="promo-term-icon-box" style="color: #c084fc;">
                                    <i class="fa fa-credit-card"></i>
                                </div>
                                <div class="promo-term-content-box text-right">
                                    <span class="promo-term-label-text">طرق الدفع المتاحة</span>
                                    <div class="mt-1">
                                        @foreach($promo->payment_method_labels as $pmLabel)
                                             <span class="promo-tag-pill-inline" style="background: rgba(139, 92, 246, 0.35); border-color: rgba(139, 92, 246, 0.6);">
                                                {{ $pmLabel }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 6. Usage Limits --}}
                        <div class="col-md-6 col-lg-6 mb-3">
                            <div class="promo-inner-term-card">
                                <div class="promo-term-icon-box" style="color: #22d3ee;">
                                    <i class="fa fa-refresh"></i>
                                </div>
                                <div class="promo-term-content-box text-right">
                                    <span class="promo-term-label-text">مرات الاستخدام المتبقية</span>
                                    <span class="promo-term-val-text">
                                        @if(!is_null($promo->usage_limit))
                                            {{ max(0, $promo->usage_limit - $promo->times_used) }} متبقي من أصل {{ $promo->usage_limit }}
                                        @else
                                            استخدام غير محدود
                                        @endif
                                        @if(!is_null($promo->usage_limit_per_user))
                                            <small style="opacity: 0.8; font-weight: normal;">({{ $promo->usage_limit_per_user }} مرة لكل عميل)</small>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- 7. Extra Description if any --}}
                        @if($promo->description)
                            <div class="col-md-6 col-lg-6 mb-3">
                                <div class="promo-inner-term-card">
                                    <div class="promo-term-icon-box" style="color: #e2e8f0;">
                                        <i class="fa fa-info-circle"></i>
                                    </div>
                                    <div class="promo-term-content-box text-right">
                                        <span class="promo-term-label-text">شروط وتفاصيل إضافية</span>
                                        <span class="promo-term-val-text" style="font-weight: 500; font-size: 13px; opacity: 0.9;">
                                            {{ strip_tags($promo->description) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Expanded Section Footer Action Bar --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between mt-2 pt-3 border-top" style="border-color: rgba(255, 255, 255, 0.15) !important;">
                        <div>
                            <a href="https://api.whatsapp.com/send?text={{ rawurlencode($shareMessage) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-success btn-promo-share-link">
                                <i class="fa fa-whatsapp"></i> مشاركة عبر واتساب
                            </a>
                            <a href="{{ route('site.promo.show', $promo->code) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-light btn-promo-share-link mr-1">
                                <i class="fa fa-external-link"></i> صفحة العرض
                            </a>
                        </div>
                        <div class="mt-2 mt-sm-0">
                            <button type="button" 
                                    class="btn btn-sm btn-outline-light btn-promo-share-link"
                                    onclick="togglePromoCardDetails('{{ $panelId }}', document.querySelector('[data-target=\'{{ $panelId }}\']'))">
                                <i class="fa fa-chevron-up"></i> إخفاء التفاصيل
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    function togglePromoCardDetails(panelId, btn) {
        var panel = document.getElementById(panelId);
        if (!panel) return;

        var isOpen = panel.classList.contains('is-open');

        if (isOpen) {
            panel.classList.remove('is-open');
            panel.style.display = 'none';
            if (btn) {
                btn.classList.remove('active');
                var text = btn.querySelector('.toggle-text');
                if (text) text.innerText = 'عرض التفاصيل والشروط';
                var icon = btn.querySelector('.toggle-icon');
                if (icon) {
                    icon.className = 'fa fa-chevron-down mr-1 toggle-icon';
                }
            }
        } else {
            panel.classList.add('is-open');
            panel.style.display = 'block';
            if (btn) {
                btn.classList.add('active');
                var text = btn.querySelector('.toggle-text');
                if (text) text.innerText = 'إخفاء التفاصيل والشروط';
                var icon = btn.querySelector('.toggle-icon');
                if (icon) {
                    icon.className = 'fa fa-chevron-up mr-1 toggle-icon';
                }
            }
        }
    }

    function copyPromoCodeDirect(code, btn) {
        if (!code) return;
        var onSuccess = function() {
            if (!btn) return;
            var origHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-check"></i> تم النسخ ✓';
            btn.style.filter = 'brightness(1.25)';
            setTimeout(function() {
                btn.innerHTML = origHtml;
                btn.style.filter = 'none';
            }, 2200);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(code).then(onSuccess).catch(function() {
                fallbackCopyTextDirect(code, onSuccess);
            });
        } else {
            fallbackCopyTextDirect(code, onSuccess);
        }
    }

    function fallbackCopyTextDirect(text, onSuccess) {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        textArea.style.top = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            if (onSuccess) onSuccess();
        } catch (e) {}
        document.body.removeChild(textArea);
    }
</script>
@endif
