@extends('layouts.site.master')
@section('title', 'خطة العمولات الإقليمية')

@section('content')
<section id="content">
    <div id="breadcrumb-container">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="{{ route('home') }}">@lang('lang.Home')</a></li>
                <li class="active">خطة العمولات والمكافآت</li>
            </ul>
        </div>
    </div>

    <div class="container my-4">
        @include('layouts.system.alert')

        {{-- Header Banner --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-lg" style="background: linear-gradient(135deg, #0d3b66 0%, #001e3d 100%); color: #fff;">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <span class="badge badge-warning text-dark font-weight-bold mb-2 px-3 py-1">
                                <i class="fa fa-globe"></i> {{ optional($group)->name_ar ?: 'المجموعة العامة' }}
                            </span>
                            <h2 class="font-weight-bold mb-1 text-white">خطة العمولات والمكافآت الخاصة بك</h2>
                            <p class="mb-0 text-light opacity-75">
                                خطة العمولات المعتمدة لمجموعتك الإقليمية: <strong>{{ optional($plan)->name ?: 'الخطة القياسية' }}</strong>
                            </p>
                        </div>
                        <div class="text-right mt-3 mt-md-0">
                            <div class="small text-light">عملة استحقاق وصرف المحفظة:</div>
                            <span class="badge badge-light text-dark font-weight-bold px-3 py-2 mt-1" style="font-size: 1.15rem;">
                                <i class="fa fa-money text-success mr-1"></i> {{ $user->effective_wallet_currency_code }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Section 1: Direct Commission --}}
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="mb-0 font-weight-bold text-primary">
                            <i class="fa fa-handshake-o mr-2"></i> 1. العمولة المباشرة (Direct Commission)
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <p class="text-muted small">
                            تُمنح لك فور قيام أي عضو مُسجّل برابط إحالتك المباشر بشراء أي باقة أو منتج.
                        </p>

                        <div class="p-3 rounded-lg mb-3" style="background: #f8faff; border: 1px dashed #b8daff;">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small font-weight-bold">طريقة الاحتساب:</div>
                                    @if(optional($plan)->direct_commission_type === 'percentage')
                                        <h4 class="font-weight-bold text-primary mb-0 mt-1">
                                            {{ (optional($plan)->direct_commission_percent ?: 0.5) * 100 }}%
                                            <span class="small text-muted font-weight-normal">من قيمة الباقة / الكاش باك</span>
                                        </h4>
                                    @else
                                        <h4 class="font-weight-bold text-primary mb-0 mt-1">
                                            {{ number_format(optional($plan)->direct_commission_fixed_amount ?: 0, 2) }} {{ $user->effective_wallet_currency_code }}
                                            <span class="small text-muted font-weight-normal">مبلغ ثابت لكل مبيعة</span>
                                        </h4>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <i class="fa fa-gift fa-2x text-primary opacity-50"></i>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-light border small text-muted mb-0">
                            <i class="fa fa-check-circle text-success mr-1"></i>
                            تُضاف أرباح العمولة المباشرة إلى محفظتك الإلكترونية مباشرة بعملة <strong>{{ $user->effective_wallet_currency_code }}</strong> بمجرد اكتمال الطلب وسداده.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Binary Commission Status --}}
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="mb-0 font-weight-bold text-success">
                            <i class="fa fa-balance-scale mr-2"></i> 2. التوازن الثنائي والشيكات (Binary Checks)
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <p class="text-muted small">
                            يتم احتساب شيك التوازن الثنائي عند تجميع نقاط BV في كلا الطرفين الأيمن والأيسر.
                        </p>

                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded text-center">
                                    <div class="text-muted small">النقاط لكل شيك</div>
                                    <h4 class="font-weight-bold text-dark mb-0 mt-1">
                                        {{ $binaryDetails['bv_per_check'] ?? 10 }} <span class="small text-muted">BV</span>
                                    </h4>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded text-center">
                                    <div class="text-muted small">قيمة الشيك الحالي لك</div>
                                    <h4 class="font-weight-bold text-success mb-0 mt-1">
                                        {{ number_format($binaryDetails['check_amount'] ?? 0, 2) }}
                                        <span class="small">{{ $user->effective_wallet_currency_code }}</span>
                                    </h4>
                                </div>
                            </div>
                        </div>

                        @if(!empty($binaryDetails['is_new_member']))
                            <div class="alert alert-success border-0 small mb-0">
                                <i class="fa fa-star text-warning mr-1"></i>
                                <strong>أنت مؤهل لمكافأة العضو الجديد!</strong>
                                قيمة الشيك الممنوحة لك حالياً مضاعفة تشجيعياً بـ
                                <strong>{{ number_format($binaryDetails['check_amount'], 2) }} {{ $user->effective_wallet_currency_code }}</strong>
                                (تنتهي فترة العضو الجديد في: {{ $binaryDetails['new_member_until'] ?? '-' }}).
                            </div>
                        @else
                            <div class="alert alert-light border small text-muted mb-0">
                                <i class="fa fa-info-circle text-info mr-1"></i>
                                القيمة القياسية للشيك بعد فترة العضو الجديد:
                                <strong>{{ number_format($binaryDetails['default_check_amount'] ?? 0, 2) }} {{ $user->effective_wallet_currency_code }}</strong>.
                                يمكنك رفع قيمة الشيك بتحقيق شروط محطات الترقية أدناه.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Stations Table --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-lg">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-line-chart text-warning mr-2"></i> محطات الترقية ومضاعفة قيمة الشيكات (Upgrade Stations)
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <p class="text-muted small">
                            تعتمد محطات الترقية على حجم مبيعاتك المباشرة الشخصية (CV) المحققة خلال الشهر الميلادي السابق، لرفع قيمة شيكك طوال الشهر التالي:
                        </p>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>المحطة</th>
                                        <th>الشرط المطلوب (نقاط المبيعات المباشرة للشهر السابق)</th>
                                        <th>قيمة الشيك الممنوحة</th>
                                        <th>الحالة الحالية</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="{{ empty($binaryDetails['is_new_member']) && ($binaryDetails['current_station'] ?? 0) < 2 ? 'table-active font-weight-bold' : '' }}">
                                        <td><strong>المحطة 1 (الأساسية)</strong></td>
                                        <td>النشاط الأساسي</td>
                                        <td class="font-weight-bold text-dark">
                                            {{ number_format($binaryDetails['default_check_amount'] ?? 0, 2) }} {{ $user->effective_wallet_currency_code }}
                                        </td>
                                        <td>
                                            @if(empty($binaryDetails['is_new_member']) && ($binaryDetails['current_station'] ?? 0) < 2)
                                                <span class="badge badge-primary"><i class="fa fa-check mr-1"></i> محطتك الحالية</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @for($s = 2; $s <= 5; $s++)
                                        @php
                                            $cond = optional($plan)->{'binary_station_' . $s . '_condition'};
                                            $amt = optional($plan)->{'binary_station_' . $s . '_check_amount'};
                                            $isThisStation = ($binaryDetails['current_station'] ?? 0) == $s;
                                        @endphp
                                        <tr class="{{ $isThisStation ? 'table-success font-weight-bold' : '' }}">
                                            <td><strong>المحطة {{ $s }} (Station {{ $s }})</strong></td>
                                            <td>
                                                @if($cond > 0)
                                                    تحقيق <strong>{{ number_format($cond, 0) }}</strong> نقطة CV مباشرة في الشهر السابق
                                                @else
                                                    <span class="text-muted">غير محدد</span>
                                                @endif
                                            </td>
                                            <td class="font-weight-bold text-success">
                                                @if($amt > 0)
                                                    {{ number_format($amt, 2) }} {{ $user->effective_wallet_currency_code }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($isThisStation)
                                                    <span class="badge badge-success"><i class="fa fa-star mr-1"></i> محطتك الحالية</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Annual Renewal & Rules --}}
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-calendar-check-o text-info mr-2"></i> 3. رسوم التجديد السنوي للتعاقد
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <div class="p-3 bg-light rounded d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <div class="text-muted small">رسوم التجديد السنوي لكل عقد/نود:</div>
                                <h4 class="font-weight-bold text-dark mb-0 mt-1">
                                    {{ number_format($annualFee, 2) }} {{ $user->effective_wallet_currency_code }}
                                </h4>
                            </div>
                            <span class="badge badge-info p-2"><i class="fa fa-refresh mr-1"></i> سنوي</span>
                        </div>
                        <p class="text-muted small mb-0">
                            يتم تجديد العقد سنوياً للحفاظ على فاعلية الحساب واستمرار نزول العمولات ونقاط التوازن بالشبكة الثنائية.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-shield text-primary mr-2"></i> المبادئ والقواعد الأساسية
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <ul class="text-muted small mb-0 pr-3" style="line-height: 1.8;">
                            <li><strong>عالمية نقاط BV:</strong> نقطة BV الواحدة موحدة عالمياً عبر جميع الدول (1 BV = 1 BV).</li>
                            <li><strong>صرف العمولات:</strong> تُصرف أرباحك وعمولاتك بعملة خطة دولتك المعتمدة ({{ $user->effective_wallet_currency_code }}).</li>
                            <li><strong>توازن الشيك:</strong> يتم احتساب الشيكات أسبوعياً طبقاً لجدول الإغلاق المالي للنظام.</li>
                            <li><strong>الاستفسارات والدعم:</strong> إذا كان لديك أي استفسار حول خطتك، يمكنك التواصل مع خدمة العملاء في أي وقت.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
