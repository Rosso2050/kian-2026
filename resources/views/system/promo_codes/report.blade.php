@extends('layouts.system.master')
@section('title', 'تقرير استخدامات أكواد الخصم الشامل')

@section('content')
<style>
    .rep-stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border-top: 4px solid #007bff;
        margin-bottom: 20px;
        position: relative;
    }
    .rep-stat-card.green { border-top-color: #28a745; }
    .rep-stat-card.orange { border-top-color: #fd7e14; }
    .rep-stat-card.purple { border-top-color: #6f42c1; }
    .rep-stat-card.teal { border-top-color: #20c997; }
    .rep-stat-card .val {
        font-size: 24px;
        font-weight: 700;
        color: #212529;
        margin-top: 5px;
    }
    .rep-stat-card .lbl {
        font-size: 13px;
        color: #6c757d;
        text-transform: uppercase;
    }
    .code-tag {
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        background: #eef2ff;
        color: #3730a3;
        padding: 3px 8px;
        border-radius: 4px;
        border: 1px dashed #6366f1;
        display: inline-block;
    }
    .order-num-pill {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        color: #fbbf24 !important;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: .5px;
        border: 1px solid #4338ca;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(30, 27, 75, 0.25);
        transition: all .2s ease;
    }
    .order-num-pill:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff !important;
        border-color: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }
    .btn-edit-promo {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all .15s ease;
        text-decoration: none !important;
    }
    .btn-edit-promo:hover {
        background: #0284c7;
        color: #ffffff !important;
        border-color: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(2, 132, 199, 0.25);
    }
    @media print {
        #sidebarnav, .left-sidebar, .topbar, .page-titles, .card-filter, .btn-print-hide, footer {
            display: none !important;
        }
        .page-wrapper { margin: 0 !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">
            <i class="fa fa-bar-chart"></i> تقرير استخدامات أكواد الخصم (Promo Codes Report)
        </h4>
    </div>
    <div class="col-md-6 align-self-center text-left btn-print-hide">
        <a href="{{ route('admin.promo_codes.report.export', request()->query()) }}" class="btn btn-success btn-sm">
            <i class="fa fa-file-excel-o"></i> تصدير إكسيل (CSV)
        </a>
        <button onclick="window.print()" class="btn btn-secondary btn-sm">
            <i class="fa fa-print"></i> طباعة التقرير
        </button>
        <a href="{{ route('admin.promo_codes.index') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-ticket"></i> قائمة الأكواد
        </a>
    </div>
</div>

{{-- Summary Stats Row --}}
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="rep-stat-card">
            <div class="lbl">إجمالي عدد الاستخدامات</div>
            <div class="val text-primary">{{ number_format($totalCount) }} <small style="font-size:13px;">عملية</small></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="rep-stat-card green">
            <div class="lbl">إجمالي مبالغ الخصم الممنوحة</div>
            <div class="val text-success">{{ number_format($totalDiscountSum, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="rep-stat-card orange">
            <div class="lbl">إجمالي قيمة الطلبات قبل الخصم</div>
            <div class="val text-warning">{{ number_format($totalOrdersSum, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="rep-stat-card purple">
            <div class="lbl">إجمالي المحصل بعد الخصم</div>
            <div class="val text-info">{{ number_format($totalAfterSum, 2) }}</div>
        </div>
    </div>
</div>

{{-- Comprehensive Filters Card --}}
<div class="card card-filter mb-4 btn-print-hide">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fa fa-filter"></i> فلاتر البحث والتقارير المتقدمة</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.promo_codes.report') }}" class="row">
            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label class="font-weight-bold">كود الخصم المحدد:</label>
                    <select name="promo_code_id" class="form-control" style="color:#000 !important;">
                        <option value="" style="color:#000 !important;">جميع أكواد الخصم</option>
                        @foreach($allPromoCodes as $p)
                            <option value="{{ $p->id }}" {{ request('promo_code_id') == $p->id ? 'selected' : '' }} style="color:#000 !important;">
                                {{ $p->code }} - {{ $p->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group mb-2">
                    <label class="font-weight-bold">مجموعة الدول:</label>
                    <select name="country_group_id" class="form-control" style="color:#000 !important;">
                        <option value="" style="color:#000 !important;">كل المجموعات</option>
                        @foreach($countryGroups as $cg)
                            <option value="{{ $cg->id }}" {{ request('country_group_id') == $cg->id ? 'selected' : '' }} style="color:#000 !important;">
                                {{ country_group_flag($cg) }} {{ $cg->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group mb-2">
                    <label class="font-weight-bold">من تاريخ:</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group mb-2">
                    <label class="font-weight-bold">إلى تاريخ:</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group mb-2">
                    <label class="font-weight-bold">طريقة الدفع:</label>
                    <select name="payment_method" class="form-control" style="color:#000 !important;">
                        <option value="" style="color:#000 !important;">كل طرق الدفع</option>
                        @foreach($paymentMethods as $key => $name)
                            <option value="{{ $key }}" {{ request('payment_method') === $key ? 'selected' : '' }} style="color:#000 !important;">
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4 mt-2">
                <div class="form-group mb-2">
                    <label class="font-weight-bold">بحث بالعضو أو الأوردر:</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" 
                           placeholder="كود العضو، الاسم، الموبايل، رقم الأوردر...">
                </div>
            </div>

            <div class="col-md-8 text-left align-self-end mt-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-filter"></i> تطبيق الفلتر
                </button>
                <a href="{{ route('admin.promo_codes.report') }}" class="btn btn-secondary px-3 mr-2">
                    <i class="fa fa-refresh"></i> إعادة ضبط الفلاتر
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Results Table Card --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0 font-weight-bold">
                <i class="fa fa-list"></i> تفاصيل كل عمليات الاستخدام ({{ $usages->total() }} عملية مسجلة)
            </h5>
            <div class="small text-muted">
                عرض الصفحة {{ $usages->currentPage() }} من {{ $usages->lastPage() }}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered text-center align-middle">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>تاريخ وساعة الاستخدام</th>
                        <th>كود الخصم</th>
                        <th>مجموعة الدول</th>
                        <th>رقم الطلب (Order)</th>
                        <th>العميل / العضو</th>
                        <th>طريقة الدفع</th>
                        <th>الإجمالي قبل الخصم</th>
                        <th>قيمة الخصم</th>
                        <th>الإجمالي بعد الخصم</th>
                        <th style="width: 100px;">العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usages as $usage)
                        <tr>
                            <td>{{ $usage->id }}</td>
                            <td>
                                <div>{{ $usage->created_at ? $usage->created_at->format('Y-m-d') : '-' }}</div>
                                <small class="text-muted">{{ $usage->created_at ? $usage->created_at->format('H:i:s') : '' }}</small>
                            </td>
                            <td class="text-right">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="code-tag">{{ $usage->code }}</span>
                                    @if($usage->promoCode)
                                        <button type="button" 
                                                class="btn btn-xs btn-outline-primary btn-copy-details mr-1"
                                                data-code="{{ $usage->promoCode->code }}"
                                                data-clipboard="{{ $usage->promoCode->shareable_text }}"
                                                data-details="{{ json_encode($usage->promoCode->shareable_data, JSON_UNESCAPED_UNICODE) }}"
                                                title="نسخ تفاصيل كود الخصم">
                                            <i class="fa fa-copy"></i>
                                        </button>
                                    @endif
                                </div>
                                @if($usage->promoCode)
                                    <div class="small text-dark mt-1 font-weight-bold">{{ $usage->promoCode->title }}</div>
                                    <div class="small text-muted">{{ $usage->promoCode->formatted_discount }}</div>
                                @endif
                            </td>
                            <td>
                                @php
                                    $cg = $usage->countryGroup ?: ($usage->promoCode ? $usage->promoCode->countryGroup : null);
                                @endphp
                                @if($cg)
                                    <span class="badge badge-info px-2 py-1">
                                        {{ country_group_flag($cg) }} {{ $cg->name_ar }}
                                    </span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">🌍 عام</span>
                                @endif
                            </td>
                            <td>
                                @if($usage->order)
                                    <a href="{{ route('shop.orders.show', $usage->order->id) }}" target="_blank" class="order-num-pill" title="فتح تفاصيل الطلب">
                                        <i class="fa fa-shopping-bag"></i>
                                        #{{ $usage->order->public_id ?: $usage->order->id }}
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                @else
                                    <span class="text-muted">طلب محذوف</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($usage->user)
                                    <div class="font-weight-bold text-dark">{{ $usage->user->fullname }}</div>
                                    <div class="small">
                                        <span class="badge badge-secondary">{{ $usage->user->ref_id }}</span>
                                        <span class="text-muted">{{ $usage->user->mobile }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">مستخدم غير متوفر</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $pmColors = [
                                        'ec' => 'badge-success',
                                        'pc' => 'badge-warning text-dark',
                                        'fawaterk' => 'badge-primary',
                                        'coupon' => 'badge-info',
                                    ];
                                @endphp
                                <span class="badge {{ $pmColors[$usage->payment_method] ?? 'badge-secondary' }} p-2">
                                    {{ $usage->payment_method_label }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ number_format($usage->order_total_before, 2) }}</strong>
                            </td>
                            <td>
                                <strong class="text-success">-{{ number_format($usage->discount_amount, 2) }}</strong>
                            </td>
                            <td>
                                <strong class="text-primary">{{ number_format($usage->order_total_after, 2) }}</strong>
                            </td>
                            <td>
                                @if($usage->promoCode)
                                    <a href="{{ route('admin.promo_codes.edit', $usage->promoCode->id) }}" class="btn-edit-promo" title="تعديل بيانات كود الخصم">
                                        <i class="fa fa-edit"></i> الكود
                                    </a>
                                @else
                                    <span class="text-muted small">تم حذفه</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <div class="text-muted mb-2">لا توجد أي عمليات استخدام مسجلة تطابق خيارات البحث الحالية.</div>
                                <a href="{{ route('admin.promo_codes.report') }}" class="btn btn-sm btn-outline-primary">
                                    إعادة ضبط الفلاتر
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $usages->links() }}
        </div>
    </div>
</div>

@include('system.promo_codes.partials.share_modal')
@endsection
