@extends('layouts.site.master')
@section('title', 'تفاصيل كود الخصم: ' . $promo->code)

@section('content')
<style>
    .promo-landing-wrapper {
        padding: 50px 0;
        min-height: 70vh;
    }
    .promo-card-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        border-radius: 20px;
        color: #fff;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.25);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .promo-card-hero::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(234, 179, 8, 0.25) 0%, rgba(234, 179, 8, 0) 70%);
        pointer-events: none;
    }
    .promo-discount-pill {
        display: inline-block;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #fff;
        font-weight: 800;
        font-size: 28px;
        padding: 8px 24px;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        margin-bottom: 20px;
    }
    .promo-code-container {
        background: rgba(255, 255, 255, 0.08);
        border: 2px dashed rgba(245, 158, 11, 0.8);
        border-radius: 14px;
        padding: 18px 24px;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        max-width: 480px;
        width: 100%;
        margin: 25px 0;
        backdrop-filter: blur(8px);
    }
    .promo-code-string {
        font-family: 'Courier New', monospace;
        font-size: 32px;
        font-weight: 900;
        letter-spacing: 3px;
        color: #fbbf24;
    }
    .btn-copy-code {
        background: #f59e0b;
        color: #0f172a;
        font-weight: 700;
        border: none;
        padding: 10px 22px;
        border-radius: 10px;
        cursor: pointer;
        transition: all .2s ease;
    }
    .btn-copy-code:hover {
        background: #fbbf24;
        transform: translateY(-2px);
        color: #000;
    }
    .promo-detail-item {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border-right: 4px solid #3b82f6;
        height: 100%;
    }
    .promo-detail-item .detail-icon {
        font-size: 22px;
        color: #3b82f6;
        margin-bottom: 8px;
    }
    .promo-detail-item .detail-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
    }
    .promo-detail-item .detail-value {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 4px;
    }
</style>

<div class="promo-landing-wrapper">
    <div class="container">
        {{-- Hero Banner --}}
        <div class="promo-card-hero text-center mb-5">
            <div class="d-flex justify-content-center align-items-center flex-wrap mb-2">
                @if($promo->featured_badge)
                    <div class="badge badge-warning text-dark font-weight-bold px-3 py-2 m-1" style="font-size:14px; border-radius: 30px;">
                        <i class="fa fa-star"></i> {{ $promo->featured_badge }}
                    </div>
                @endif

                @if($promo->countryGroup)
                    <div class="badge badge-info text-white font-weight-bold px-3 py-2 m-1" style="font-size:14px; border-radius: 30px;">
                        {{ country_group_flag($promo->countryGroup) }} مخصص لـ {{ $promo->countryGroup->name_ar }}
                    </div>
                @else
                    <div class="badge badge-success text-white font-weight-bold px-3 py-2 m-1" style="font-size:14px; border-radius: 30px;">
                        🌍 متاح لجميع مجموعات الدول
                    </div>
                @endif
            </div>

            <h1 class="font-weight-bold text-white mb-3" style="font-size: 36px;">{{ $promo->title }}</h1>

            <div>
                <span class="promo-discount-pill">
                    خصم {{ $promo->formatted_discount }}
                </span>
            </div>

            @if($promo->description)
                <p class="text-light lead mx-auto" style="max-width: 700px; opacity: 0.9;">
                    {{ $promo->description }}
                </p>
            @endif

            {{-- Big Code Box with Copy Button --}}
            <div>
                <div class="promo-code-container mx-auto">
                    <span class="promo-code-string" id="display-promo-code">{{ $promo->code }}</span>
                    <button type="button" class="btn btn-copy-code" id="btn-copy-landing" onclick="copyPromoLanding('{{ $promo->code }}')">
                        <i class="fa fa-copy"></i> <span id="copy-text-landing">نسخ الكود</span>
                    </button>
                </div>
            </div>

            <div class="mt-2">
                @if($promo->isExpired())
                    <span class="badge badge-danger p-2" style="font-size:14px;"><i class="fa fa-clock-o"></i> عذراً، هذا الكود منتهي الصلاحية</span>
                @elseif(!$promo->status)
                    <span class="badge badge-secondary p-2" style="font-size:14px;"><i class="fa fa-ban"></i> هذا الكود غير متاح حالياً</span>
                @else
                    <span class="badge badge-success p-2" style="font-size:14px;"><i class="fa fa-check-circle"></i> الكود فعال ومتاح للاستخدام الآن</span>
                @endif
            </div>
        </div>

        {{-- Details & Terms Grid --}}
        <h3 class="font-weight-bold text-dark text-right mb-4">
            <i class="fa fa-list-alt text-primary"></i> الشروط وتفاصيل كود الخصم:
        </h3>

        <div class="row">
            {{-- 1. Min Order --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="promo-detail-item" style="border-right-color: #10b981;">
                    <i class="fa fa-shopping-basket detail-icon" style="color: #10b981;"></i>
                    <div class="detail-label">الحد الأدنى للطلب</div>
                    <div class="detail-value">
                        @if($promo->min_order_total > 0)
                            {{ number_format($promo->min_order_total, 2) }} {{ $promo->currency_code }}
                        @else
                            بدون حد أدنى للطلب
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. Validity Period --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="promo-detail-item" style="border-right-color: #f59e0b;">
                    <i class="fa fa-calendar detail-icon" style="color: #f59e0b;"></i>
                    <div class="detail-label">فترة الصلاحية</div>
                    <div class="detail-value" style="font-size: 15px;">
                        @if($promo->end_date)
                            ساري حتى: {{ $promo->end_date->format('Y-m-d') }}
                        @else
                            متاح حتى نفاد الكمية
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. Scope --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="promo-detail-item" style="border-right-color: #6366f1;">
                    <i class="fa fa-tags detail-icon" style="color: #6366f1;"></i>
                    <div class="detail-label">الأقسام المشمولة</div>
                    <div class="detail-value" style="font-size: 14px;">
                        @if($promo->category_scope === 'specific')
                            {{ implode('، ', $promo->category_names) }}
                        @else
                            جميع أقسام ومنتجات المتجر
                        @endif
                    </div>
                </div>
            </div>

            {{-- 4. Payment Methods --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="promo-detail-item" style="border-right-color: #ec4899;">
                    <i class="fa fa-credit-card detail-icon" style="color: #ec4899;"></i>
                    <div class="detail-label">طرق الدفع المسموحة</div>
                    <div class="detail-value" style="font-size: 14px;">
                        {{ implode('، ', $promo->payment_method_labels) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Call To Action --}}
        <div class="text-center mt-5">
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-5 py-3 font-weight-bold" style="border-radius: 30px; font-size: 18px;">
                <i class="fa fa-shopping-cart"></i> ابدأ التسوق الآن واستخدم كود الخصم
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function copyPromoLanding(code) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(code).then(function() {
                showCopySuccess();
            }).catch(function() {
                fallbackCopy(code);
            });
        } else {
            fallbackCopy(code);
        }
    }

    function fallbackCopy(text) {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showCopySuccess();
        } catch (err) {
            alert('الكود: ' + text);
        }
        document.body.removeChild(textArea);
    }

    function showCopySuccess() {
        var btn = $('#btn-copy-landing');
        var text = $('#copy-text-landing');
        var orig = text.text();
        text.text('تم النسخ بنجاح ✓');
        btn.css('background', '#10b981').css('color', '#fff');
        setTimeout(function() {
            text.text(orig);
            btn.css('background', '#f59e0b').css('color', '#0f172a');
        }, 2500);
    }
</script>
@endsection
