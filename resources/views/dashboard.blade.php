@extends('layouts.system.master')
@section('title', __('lang.dashboard'))
@section('styles')
    <link href="{{url('system')}}/dist/css/pages/dashboard1.css" rel="stylesheet">
    <style>
        :root {
            --dash-primary: #4338ca;
            --dash-primary-grad: linear-gradient(135deg, #3730a3 0%, #4f46e5 100%);
            --dash-gold-grad: linear-gradient(135deg, #b45309 0%, #d97706 50%, #f59e0b 100%);
            --dash-teal-grad: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
            --dash-card-bg: #ffffff;
            --dash-border: #e2e8f0;
            --dash-text: #0f172a;
            --dash-muted: #64748b;
        }

        .dashboard-hero {
            background: linear-gradient(135deg, #0b1f36 0%, #17385c 50%, #1e4b7a 100%);
            border-radius: 18px;
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(11, 31, 54, 0.18);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dashboard-hero::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(15, 158, 168, 0.25) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .dashboard-kpi-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .dashboard-kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }

        .dashboard-kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #e2e8f0;
        }

        .dashboard-kpi-card.kpi-expenses::before { background: linear-gradient(90deg, #ef4444, #dc2626); }
        .dashboard-kpi-card.kpi-orders::before { background: linear-gradient(90deg, #3b82f6, #2563eb); }
        .dashboard-kpi-card.kpi-users::before { background: linear-gradient(90deg, #10b981, #059669); }
        .dashboard-kpi-card.kpi-markets::before { background: linear-gradient(90deg, #f59e0b, #d97706); }

        .kpi-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .kpi-value {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .kpi-label {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* Date Filter Card Modernized */
        .date-filter-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            padding: 22px 26px;
            margin-bottom: 24px;
        }

        .btn-filter {
            background: linear-gradient(135deg, #0f2c4c 0%, #15506f 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 10px 22px;
            border-radius: 10px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(15, 44, 76, 0.2);
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 44, 76, 0.3);
            color: #ffffff;
        }

        .btn-preset {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            border-radius: 8px;
            padding: 5px 12px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-preset:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Grand Total Expenses Bar */
        .grand-total-bar {
            background: linear-gradient(135deg, #0d233a 0%, #12375b 60%, #184b7a 100%);
            border-radius: 16px;
            padding: 24px 30px;
            margin: 20px 0 24px;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(13, 35, 58, 0.25);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .grand-total-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.12), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .grand-total-amount {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 900;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        /* Modernized Category Boxes */
        .category-box {
            border-radius: 14px;
            padding: 20px 22px;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            margin-bottom: 20px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 120px;
        }

        .category-box:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.22);
        }

        .category-box::after {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .category-amount {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .category-name {
            font-size: 1.05rem;
            font-weight: 700;
            opacity: 0.95;
        }

        .category-count {
            font-size: 0.85rem;
            opacity: 0.88;
            margin-top: 6px;
            font-weight: 600;
        }

        /* Modern Gradient Palettes for Categories */
        .cat-grad-1  { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); }
        .cat-grad-2  { background: linear-gradient(135deg, #6b21a8 0%, #9333ea 100%); }
        .cat-grad-3  { background: linear-gradient(135deg, #0369a1 0%, #0284c7 100%); }
        .cat-grad-4  { background: linear-gradient(135deg, #047857 0%, #10b981 100%); }
        .cat-grad-5  { background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%); }
        .cat-grad-6  { background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%); }
        .cat-grad-7  { background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); }
        .cat-grad-8  { background: linear-gradient(135deg, #475569 0%, #64748b 100%); }
        .cat-grad-9  { background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); }
        .cat-grad-10 { background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%); }
        .cat-grad-11 { background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%); }
        .cat-grad-12 { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
        .cat-grad-13 { background: linear-gradient(135deg, #9a3412 0%, #f97316 100%); }
        .cat-grad-14 { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        .cat-grad-15 { background: linear-gradient(135deg, #15803d 0%, #22c55e 100%); }
        .cat-grad-16 { background: linear-gradient(135deg, #374151 0%, #4b5563 100%); }
        .cat-grad-17 { background: linear-gradient(135deg, #881337 0%, #e11d48 100%); }

        /* Multi-Country Hub Banner */
        .countries-status-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .country-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            transition: all 0.2s ease;
        }

        .country-pill-badge:hover {
            background: #eff6ff;
            border-color: #3b82f6;
            transform: translateY(-2px);
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(255, 255, 255, 0.25);
            border-top: 4px solid #38bdf8;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
@endsection

@section('content')
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    {{-- 1. Executive Welcome & Quick Stats Hero --}}
    <div class="dashboard-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px; position: relative; z-index: 1;">
            <div>
                <span class="badge" style="background: rgba(255, 255, 255, 0.15); color: #7dd3fc; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 700; margin-bottom: 8px; display: inline-block;">
                    <i class="fa fa-shield-alt mr-1"></i> لوحة التحكم المركزية • KIAN SYSTEM
                </span>
                <h2 class="text-white font-weight-bold mb-1" style="font-size: 26px;">
                    @lang('lang.Welcome'), {{ \Illuminate\Support\Facades\Auth::user()->name }}
                </h2>
                <p class="mb-0 text-light" style="font-size: 13.5px; opacity: 0.9;">
                    إدارة العمليات المالية، المصروفات، والأسواق المعتمدة لكافة الدول النشطة.
                </p>
            </div>

            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                <a href="{{ route('admin.country_groups.index') }}" class="btn btn-sm" style="background: rgba(255, 255, 255, 0.16); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 10px; font-weight: 700; padding: 8px 16px;">
                    <i class="fa fa-globe mr-1"></i> إدارة الدول ({{ $activeCountryGroups->count() }})
                </a>
                <a href="{{ route('home') }}" class="btn btn-sm btn-warning text-dark font-weight-bold" style="border-radius: 10px; padding: 8px 18px;">
                    <i class="fa fa-store mr-1"></i> المتجر الرئيسي
                </a>
            </div>
        </div>
    </div>

    @include('layouts.system.alert')

    {{-- 2. Top KPI Cards Ribbon --}}
    <div class="row mb-4" style="row-gap: 16px;">
        <div class="col-lg-3 col-md-6 col-12">
            <div class="dashboard-kpi-card kpi-expenses">
                <div class="kpi-icon-wrap" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                    <i class="fa fa-receipt"></i>
                </div>
                <div class="kpi-value">{{ number_format(collect($expenseSummary)->sum('amount')) }} <small style="font-size: 14px; font-weight: 700;">EGP</small></div>
                <div class="kpi-label">إجمالي مصروفات الفترة</div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="dashboard-kpi-card kpi-orders">
                <div class="kpi-icon-wrap" style="background: rgba(59, 130, 246, 0.12); color: #3b82f6;">
                    <i class="fa fa-shopping-bag"></i>
                </div>
                <div class="kpi-value">{{ number_format($ordersCount ?? 0) }}</div>
                <div class="kpi-label">طلبات الفترة المحددة</div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="dashboard-kpi-card kpi-users">
                <div class="kpi-icon-wrap" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                    <i class="fa fa-users"></i>
                </div>
                <div class="kpi-value">{{ number_format($totalUsers ?? 0) }}</div>
                <div class="kpi-label">إجمالي الأعضاء بالمنظومة</div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="dashboard-kpi-card kpi-markets">
                <div class="kpi-icon-wrap" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                    <i class="fa fa-globe-americas"></i>
                </div>
                <div class="kpi-value">{{ $activeCountryGroups->count() }} <small style="font-size: 14px; font-weight: 700;">دول</small></div>
                <div class="kpi-label">الأسواق الإقليمية المفعّلة</div>
            </div>
        </div>
    </div>

    {{-- 3. Active Regional Markets Status Bar --}}
    <div class="countries-status-card">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: 10px;">
            <div class="d-flex align-items-center" style="gap: 8px;">
                <i class="fa fa-globe text-primary" style="font-size: 18px;"></i>
                <h5 class="font-weight-bold m-0" style="color: #0f172a; font-size: 15px;">نظام الدول والعملات المفعّلة حالياً:</h5>
            </div>
            <a href="{{ route('admin.country_groups.index') }}" class="btn btn-sm btn-outline-primary font-weight-bold" style="border-radius: 8px; font-size: 12px;">
                إعدادات الأسواق والأسعار <i class="fa fa-cog mr-1"></i>
            </a>
        </div>
        <div class="d-flex flex-wrap" style="gap: 10px;">
            @foreach($activeCountryGroups as $cg)
                <a href="{{ route('admin.regional_pricing.index') }}?country_group_id={{ $cg->id }}" class="country-pill-badge text-decoration-none">
                    <span style="font-size: 16px;">{{ country_group_flag($cg) }}</span>
                    <span>{{ $cg->name_ar }}</span>
                    <span class="badge badge-secondary ml-1" style="font-size: 11px;">{{ $cg->currency_code }}</span>
                </a>
            @endforeach
        </div>
    </div>

    @can('ادارة المصروفات')
        {{-- 4. Date Filter Bar --}}
        <div class="date-filter-card">
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: 10px;">
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <i class="fa fa-calendar-alt text-primary"></i>
                    <span class="font-weight-bold" style="color: #0f172a; font-size: 14px;">تحديد الفترة الزمنية للتقارير:</span>
                </div>
                <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                    <button type="button" class="btn-preset" onclick="setPresetRange('today')">اليوم</button>
                    <button type="button" class="btn-preset" onclick="setPresetRange('week')">هذا الأسبوع</button>
                    <button type="button" class="btn-preset" onclick="setPresetRange('month')">هذا الشهر</button>
                    <button type="button" class="btn-preset" onclick="setPresetRange('year')">هذا العام</button>
                </div>
            </div>

            <div class="row align-items-end" style="row-gap: 14px;">
                <div class="col-md-4 col-sm-6">
                    <label for="date_from" class="font-weight-bold" style="font-size: 13px; color: #475569;">من تاريخ (From):</label>
                    <input type="date" id="date_from" class="form-control" value="{{ $date_from }}" style="border-radius: 8px; height: 42px; font-weight: 600;">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label for="date_to" class="font-weight-bold" style="font-size: 13px; color: #475569;">إلى تاريخ (To):</label>
                    <input type="date" id="date_to" class="form-control" value="{{ $date_to }}" style="border-radius: 8px; height: 42px; font-weight: 600;">
                </div>
                <div class="col-md-4 col-sm-12">
                    <button type="button" class="btn btn-filter form-control" onclick="updateDashboard()" style="height: 42px;">
                        <i class="fa fa-filter mr-1"></i> تطبيق الفلتر وتحديث البيانات
                    </button>
                </div>
            </div>
        </div>

        {{-- 5. Grand Total Expenses Bar --}}
        <div class="grand-total-bar">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 14px; position: relative; z-index: 1;">
                <div>
                    <div class="text-uppercase font-weight-bold mb-1" style="font-size: 13px; letter-spacing: 0.05em; opacity: 0.9;">
                        إجمالي المصروفات للفترة المختارة
                    </div>
                    <div class="grand-total-amount">
                        {{ number_format(collect($expenseSummary)->sum('amount')) }}
                        <span style="font-size: 20px; font-weight: 700; opacity: 0.85;">EGP</span>
                    </div>
                </div>
                <a href="{{ route('admin.expenses.create') }}" class="btn btn-warning text-dark font-weight-bold" style="border-radius: 10px; padding: 10px 22px;">
                    <i class="fa fa-plus-circle mr-1"></i> تسجيل مصروف جديد
                </a>
            </div>
        </div>

        {{-- 6. Expense Category Summary --}}
        <div class="row" id="categoryContainer" style="row-gap: 16px;">
            @if(count($expenseSummary) > 0)
                @foreach($expenseSummary as $category)
                    @php
                        $catIdx = ($category['category_id'] % 17) + 1;
                    @endphp
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="category-box cat-grad-{{ $catIdx }}"
                             onclick="navigateToExpenses({{ $category['category_id'] }})"
                             title="انقر لعرض تفاصيل مصروفات {{ __('lang.'.$category['category_name']) }}">
                            <div>
                                <div class="category-amount">{{ number_format($category['amount']) }} <small style="font-size: 13px; font-weight: 700;">EGP</small></div>
                                <div class="category-name">{{ __('lang.'.$category['category_name']) }}</div>
                            </div>
                            <div class="category-count">
                                <span class="badge" style="background: rgba(255, 255, 255, 0.22); border-radius: 6px; padding: 3px 8px;">
                                    <strong>{{ $category['count'] }}</strong> عمليات
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="card p-5 text-center" style="border-radius: 16px;">
                        <i class="fa fa-chart-bar mb-3 text-muted" style="font-size: 42px;"></i>
                        <h4 class="font-weight-bold text-dark">لا توجد مصروفات مسجلة</h4>
                        <p class="text-muted">لم يتم العثور على أية قيود مصروفات ضمن النطاق الزمني المحدد.</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- 7. Savings & Financial Reserve Summary (Super Admin) --}}
        @if(Auth::user()->id == 1 && isset($savingsData))
            <div class="mt-4 pt-3 border-top" style="border-color: #cbd5e1 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: 10px;">
                    <div>
                        <span class="badge badge-success font-weight-bold px-2 py-1" style="font-size: 11px;">تقرير السوبر أدمن المالي</span>
                        <h4 class="font-weight-bold m-0 mt-1" style="color: #0f172a; font-size: 20px;">ملخص الإيرادات والاحتياطات المالية (Savings)</h4>
                    </div>
                </div>

                <div class="row" id="savingsContainer" style="row-gap: 16px;">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-3">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_sales']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.sales') (إجمالي المبيعات)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-2">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_annual_renew_fees']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.Annual Renew') (رسوم التجديد السنوي)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-14">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_expired_pc']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.expired pc') (النقاط المنتهية)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-5">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_blocked_deducts']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.Blocked Deducts') (استقطاعات المحظورين)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-6">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_expired_accounts_deducts']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.Expired Deducts') (استقطاعات الحسابات)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-9">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_commissions']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.commissions') (إجمالي العمولات)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-4">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_released_pc']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.pc') (النقاط المحررة)</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="category-box cat-grad-15">
                            <div>
                                <div class="category-amount">{{ number_format($savingsData['total_profit']) }} <small style="font-size: 13px;">EGP</small></div>
                                <div class="category-name">@lang('lang.profit') (صافي الأرباح المحققة)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endcan

@endsection

@section('scripts')
    <script src="{{url('system/')}}/dist/js/dashboard1.js"></script>
    <script>
        function setPresetRange(type) {
            const now = new Date();
            let from = new Date();
            let to = new Date();

            if (type === 'today') {
                from = now;
                to = now;
            } else if (type === 'week') {
                const day = now.getDay();
                from.setDate(now.getDate() - day);
            } else if (type === 'month') {
                from = new Date(now.getFullYear(), now.getMonth(), 1);
            } else if (type === 'year') {
                from = new Date(now.getFullYear(), 0, 1);
            }

            const formatDate = (d) => {
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${d.getFullYear()}-${month}-${day}`;
            };

            document.getElementById('date_from').value = formatDate(from);
            document.getElementById('date_to').value = formatDate(to);
            updateDashboard();
        }

        function updateDashboard() {
            const dateFrom = document.getElementById('date_from').value;
            const dateTo = document.getElementById('date_to').value;

            if (!dateFrom || !dateTo) {
                alert('Please select both from and to dates');
                return;
            }

            if (new Date(dateFrom) > new Date(dateTo)) {
                alert('From date cannot be greater than to date');
                return;
            }

            // Show loading overlay
            document.querySelector('.loading-overlay').style.display = 'flex';

            // Reload page with new date parameters
            const url = new URL(window.location.href);
            url.searchParams.set('date_from', dateFrom);
            url.searchParams.set('date_to', dateTo);
            window.location.href = url.toString();
        }

        function navigateToExpenses(categoryId) {
            const dateFrom = document.getElementById('date_from').value;
            const dateTo = document.getElementById('date_to').value;

            const url = new URL('{{ route("admin.expenses.index") }}');
            url.searchParams.set('date_from', dateFrom);
            url.searchParams.set('date_to', dateTo);
            url.searchParams.set('category', categoryId);

            window.location.href = url.toString();
        }

        // Hide loading overlay when page loads
        document.addEventListener('DOMContentLoaded', function () {
            const overlay = document.querySelector('.loading-overlay');
            if (overlay) overlay.style.display = 'none';
        });
    </script>
@endsection
