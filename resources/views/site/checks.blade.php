@extends('layouts.site.master')
@section('title', __('lang.checks'))
@section('styles')
    <style>
        .kian-checks-page {
            background-color: var(--kian-bg);
            min-height: 75vh;
            padding: 30px 0 60px;
        }

        .checks-hero-header {
            background: linear-gradient(135deg, #0b1f36 0%, #17385c 50%, #1e4b7a 100%);
            border-radius: var(--kian-radius-lg);
            padding: 28px 32px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(11, 31, 54, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .checks-hero-header::after {
            content: '';
            position: absolute;
            top: -40%;
            inset-inline-end: -5%;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(212, 168, 67, 0.22) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .checks-kpi-card {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-md);
            padding: 20px 22px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%;
        }

        .checks-kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
            border-color: var(--kian-indigo);
        }

        .check-card-item {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-md);
            padding: 20px 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .check-card-item::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            inset-inline-start: 0;
            width: 5px;
            background: linear-gradient(180deg, #10b981 0%, #059669 100%);
        }

        .check-card-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        .check-amount-highlight {
            font-size: 24px;
            font-weight: 900;
            color: var(--kian-text-main);
            letter-spacing: -0.02em;
        }

        .check-pill-metric {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            background: var(--kian-surface-soft);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-full);
            font-size: 12px;
            font-weight: 700;
            color: var(--kian-text-secondary);
        }

        .btn-download-check {
            background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
            color: #ffffff !important;
            font-weight: 800;
            font-size: 13px;
            padding: 10px 20px;
            border-radius: var(--kian-radius-md);
            border: none;
            box-shadow: 0 4px 14px rgba(67, 56, 202, 0.25);
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
        }

        .btn-download-check:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(67, 56, 202, 0.35);
            color: #ffffff !important;
        }
    </style>
@endsection

@section('content')
@php
    $currencyCode = current_currency_code();
    $calculatedWeeks = [];
    $sumTotalChecks = 0;
    $sumBinary = 0;
    $sumDirect = 0;

    if (isset($weeks) && count($weeks) > 0) {
        foreach ($weeks as $week) {
            $user_checks = \App\Entities\Transaction::where('toId', $user->id)
                ->where('type', 5)
                ->whereBetween('timestamp', [\Carbon\Carbon::parse($week['start_date'])->addHours(2), $week['end_date']])
                ->sum('cashAmount');

            $user_direct = getUserDirectBetweenDates($user->id, $week['start_date'], $week['end_date']);
            $user_checks_cash = (int)$user_checks;
            $user_direct_cash = isset($user_direct->total_cash) ? (int)$user_direct->total_cash : 0;
            $total = $user_checks_cash + $user_direct_cash;
            $date = new DateTime($week['end_date']);

            if ($total > 0) {
                $calculatedWeeks[] = [
                    'week_id' => $week['id'],
                    'binary' => $user_checks_cash,
                    'direct' => $user_direct_cash,
                    'total' => $total,
                    'date_formatted' => $date->format('d-m-Y'),
                    'date_spaced' => $date->format('d    m    Y'),
                ];
                $sumTotalChecks += $total;
                $sumBinary += $user_checks_cash;
                $sumDirect += $user_direct_cash;
            }
        }
    }
@endphp

