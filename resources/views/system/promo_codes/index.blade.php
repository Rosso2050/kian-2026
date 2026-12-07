@extends('layouts.system.master')
@section('title', 'إدارة أكواد الخصم (Promo Codes)')

@section('content')
<style>
    .promo-stat-card {
        border-radius: 12px;
        padding: 20px;
        color: #fff;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        transition: transform .2s ease;
    }
    .promo-stat-card:hover { transform: translateY(-3px); }
    .promo-stat-card .stat-icon {
        position: absolute;
        right: 15px;
        bottom: 10px;
        font-size: 50px;
        opacity: 0.22;
    }
    .promo-stat-card .stat-value {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .promo-stat-card .stat-label {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }
    .bg-grad-blue { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
    .bg-grad-green { background: linear-gradient(135deg, #0ba360 0%, #3cba92 100%); }
    .bg-grad-purple { background: linear-gradient(135deg, #654ea3 0%, #eaafc8 100%); }
    .bg-grad-orange { background: linear-gradient(135deg, #f857a6 0%, #ff5858 100%); }
    .bg-grad-dark { background: linear-gradient(135deg, #232526 0%, #414345 100%); }

    .code-badge {
        font-family: monospace;
        font-size: 14px;
        font-weight: 700;
        background: #f1f5f9;
        color: #0f172a;
        padding: 4px 10px;
        border-radius: 6px;
        border: 1px dashed #94a3b8;
        display: inline-block;
    }
    .featured-star {
        color: #f59e0b;
        font-size: 16px;
        margin-right: 4px;
    }
</style>

<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">
            <i class="fa fa-ticket-alt"></i> إدارة أكواد الخصم (Promo Codes)
        </h4>
    </div>
    <div class="col-md-6 align-self-center text-left">
        <a href="{{ route('admin.promo_codes.create') }}" class="btn btn-success btn-sm">
            <i class="fa fa-plus-circle"></i> إضافة كود خصم جديد
        </a>
        <a href="{{ route('admin.promo_codes.report') }}" class="btn btn-info btn-sm">
            <i class="fa fa-bar-chart"></i> تقرير الاستخدامات الشامل
        </a>
    </div>
</div>

{{-- Stats Row --}}
<div class="row">
    <div class="col-md-2 col-sm-6">
        <div class="promo-stat-card bg-grad-blue">
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">إجمالي الأكواد</div>
            <i class="fa fa-ticket stat-icon"></i>
        </div>
    </div>
    <div class="col-md-2 col-sm-6">
        <div class="promo-stat-card bg-grad-green">
            <div class="stat-value">{{ $stats['active'] }}</div>
            <div class="stat-label">أكواد نشطة</div>
            <i class="fa fa-check-circle stat-icon"></i>
        </div>
    </div>
    <div class="col-md-2 col-sm-6">
        <div class="promo-stat-card bg-grad-purple">
            <div class="stat-value">{{ $stats['featured'] }}</div>
            <div class="stat-label">إعلانات بالرئيسية</div>
            <i class="fa fa-star stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="promo-stat-card bg-grad-orange">
            <div class="stat-value">{{ number_format($stats['total_usages']) }}</div>
            <div class="stat-label">إجمالي مرات الاستخدام</div>
            <i class="fa fa-shopping-cart stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="promo-stat-card bg-grad-dark">
            <div class="stat-value">{{ number_format($stats['total_discount'], 2) }}</div>
            <div class="stat-label">إجمالي الخصم الممنوح</div>
            <i class="fa fa-money stat-icon"></i>
        </div>
    </div>
</div>

{{-- Filters Card --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.promo_codes.index') }}" class="row">
            <div class="col-md-3">
                <label class="font-weight-bold">بحث بالكود أو العنوان:</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="مثال: SUMMER2026 أو خصم الصيف">
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold">مجموعة الدول:</label>
                <select name="country_group_id" class="form-control" style="color:#000 !important; font-weight:600;">
                    <option value="" style="color:#000 !important;">الكل</option>
                    <option value="global" {{ request('country_group_id') === 'global' ? 'selected' : '' }} style="color:#000 !important;">🌍 عام (جميع المجموعات)</option>
                    @foreach($countryGroups as $cg)
                        <option value="{{ $cg->id }}" {{ request('country_group_id') == $cg->id ? 'selected' : '' }} style="color:#000 !important;">
                            {{ country_group_flag($cg) }} {{ $cg->name_ar }} ({{ $cg->effective_currency_code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold">الحالة:</label>
                <select name="status" class="form-control" style="color:#000 !important;">
                    <option value="" style="color:#000 !important;">الكل</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }} style="color:#000 !important;">نشط ومفعل</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }} style="color:#000 !important;">معطل</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold">الإعلان بالرئيسية:</label>
                <select name="is_featured" class="form-control" style="color:#000 !important;">
                    <option value="" style="color:#000 !important;">الكل</option>
                    <option value="1" {{ request('is_featured') === '1' ? 'selected' : '' }} style="color:#000 !important;">مميز بالرئيسية</option>
                    <option value="0" {{ request('is_featured') === '0' ? 'selected' : '' }} style="color:#000 !important;">غير مميز</option>
                </select>
            </div>
            <div class="col-md-3 align-self-end mt-2 mt-md-0">
                <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> تصفية</button>
                <a href="{{ route('admin.promo_codes.index') }}" class="btn btn-secondary mr-1"><i class="fa fa-refresh"></i> إعادة ضبط</a>
            </div>
        </form>
    </div>
</div>

{{-- List Table Card --}}
<div class="card">
    @include('layouts.system.alert')
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered text-center align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>كود الخصم / العنوان</th>
                        <th>مجموعة الدول</th>
                        <th>قيمة الخصم</th>
                        <th>الحد الأدنى للطلب</th>
                        <th>الأقسام المشمولة</th>
                        <th>طرق الدفع المتاحة</th>
                        <th>فترة الصلاحية</th>
                        <th>مرات الاستخدام</th>
                        <th>الحالة</th>
                        <th>إعلان بالرئيسية</th>
                        <th style="width: 190px;">العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promoCodes as $promo)
                        <tr class="{{ !$promo->status ? 'table-secondary' : ($promo->isExpired() ? 'table-warning' : '') }}">
                            <td>{{ $promo->id }}</td>
                            <td class="text-right" style="min-width: 220px;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div>
                                        <span class="code-badge">{{ $promo->code }}</span>
                                        @if($promo->is_featured)
                                            <i class="fa fa-star featured-star" title="مميز في الصفحة الرئيسية"></i>
                                        @endif
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" 
                                                class="btn btn-xs btn-outline-primary btn-copy-details" 
                                                data-code="{{ $promo->code }}"
                                                data-clipboard="{{ $promo->shareable_text }}"
                                                data-details="{{ json_encode($promo->shareable_data, JSON_UNESCAPED_UNICODE) }}"
                                                title="نسخ تفاصيل كود الخصم كاملة للمشاركة">
                                            <i class="fa fa-copy"></i> نسخ التفاصيل
                                        </button>
                                        <button type="button" 
                                                class="btn btn-xs btn-light border btn-open-share-modal"
                                                data-code="{{ $promo->code }}"
                                                data-details="{{ json_encode($promo->shareable_data, JSON_UNESCAPED_UNICODE) }}"
                                                title="معاينة ومشاركة كود الخصم (واتساب، تليجرام، تخصيص)">
                                            <i class="fa fa-share-alt"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="font-weight-bold text-dark mt-1">{{ $promo->title }}</div>
                                @if($promo->featured_badge)
                                    <small class="badge badge-info">{{ $promo->featured_badge }}</small>
                                @endif
                            </td>
                            <td>
                                @if($promo->countryGroup)
                                    <span class="badge badge-info px-2 py-1 font-weight-bold" style="font-size:12px;">
                                        {{ country_group_flag($promo->countryGroup) }} {{ $promo->countryGroup->name_ar }}
                                    </span>
                                    <div class="small text-muted font-mono mt-1">({{ $promo->countryGroup->effective_currency_code }})</div>
                                @else
                                    <span class="badge badge-success px-2 py-1" style="font-size:12px;">
                                        🌍 عام (كل المجموعات)
                                    </span>
                                @endif
                            </td>
                            <td>
                                <strong class="text-success" style="font-size: 15px;">
                                    {{ $promo->formatted_discount }}
                                </strong>
                            </td>
                            <td>
                                @if($promo->min_order_total > 0)
                                    <span>{{ number_format($promo->min_order_total, 2) }} {{ $promo->currency_code }}</span>
                                @else
                                    <span class="text-muted">بدون حد أدنى</span>
                                @endif
                            </td>
                            <td>
                                @if($promo->category_scope === 'specific')
                                    <span class="badge badge-primary">أقسام محددة ({{ count($promo->category_names) }})</span>
                                    <div class="small text-muted mt-1" style="max-width: 180px; margin: auto;">
                                        {{ implode('، ', $promo->category_names) }}
                                    </div>
                                @else
                                    <span class="badge badge-secondary">كل الأقسام</span>
                                @endif
                            </td>
                            <td>
                                @foreach($promo->payment_method_labels as $pm)
                                    <span class="badge badge-light border mb-1">{{ $pm }}</span>
                                @endforeach
                            </td>
                            <td style="font-size: 12px;">
                                @if($promo->start_date)
                                    <div>من: {{ $promo->start_date->format('Y-m-d H:i') }}</div>
                                @endif
                                @if($promo->end_date)
                                    <div>إلى: {{ $promo->end_date->format('Y-m-d H:i') }}</div>
                                    @if($promo->isExpired())
                                        <span class="badge badge-danger">منتهي الصلاحية</span>
                                    @endif
                                @else
                                    <span class="text-success font-weight-bold">مفتوح الصلاحية</span>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-bold text-primary">
                                    {{ $promo->times_used }}
                                    @if(!is_null($promo->usage_limit))
                                        <small class="text-muted">/ {{ $promo->usage_limit }}</small>
                                    @else
                                        <small class="text-muted">(غير محدود)</small>
                                    @endif
                                </div>
                                @if($promo->isMaxUsagesReached())
                                    <span class="badge badge-warning">اكتمل الحد</span>
                                @endif
                                <div class="mt-1">
                                    <a href="{{ route('admin.promo_codes.report', ['promo_code_id' => $promo->id]) }}" class="small text-info">
                                        <i class="fa fa-list"></i> عرض الاستخدامات
                                    </a>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.promo_codes.toggle_status', $promo->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @if($promo->status)
                                        <button type="submit" class="btn btn-xs btn-success" title="اضغط للتعطيل">
                                            <i class="fa fa-check"></i> مفعل
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-xs btn-secondary" title="اضغط للتفعيل">
                                            <i class="fa fa-times"></i> معطل
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.promo_codes.toggle_featured', $promo->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @if($promo->is_featured)
                                        <button type="submit" class="btn btn-xs btn-warning text-dark font-weight-bold" title="اضغط لإلغاء التمييز">
                                            <i class="fa fa-star"></i> مميز بالرئيسية
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-xs btn-outline-secondary" title="اضغط للنشر كإعلان مميز بالرئيسية">
                                            <i class="fa fa-star-o"></i> غير مميز
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary btn-copy-details" 
                                            data-code="{{ $promo->code }}"
                                            data-clipboard="{{ $promo->shareable_text }}"
                                            data-details="{{ json_encode($promo->shareable_data, JSON_UNESCAPED_UNICODE) }}"
                                            title="نسخ تفاصيل كود الخصم كاملة للمشاركة">
                                        <i class="fa fa-copy"></i>
                                    </button>
                                    <a href="{{ route('admin.promo_codes.edit', $promo->id) }}" class="btn btn-sm btn-info text-white" title="تعديل">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('site.promo.show', $promo->code) }}" target="_blank" class="btn btn-sm btn-dark" title="معاينة صفحة العرض">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.promo_codes.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف كود الخصم ({{ $promo->code }})؟');" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-4">
                                <div class="text-muted">لا يوجد أي أكواد خصم مطابقة للبحث حالياً.</div>
                                <a href="{{ route('admin.promo_codes.create') }}" class="btn btn-sm btn-success mt-2">
                                    <i class="fa fa-plus"></i> إنشاء أول كود خصم
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $promoCodes->links() }}
        </div>
    </div>
</div>

@include('system.promo_codes.partials.share_modal')
@endsection
