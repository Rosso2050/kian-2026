@extends('layouts.site.master')
@section('title',__('lang.my_cart'))
@section('styles')
<style>
    :root {
        --cart-ink: #1a2332;
        --cart-muted: #6b7785;
        --cart-line: #e6ebf0;
        --cart-surface: #ffffff;
        --cart-soft: #f4f7fa;
        --cart-accent: #0f766e;
        --cart-accent-2: #0d9488;
        --cart-warn: #b45309;
        --cart-danger: #b91c1c;
    }

    html[data-theme="dark"] {
        --cart-ink: #f8fafc;
        --cart-muted: #94a3b8;
        --cart-line: #1e293b;
        --cart-surface: #121927;
        --cart-soft: #172033;
        --cart-accent: #14b8a6;
        --cart-accent-2: #2dd4bf;
    }
    html[data-theme="dark"] .form-control,
    html[data-theme="dark"] select.form-control {
        background-color: #172033 !important;
        border-color: #243149 !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .cart-subtitle {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] .cart-hint {
        background: var(--cart-soft) !important;
        border-color: var(--cart-line) !important;
        color: #93c5fd !important;
    }
    html[data-theme="dark"] #cashback-replace-box .cashback-panel {
        background: var(--cart-soft) !important;
        border-color: var(--cart-line) !important;
    }
    html[data-theme="dark"] .cashback-title {
        color: var(--cart-accent-2) !important;
    }
    html[data-theme="dark"] .cashback-help {
        color: #94a3b8 !important;
    }

    .cart-page {
        padding-bottom: 48px;
    }
    .cart-page .content-title {
        margin-bottom: 8px;
    }
    .cart-page .content-title .title {
        font-size: 28px;
        font-weight: 700;
        color: var(--cart-ink);
        letter-spacing: -0.02em;
    }
    .cart-subtitle {
        color: #475569;
        margin-bottom: 22px;
        font-size: 15px;
        font-weight: 500;
    }

    .cart-layout {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -12px;
    }
    .cart-main {
        width: 66.666%;
        padding: 0 12px;
    }
    .cart-side {
        width: 33.333%;
        padding: 0 12px;
    }
    @media (max-width: 991px) {
        .cart-main, .cart-side { width: 100%; }
        .cart-side { margin-top: 20px; }
    }

    .cart-card {
        background: var(--cart-surface);
        border: 1px solid var(--cart-line);
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(26, 35, 50, 0.04);
        overflow: hidden;
        margin-bottom: 18px;
    }
    .cart-card-header {
        padding: 16px 18px;
        border-bottom: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        color: #fff;
        position: relative;
    }
    .cart-card-header::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: rgba(255,255,255,.28);
    }
    .cart-card-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #fff;
        letter-spacing: 0;
        text-shadow: 0 1px 0 rgba(0,0,0,.12);
    }
    .cart-card-header .cart-chip {
        background: rgba(255,255,255,.18);
        border-color: rgba(255,255,255,.28);
        color: #fff;
    }

    /* Distinct colorful headers */
    .cart-card-header.is-items {
        background: linear-gradient(135deg, #0ea5a4 0%, #0f766e 55%, #115e59 100%);
    }
    .cart-card-header.is-shipping {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 55%, #1e3a8a 100%);
    }
    .cart-card-header.is-summary {
        background: linear-gradient(135deg, #d97706 0%, #b45309 55%, #92400e 100%);
    }

    .cart-card-body {
        padding: 18px;
    }

    .cart-item {
        display: flex;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid var(--cart-line);
    }
    .cart-item:last-child { border-bottom: 0; padding-bottom: 0; }
    .cart-item:first-child { padding-top: 0; }
    .cart-item-img {
        width: 78px;
        height: 78px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--cart-soft);
        border: 1px solid var(--cart-line);
        flex-shrink: 0;
    }
    .cart-item-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cart-item-body { flex: 1; min-width: 0; }
    .cart-item-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--cart-ink);
        margin: 0 0 6px;
        line-height: 1.35;
    }
    .cart-item-title a { color: inherit; }
    .cart-item-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 8px;
    }
    .cart-chip {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: #eef6f5;
        color: var(--cart-accent);
        border: 1px solid #d5ebe8;
    }
    .cart-chip.is-muted {
        background: #f3f5f7;
        color: var(--cart-muted);
        border-color: var(--cart-line);
    }
    .cart-item-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .cart-item-price {
        font-size: 16px;
        font-weight: 700;
        color: var(--cart-ink);
    }
    .cart-item-qty {
        color: var(--cart-muted);
        font-size: 13px;
    }
    .cart-item-remove {
        color: var(--cart-danger);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }
    .cart-item-remove:hover { text-decoration: underline; color: #991b1b; }

    .cart-form .form-group {
        margin-bottom: 14px;
    }
    .cart-form .control-label,
    .cart-form label {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        text-transform: none;
        letter-spacing: 0;
        margin-bottom: 7px;
        display: block;
    }
    .cart-form .form-control {
        border-radius: 10px;
        border-color: #d7dee6;
        height: 42px;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .cart-form .form-control:focus {
        border-color: var(--cart-accent-2);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
    }
    .cart-form textarea.form-control { height: auto; min-height: 42px; }
    .cart-form .shipping-desc {
        color: #475569;
        font-size: 14px;
        font-weight: 500;
        margin: 0 0 16px;
        line-height: 1.55;
    }

    .pay-method-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .pay-method {
        position: relative;
    }
    .pay-method input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .pay-method label {
        margin: 0 !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 88px;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid var(--cart-line);
        background: var(--cart-surface);
        color: var(--cart-ink);
        font-size: 13px !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: all .15s ease;
    }
    .pay-method input:checked + label {
        border-color: var(--cart-accent);
        background: rgba(15, 118, 110, 0.12);
        color: var(--cart-accent);
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.18);
    }
    .pay-method input:disabled + label {
        opacity: .45;
        cursor: not-allowed;
    }

    .cart-summary {
        position: sticky;
        top: 16px;
    }
    .summary-total-table {
        width: 100%;
        margin: 0;
    }
    .summary-total-table td {
        border: 0 !important;
        padding: 8px 0 !important;
        vertical-align: middle;
        color: var(--cart-ink);
    }
    .summary-total-table tr + tr td {
        border-top: 1px dashed var(--cart-line) !important;
    }
    .checkout-price-original.is-struck {
        text-decoration: line-through;
        color: #9aa3ad;
        font-size: 14px;
    }
    .summary-payable td {
        padding-top: 12px !important;
    }
    .summary-payable-label {
        font-size: 15px;
        font-weight: 700;
    }
    .summary-payable-value {
        font-size: 24px;
        font-weight: 800;
        color: var(--cart-danger);
        letter-spacing: -0.02em;
    }

    #cashback-replace-box .cashback-panel {
        border: 1px solid #b7e4d8;
        border-radius: 12px;
        padding: 14px;
        background: linear-gradient(145deg, #f3fbf8 0%, #e7f6f1 100%);
        margin-bottom: 14px;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    #cashback-replace-box.is-active .cashback-panel {
        border-color: var(--cart-accent);
        box-shadow: 0 10px 24px rgba(15, 118, 110, 0.14);
        transform: translateY(-1px);
    }
    #cashback-replace-box label {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
        margin: 0;
        font-weight: normal;
        text-transform: none;
        letter-spacing: 0;
    }
    #cashback-replace-box input[type="checkbox"] {
        margin-top: 4px;
        width: 18px;
        height: 18px;
        accent-color: var(--cart-accent);
    }
    .cashback-title {
        color: #0f766e;
        font-size: 16px;
        font-weight: 800;
        display: block;
        margin-bottom: 6px;
    }
    .cashback-help {
        display: block;
        color: #134e4a;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 10px;
        font-weight: 500;
    }
    .cashback-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: #0f766e;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
    }

    #checkout-price-banner {
        display: none;
        margin: 0 0 14px;
        padding: 14px;
        border-radius: 12px;
        background: linear-gradient(135deg, #102a27 0%, #0f766e 55%, #14b8a6 100%);
        color: #fff;
        animation: cartBannerIn .28s ease;
    }
    #checkout-price-banner .banner-label {
        font-size: 12px;
        opacity: .85;
        margin-bottom: 4px;
    }
    #checkout-price-banner .banner-price {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }
    #checkout-price-banner .banner-compare {
        margin-top: 6px;
        font-size: 12px;
        opacity: .9;
    }
    #checkout-price-banner .banner-compare s {
        opacity: .75;
    }
    @keyframes cartBannerIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-checkout {
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 15px;
        font-weight: 800;
        color: #fff !important;
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
        box-shadow: 0 10px 20px rgba(15, 118, 110, 0.25);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-checkout:hover,
    .btn-checkout:focus {
        color: #fff !important;
        transform: translateY(-1px);
        box-shadow: 0 14px 24px rgba(15, 118, 110, 0.3);
    }

    .cart-hint {
        border-radius: 12px;
        border: 1px solid #cfe3f5;
        background: #f3f8fd;
        color: #1e4b73;
        padding: 12px 14px;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .form-row-2 {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -8px;
    }
    .form-row-2 > .form-col {
        width: 50%;
        padding: 0 8px;
    }
    @media (max-width: 767px) {
        .form-row-2 > .form-col { width: 100%; }
        .cart-item-img { width: 64px; height: 64px; }
    }
</style>
@endsection
@section('content')
    <section id="content" class="cart-page">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ route('home') }}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.my_cart')</li>
                </ul>
            </div>
        </div>

        <div class="container">
            <header class="content-title">
                <h1 class="title">@lang('lang.cart')</h1>
            </header>
            <p class="cart-subtitle">@lang('lang.cart_page_subtitle')</p>

                            @include('layouts.system.alert')

            <form action="{{ route('checkout') }}" method="post" id="shipping-form" enctype="multipart/form-data" class="cart-form">
                @csrf
                <input name="courses_count" value="{{ $courses_count }}" type="hidden">
                <input name="user_courses_count" value="{{ $user_courses_count ?? 0 }}" type="hidden">

                <div class="cart-layout">
                    <div class="cart-main">
                        <div class="cart-card">
                            <div class="cart-card-header is-items">
                                <h3>@lang('lang.cart_items')</h3>
                                <span class="cart-chip">{{ $cartItems->count() }} @lang('lang.items')</span>
                            </div>
                            <div class="cart-card-body">
                                @forelse($cartItems as $cartItem)
                                    @php
                                        $attrs = \App\Entities\ProductAttribute::where('variation_id', $cartItem['id'])->get(['name', 'value']);
                                                $productId = $cartItem['product_id'] ?? null;
                                                $href = $productId ? route('product.show', [$productId, 'variation_id' => $cartItem['id']]) : 'javascript:void(0)';
                                                $name = $cartItem['name'] ?? 'Item';
                                                $image = $cartItem['image'] ?? '';
                                                $price = $cartItem['price'] ?? 0;
                                                $qty = $cartItem['quantity'] ?? 0;
                                        $bv = ($cartItem['product_bv'] ?? 0) * $qty;
                                                $catName = isset($cartItem['product_cat']) ? getDataOfLang(optional(\App\Entities\Category::find($cartItem['product_cat']))->name) : '';
                                            @endphp
                                    <div class="cart-item">
                                        <div class="cart-item-img">
                                            <a href="{{ $href }}"><img src="{{ $image }}" alt="{{ $name }}"></a>
                                        </div>
                                        <div class="cart-item-body">
                                            <h4 class="cart-item-title"><a href="{{ $href }}">{{ $name }}</a></h4>
                                            <div class="cart-item-meta">
                                                @if($catName)
                                                    <span class="cart-chip is-muted">{{ $catName }}</span>
                                                @endif
                                                <span class="cart-chip">{{ (float) $bv }} @lang('lang.cv')</span>
                                                @foreach($attrs as $attr)
                                                    <span class="cart-chip is-muted">{{ $attr['name'] }}: {{ $attr['value'] }}</span>
                                                @endforeach
                                            </div>
                                            <div class="cart-item-foot">
                                                <div>
                                                    <span class="cart-item-price">{{ number_format((float) ($price * $qty), 2) }} {{ current_currency_code() }}</span>
                                                    <span class="cart-item-qty"> × {{ $qty }} ({{ number_format((float) $price, 2) }} {{ current_currency_code() }})</span>
                                                </div>
                                                <a href="javascript:void(0)" onclick="cart_delete_item({{ $cartItem['id'] }})" class="cart-item-remove">
                                                    @lang('lang.delete')
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted" style="margin:0;">@lang('lang.empty_cart')</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="cart-card">
                            <div class="cart-card-header is-shipping">
                                <h3>@lang('lang.shipping_details')</h3>
                            </div>
                            <div class="cart-card-body">
                                <p class="shipping-desc">@lang('lang.Enter your shipping detail.')</p>

                                <div class="form-group">
                                    <label>@lang('lang.payment_method')</label>
                                    <div class="pay-method-group">
                                        @php
                                            $showEc = payment_ec_enabled();
                                            $showFawaterk = payment_fawaterk_enabled();
                                            $showPc = !disable_pc();
                                            $defaultPay = $showEc ? 'ec' : ($showFawaterk ? 'fawaterk' : ($showPc ? 'pc' : null));
                                        @endphp

                                        @if(!$showEc && !$showFawaterk && !$showPc && !$enable_coupons)
                                            <div class="alert alert-warning mb-0">@lang('lang.payment_methods_unavailable')</div>
                                        @else
                                            @if($showEc)
                                                <div class="pay-method">
                                                    <input id="ec" name="payment_method" value="ec" type="radio" {{ $defaultPay === 'ec' ? 'checked' : '' }}>
                                                    <label for="ec">{{ __('lang.ec') }}</label>
                                                </div>
                                            @endif

                                            @if($showPc)
                                                <div class="pay-method">
                                                    <input id="pc" name="payment_method" value="pc" type="radio" {{ $defaultPay === 'pc' ? 'checked' : '' }}>
                                                    <label for="pc">{{ __('lang.pc') }}</label>
                                                </div>
                                            @endif

                                            @if($showFawaterk)
                                                <div class="pay-method">
                                                    <input id="fawaterk" name="payment_method" value="fawaterk" type="radio" {{ $defaultPay === 'fawaterk' ? 'checked' : '' }}>
                                                    <label for="fawaterk">{{ __('lang.fawaterk') }}</label>
                                                </div>
                                            @endif

                                            @if($showPc && $enable_coupons)
                                                <div class="pay-method">
                                                    <input id="coupon" name="payment_method" value="coupon" type="radio">
                                                    <label for="coupon">{{ __('lang.coupon') }}</label>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                @if($courses_count > 0)
                                    <div class="form-group">
                                        <label>@lang('lang.recorded_courses')</label>
                                        <select id="selected_recorded_courses" name="selected_recorded_courses[]" class="form-control" multiple required>
                                            {!! $courses_options !!}
                                        </select>
                                        <small class="text-muted">@lang('lang.choose') {{ $courses_count }} @lang('lang.recorded_courses')</small>
                                    </div>
                                @endif

                                @if(($user_courses_count ?? 0) > 0)
                                    <div class="form-group">
                                        <label>@lang('lang.Course')</label>
                                        <small class="text-muted" style="display:block;margin-bottom:8px;">@lang('lang.choose') {{ $user_courses_count }} @lang('lang.Course')</small>
                                        @for($i = 0; $i < ($user_courses_count ?? 0); $i++)
                                            <select name="selected_courses[]" class="form-control" style="margin-bottom:8px;" required>
                                                <option value="">@lang('lang.choose')</option>
                                                @foreach(($courses ?? []) as $course)
                                                    <option value="{{ $course->id }}" {{ (string) old("selected_courses.$i") === (string) $course->id ? 'selected' : '' }}>
                                                        {{ getDataOfLang($course->title) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endfor
                                    </div>
                                @endif

                                <div class="form-row-2">
                                    <div class="form-col form-group">
                                        <label for="country_id">@lang('lang.country')</label>
                                        <select onchange="select_change('#country_id', '#city_id', '{{ route('get_cities').'?id=' }}')"
                                                id="country_id" name="country_id" class="form-control">
                                            @foreach(\App\Entities\Country::orderBy('name_'.app()->getLocale())->get(['id','name_'.app()->getLocale()]) as $country)
                                                <option {{ $user->country_id == $country->id ? 'selected' : '' }} value="{{ $country->id }}">
                                                    {{ $country['name_'.app()->getLocale()] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-col form-group">
                                        <label for="city_id">@lang('lang.city')</label>
                                        <select name="city_id" id="city_id" class="form-control">
                                            @foreach(\App\Entities\City::where('country_id', $user->country_id)->get() as $city)
                                                <option value="{{ $city['id'] }}" {{ $user->city_id == $city['id'] ? 'selected' : '' }}>
                                                    {{ $city['name_'.app()->getLocale()] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="address">@lang('lang.address')</label>
                                    <input class="form-control" name="address" id="address" value="{{ $user->address }}" type="text" required>
                                </div>

                                <div class="form-row-2">
                                    <div class="form-col form-group">
                                        <label for="mobile">@lang('lang.mobile')</label>
                                        <input class="form-control" name="mobile" id="mobile" value="{{ $user->mobile }}" type="text" maxlength="15" required>
                                    </div>
                                    <div class="form-col form-group">
                                        <label for="suit_hours">@lang('lang.delivery_suit_time')</label>
                                        <select class="form-control" name="suit_hours" id="suit_hours">
                                            @foreach(SuitHours as $suitHour)
                                                <option value="{{ $suitHour }}">{{ $suitHour }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row-2">
                                    <div class="form-col form-group">
                                        <label for="other_person_name">@lang('lang.other_person_name')</label>
                                        <input class="form-control" name="other_person_name" id="other_person_name" type="text" required>
                                    </div>
                                    <div class="form-col form-group">
                                        <label for="other_person_mobile">@lang('lang.other_person_mobile')</label>
                                        <input class="form-control" name="other_person_mobile" id="other_person_mobile" type="text" maxlength="15" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cart-side">
                        <div class="cart-summary">
                            <div class="cart-card" id="checkout-summary-box">
                                <div class="cart-card-header is-summary">
                                    <h3>@lang('lang.order_summary')</h3>
                                </div>
                                <div class="cart-card-body">
                                    @if(!empty($can_replace_cashback) && $expected_cashback > 0)
                                        <div id="cashback-replace-box">
                                            <div class="cashback-panel">
                                                <label>
                                                    <input type="checkbox" name="cashback_replace" id="cashback_replace" value="1">
                                                    <span>
                                                        <span class="cashback-title">@lang('lang.cashback_replace')</span>
                                                        <span class="cashback-help">
                                                            @lang('lang.cashback_replace_help', [
                                                                'amount' => number_format($expected_cashback, 0),
                                                                'agencies' => $cashback_agencies,
                                                                'bv' => (int) $cartBv,
                                                            ])
                                                        </span>
                                                        <span class="cashback-badge">
                                                            @lang('lang.cashback_replace_discount'):
                                                            <strong id="cashback-replace-amount">{{ number_format($expected_cashback, 2) }}</strong>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    @elseif(!empty($cashback_eligible_user) && (float) ($expected_cashback ?? 0) <= 0)
                                        <div class="cart-hint">
                                            @lang('lang.cashback_replace_need_package')
                                            <small>(CV: {{ (int) ($cartBv ?? 0) }})</small>
                                        </div>
                                    @endif

                                    <div id="checkout-price-banner">
                                        <div class="banner-label">@lang('lang.cashback_replace_new_price_label')</div>
                                        <div class="banner-price"><span id="checkout-banner-price">0</span></div>
                                        <div class="banner-compare">
                                            <s id="checkout-banner-old">0</s>
                                            →
                                            <strong id="checkout-banner-new">0</strong>
                                            (@lang('lang.cashback_replace_saved') <span id="checkout-banner-saved">0</span>)
                                        </div>
                                    </div>

                                    {{-- Promo Code Section --}}
                                    <div class="cart-promo-section mb-3 p-3 text-right" style="background:var(--cart-surface-alt, #f8fafc); border:1px dashed var(--cart-line, #cbd5e1); border-radius:10px;">
                                        <label class="font-weight-bold mb-2" style="font-size:14px; color:var(--cart-ink);">
                                            <i class="fa fa-ticket text-primary"></i> كود الخصم (Promo Code)
                                        </label>
                                        
                                        <div id="promo-input-group" class="input-group" style="{{ isset($appliedPromo) ? 'display:none;' : '' }}">
                                            <input type="text" id="promo_code_input" class="form-control text-uppercase" 
                                                   placeholder="ادخل كود الخصم..." style="letter-spacing:1px; font-weight:600;" value="{{ $appliedPromo['code'] ?? '' }}">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-primary" id="btn_apply_promo" style="min-width:70px;">
                                                    تطبيق
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Error alert for rejection reason --}}
                                        <div id="promo-error-box" class="alert alert-danger mt-2 mb-0" style="display:none; font-size:13px; line-height:1.5;">
                                            <i class="fa fa-exclamation-circle"></i> <strong id="promo-error-msg"></strong>
                                        </div>

                                        {{-- Success alert --}}
                                        <div id="promo-success-box" class="alert alert-success mt-2 mb-0" style="{{ isset($appliedPromo) ? '' : 'display:none;' }}; font-size:13px;">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="fa fa-check-circle"></i> كود الخصم: <strong id="promo-applied-code">{{ $appliedPromo['code'] ?? '' }}</strong>
                                                    <div class="small text-muted" id="promo-applied-msg">
                                                        @if(isset($appliedPromo))
                                                            تم تفعيل كود الخصم ({{ $appliedPromo['title'] ?? '' }}) بقيمة {{ $appliedPromo['discount_formatted'] }}
                                                        @endif
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-danger" id="btn_remove_promo" title="إلغاء الخصم">
                                                    <i class="fa fa-times"></i> إلغاء
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="hidden" name="promo_code" id="hidden_checkout_promo_code" value="{{ $appliedPromo['code'] ?? '' }}">

                                    <table class="summary-total-table">
                                        <tbody>
                                        <tr>
                                            <td>@lang('lang.total')</td>
                                            <td class="text-right">
                                                <span id="checkout-cart-total" class="checkout-price-original {{ isset($appliedPromo) ? 'is-struck' : '' }}">{{ number_format((float) \Cart::getTotal(), 2) }}</span> {{ current_currency_code() }}
                                        </td>
                                        </tr>
                                        <tr id="checkout-promo-row" style="{{ isset($appliedPromo) && $appliedPromo['discount'] > 0 ? '' : 'display:none;' }}">
                                            <td style="color:#16a34a; font-weight:600;">
                                                <i class="fa fa-ticket"></i> كود الخصم (<span id="summary-promo-code">{{ $appliedPromo['code'] ?? '' }}</span>)
                                            </td>
                                            <td class="text-right" style="color:#16a34a;font-weight:700;">
                                                − <span id="checkout-promo-value">{{ isset($appliedPromo) ? number_format($appliedPromo['discount'], 2) : '0.00' }}</span> {{ current_currency_code() }}
                                            </td>
                                        </tr>
                                        <tr id="checkout-cashback-row" style="display:none;">
                                            <td style="color:#0f766e;">@lang('lang.cashback_replace_discount')</td>
                                            <td class="text-right" style="color:#0f766e;font-weight:700;">
                                                − <span id="checkout-cashback-value">0</span> {{ current_currency_code() }}
                                        </td>
                                        </tr>
                                        <tr id="checkout-payable-row" class="summary-payable" style="display:none;">
                                            <td class="summary-payable-label">@lang('lang.payable_now')</td>
                                            <td class="text-right">
                                                <span id="checkout-payable-total" class="summary-payable-value">{{ number_format((float) \Cart::getTotal(), 2) }}</span> {{ current_currency_code() }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                                    <button type="submit" class="btn btn-checkout">@lang('lang.checkout')</button>
                                </div>
                        </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        function select_change(country_input, city_input, url) {
            if ($(country_input).val() !== "") {
                $(city_input).empty();
                $.ajax({
                    url: url + $(country_input).val(),
                    type: 'get',
                    dataType: 'json',
                    success: function (response) {
                        var out = '';
                        for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name_{{ app()->getLocale() }}'] + '</option>';
                        }
                        $(city_input).html(out);
                        $(city_input).change();
                    }
                });
            } else {
                $(city_input).empty();
            }
        }

    $(function () {
        @if($courses_count > 0)
        try {
            $('#selected_recorded_courses').select2({
                maximumSelectionLength: {{ $courses_count }},
                width: '100%'
            });
        } catch (e) {}
        @endif

        var cartTotal = {{ (float) \Cart::getTotal() }};
        var promoDiscount = {{ isset($appliedPromo) ? (float) $appliedPromo['discount'] : 0 }};
        var hasCashbackEligible = {{ !empty($can_replace_cashback) && $expected_cashback > 0 ? 'true' : 'false' }};
        var cashback = {{ !empty($expected_cashback) ? (float) $expected_cashback : 0 }};
        var $cb = $('#cashback_replace');
        var $pc = $('#pc');
        var $coupon = $('#coupon');
        var $ec = $('#ec');

        function formatNum(n) {
            return (Math.round(n * 100) / 100).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function updateAllTotals() {
            var isCashbackActive = hasCashbackEligible && $cb.is(':checked');
            var currentCashback = isCashbackActive ? cashback : 0;
            var payable = Math.max(cartTotal - promoDiscount - currentCashback, 0);

            if (promoDiscount > 0) {
                $('#checkout-promo-row').show();
                $('#checkout-promo-value').text(formatNum(promoDiscount));
                $('#checkout-cart-total').addClass('is-struck');
                $('#checkout-payable-row').show();
            } else {
                $('#checkout-promo-row').hide();
                if (!isCashbackActive) {
                    $('#checkout-cart-total').removeClass('is-struck');
                    $('#checkout-payable-row').hide();
                }
            }

            if (isCashbackActive) {
                if ($ec.length) $ec.prop('checked', true);
                if ($pc.length) $pc.prop('disabled', true);
                if ($coupon.length) $coupon.prop('disabled', true);

                $('#cashback-replace-box').addClass('is-active');
                $('#checkout-cart-total').addClass('is-struck');
                $('#checkout-cashback-row, #checkout-payable-row').show();
                $('#checkout-price-banner').stop(true, true).fadeIn(180);
                $('#checkout-cashback-value').text(formatNum(cashback));
                $('#checkout-banner-price').text(formatNum(payable));
                $('#checkout-banner-old').text(formatNum(cartTotal));
                $('#checkout-banner-new').text(formatNum(payable));
                $('#checkout-banner-saved').text(formatNum(cashback + promoDiscount));
            } else {
                if ($pc.length) $pc.prop('disabled', false);
                if ($coupon.length) $coupon.prop('disabled', false);

                $('#cashback-replace-box').removeClass('is-active');
                $('#checkout-cashback-row').hide();
                $('#checkout-price-banner').hide();
            }

            $('#checkout-payable-total').text(formatNum(payable));
        }

        // ================= Promo Code Logic =================
        $('#btn_apply_promo').on('click', function () {
            var code = $('#promo_code_input').val().trim();
            if (!code) {
                $('#promo-error-msg').text('يرجى كتابة كود الخصم أولاً.');
                $('#promo-error-box').slideDown();
                return;
            }

            var selectedPM = $('input[name="payment_method"]:checked').val() || 'ec';
            var $btn = $(this);
            $btn.prop('disabled', true).text('جاري التحقق...');
            $('#promo-error-box').slideUp();

            $.ajax({
                url: '{{ route("cart.promo.apply") }}',
                type: 'POST',
                data: {
                    code: code,
                    payment_method: selectedPM,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function (res) {
                    $btn.prop('disabled', false).text('تطبيق');
                    if (res.success) {
                        promoDiscount = parseFloat(res.discount) || 0;
                        $('#hidden_checkout_promo_code').val(res.code);
                        $('#promo-applied-code').text(res.code);
                        $('#promo-applied-msg').text(res.message);
                        $('#summary-promo-code').text(res.code);
                        $('#promo-input-group').hide();
                        $('#promo-success-box').slideDown();
                        $('#promo-error-box').hide();
                        updateAllTotals();
                    } else {
                        promoDiscount = 0;
                        $('#hidden_checkout_promo_code').val('');
                        $('#promo-error-msg').text(res.error_reason);
                        $('#promo-error-box').slideDown();
                        $('#promo-success-box').hide();
                        updateAllTotals();
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).text('تطبيق');
                    var msg = 'حدث خطأ أثناء فحص كود الخصم، يرجى المحاولة ثانية.';
                    if (xhr.responseJSON && xhr.responseJSON.error_reason) {
                        msg = xhr.responseJSON.error_reason;
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#promo-error-msg').text(msg);
                    $('#promo-error-box').slideDown();
                }
            });
        });

        $('#promo_code_input').on('keypress', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                $('#btn_apply_promo').click();
            }
        });

        $('#btn_remove_promo').on('click', function () {
            $.ajax({
                url: '{{ route("cart.promo.remove") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function () {
                    promoDiscount = 0;
                    $('#hidden_checkout_promo_code').val('');
                    $('#promo_code_input').val('');
                    $('#promo-success-box').hide();
                    $('#promo-input-group').show();
                    $('#promo-error-box').hide();
                    updateAllTotals();
                }
            });
        });

        $cb.on('change click', function() {
            updateAllTotals();
        });

        $(document).on('change', 'input[name="payment_method"]', function () {
            var method = $(this).val();

            if (hasCashbackEligible) {
                if (method !== 'ec') {
                    if ($cb.is(':checked')) {
                        $cb.prop('checked', false);
                    }
                    $('#cashback-replace-box').hide();
                    updateAllTotals();
                } else {
                    $('#cashback-replace-box').show();
                }
            }

            var appliedCode = $('#hidden_checkout_promo_code').val();
            if (appliedCode) {
                $.ajax({
                    url: '{{ route("cart.promo.apply") }}',
                    type: 'POST',
                    data: {
                        code: appliedCode,
                        payment_method: method,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (!res.success) {
                            promoDiscount = 0;
                            $('#hidden_checkout_promo_code').val('');
                            $('#promo-applied-code').text('');
                            $('#promo-success-box').hide();
                            $('#promo-input-group').show();
                            $('#promo_code_input').val(appliedCode);
                            $('#promo-error-msg').text(res.error_reason);
                            $('#promo-error-box').slideDown();
                            updateAllTotals();
                        } else {
                            promoDiscount = parseFloat(res.discount) || 0;
                            updateAllTotals();
                        }
                    }
                });
            }
        });

        updateAllTotals();
    });
    </script>
@endsection