<section class="kian-checks-page">
    <div class="container">
        {{-- Breadcrumbs --}}
        <ul class="kian-shop-breadcrumbs mb-3">
            <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li><a href="{{ route('site.bank') }}">@lang('lang.bank')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li class="font-weight-bold" style="color: var(--kian-indigo);">@lang('lang.checks')</li>
        </ul>

        @include('layouts.system.alert')

        {{-- Hero Header --}}
        <div class="checks-hero-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px; position: relative; z-index: 1;">
                <div>
                    <span class="badge mb-2" style="background: rgba(212, 168, 67, 0.2); color: #f5d379; border: 1px solid rgba(212, 168, 67, 0.4); border-radius: 999px; padding: 4px 14px; font-size: 12px; font-weight: 800;">
                        <i class="fa fa-award mr-1"></i> Creed Organization • نظام الشيكات المعتمد
                    </span>
                    <h1 class="text-white font-weight-bold mb-1" style="font-size: 26px;">
                        سجل الشيكات واستحقاقات الأرباح الأسبوعية
                    </h1>
                    <p class="text-light mb-0" style="font-size: 13.5px; opacity: 0.9;">
                        إجمالي الاستحقاقات الناتجة عن توازن الشبكة الثنائية والعمولات المباشرة مع إمكانية تحضير وتحميل الشيك الرسمي فورياً.
                    </p>
                </div>

                <div class="d-flex align-items-center" style="gap: 10px;">
                    <a href="{{ route('site.bank') }}" class="btn btn-sm btn-outline-light font-weight-bold" style="border-radius: var(--kian-radius-md); padding: 8px 18px;">
                        <i class="fa fa-wallet mr-1"></i> المحفظة والبنك
                    </a>
                </div>
            </div>
        </div>

        {{-- Summary KPI Ribbon --}}
        <div class="row mb-4" style="row-gap: 14px;">
            <div class="col-lg-3 col-6">
                <div class="checks-kpi-card">
                    <div class="text-muted font-weight-bold mb-1" style="font-size: 12px; text-transform: uppercase;">
                        إجمالي الشيكات المكتسبة
                    </div>
                    <div class="font-weight-bold" style="font-size: 24px; color: var(--kian-indigo);">
                        {{ number_format($sumTotalChecks) }} <small style="font-size: 12px; color: var(--kian-text-secondary);">{{ $currencyCode }}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="checks-kpi-card">
                    <div class="text-muted font-weight-bold mb-1" style="font-size: 12px; text-transform: uppercase;">
                        شيكات التوازن الثنائي
                    </div>
                    <div class="font-weight-bold" style="font-size: 24px; color: var(--kian-success);">
                        {{ number_format($sumBinary) }} <small style="font-size: 12px; color: var(--kian-text-secondary);">{{ $currencyCode }}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="checks-kpi-card">
                    <div class="text-muted font-weight-bold mb-1" style="font-size: 12px; text-transform: uppercase;">
                        عمولات المبيعات المباشرة
                    </div>
                    <div class="font-weight-bold" style="font-size: 24px; color: #3b82f6;">
                        {{ number_format($sumDirect) }} <small style="font-size: 12px; color: var(--kian-text-secondary);">{{ $currencyCode }}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="checks-kpi-card">
                    <div class="text-muted font-weight-bold mb-1" style="font-size: 12px; text-transform: uppercase;">
                        عدد الأسابيع المستحقة
                    </div>
                    <div class="font-weight-bold" style="font-size: 24px; color: var(--kian-gold);">
                        {{ count($calculatedWeeks) }} <small style="font-size: 12px; color: var(--kian-text-secondary);">أسبوع</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Checks List --}}
        @if(count($calculatedWeeks) > 0)
            <div class="mb-4">
                @foreach($calculatedWeeks as $chk)
                    <div class="check-card-item">
                        <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px;">
                            <div class="d-flex align-items-center" style="gap: 14px;">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                    <i class="fa fa-money-check-alt"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <h4 class="m-0 font-weight-bold" style="font-size: 16px; color: var(--kian-text-main);">
                                            شيك الأسبوع رقم #{{ $chk['week_id'] }}
                                        </h4>
                                        <span class="badge badge-success" style="font-size: 11px; padding: 3px 8px;">مكتمل ومستحق</span>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 12px;">
                                        <i class="fa fa-calendar-alt mr-1"></i> تاريخ نهاية الأسبوع: <strong>{{ $chk['date_formatted'] }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center flex-wrap" style="gap: 16px;">
                                <div class="d-none d-md-flex align-items-center" style="gap: 8px;">
                                    <span class="check-pill-metric">
                                        توازن: <strong>{{ number_format($chk['binary']) }}</strong>
                                    </span>
                                    <span class="check-pill-metric">
                                        مباشر: <strong>{{ number_format($chk['direct']) }}</strong>
                                    </span>
                                </div>

                                <div class="text-md-right">
                                    <span class="d-block text-muted" style="font-size: 11px; font-weight: 700;">صافي الشيك</span>
                                    <div class="check-amount-highlight">
                                        {{ number_format($chk['total']) }} <small style="font-size: 13px; font-weight: 700; color: var(--kian-indigo);">{{ $currencyCode }}</small>
                                    </div>
                                </div>

                                <div>
                                    <a class="downloadCheck btn-download-check kian-btn-shimmer"
                                       data-week="{{ $chk['week_id'] }}"
                                       data-amount="{{ $chk['total'] }}"
                                       data-date="{{ $chk['date_spaced'] }}"
                                       href="javascript:void(0)">
                                        <i class="fa fa-download"></i>
                                        <span>تحميل الشيك</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card p-5 text-center" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: var(--kian-radius-lg);">
                <i class="fa fa-receipt mb-3 text-muted" style="font-size: 46px;"></i>
                <h4 class="font-weight-bold" style="color: var(--kian-text-main);">لا توجد شيكات مستحقة حالياً</h4>
                <p class="text-muted mb-3" style="max-width: 480px; margin: 0 auto;">
                    عند تحقيق توازنات في شبكتك الثنائية أو إتمام مبيعات بالرابط المباشر، ستظهر شيكاتك الأسبوعية هنا تلقائياً لتتمكن من تنزيلها وتوثيقها.
                </p>
                <div>
                    <a href="{{ route('shop.index') }}" class="kian-btn-primary" style="padding: 8px 24px; font-size: 13px;">
                        تصفح المنتجات والباقات <i class="fa fa-arrow-left ml-1"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Hidden assets required for client-side Canvas rendering in app.js --}}
<img src="/site/images/check.jpg" class="hide" style="display: none;">
<canvas id="cnv" class="hide" width="1381" height="651" style="display: none; width:1381px; height: 651px"></canvas>
@endsection

@section('scripts')
<script>
    var weeklyEarning = true;
    var userFullname = '{!! addslashes($user->fullname) !!}';
</script>
@endsection
