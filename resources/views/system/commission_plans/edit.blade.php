@extends('layouts.system.master')
@section('title', 'تعديل خطة العمولات: ' . $plan->name)

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-pencil-square-o text-primary mr-2"></i> تعديل خطة العمولات: {{ $plan->name }}
                        </h5>
                        <div class="mt-1">
                            <span class="badge badge-info p-1 mr-1">
                                <i class="fa fa-globe mr-1"></i> {{ optional($plan->countryGroup)->name_ar }}
                            </span>
                            <span class="badge badge-light border p-1 mr-1">
                                <i class="fa fa-money mr-1"></i> عملة المحفظة: {{ optional($plan->countryGroup)->effective_wallet_currency_code }}
                            </span>
                            @if($plan->status === 'active')
                                <span class="badge badge-success p-1"><i class="fa fa-check mr-1"></i> مفعلة حالياً</span>
                            @elseif($plan->status === 'draft')
                                <span class="badge badge-warning p-1"><i class="fa fa-pencil mr-1"></i> مسودة</span>
                            @else
                                <span class="badge badge-secondary p-1"><i class="fa fa-archive mr-1"></i> مؤرشفة</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        @if($plan->status !== 'active')
                            <form action="{{ route('admin.commission_plans.activate', $plan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من تفعيل هذه الخطة كخطة نشطة للمجموعة الإقليمية؟ سيتم أرشفة الخطة الحالية تلقائياً.');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success mr-2">
                                    <i class="fa fa-check-circle mr-1"></i> تفعيل الخطة الآن
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.commission_plans.index', ['group_id' => $plan->country_group_id]) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa fa-arrow-right mr-1"></i> العودة للخطط
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.commission_plans.update', $plan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Basic Info --}}
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label class="font-weight-bold">المجموعة الإقليمية</label>
                                <input type="text" class="form-control bg-light" value="{{ optional($plan->countryGroup)->name_ar }} ({{ optional($plan->countryGroup)->name_en }})" disabled>
                                <small class="text-muted">الخطة مرتبطة بهذه المجموعة ولا يمكن نقلها لمجموعة أخرى.</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold">اسم الخطة <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $plan->name) }}" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold">رمز الإصدار (Version Tag)</label>
                                <input type="text" name="version_tag" value="{{ old('version_tag', $plan->version_tag) }}" class="form-control text-monospace" placeholder="e.g. v2-2026">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="font-weight-bold">وصف الخطة / ملاحظات</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="أهداف وشروط الخطة">{{ old('description', $plan->description) }}</textarea>
                        </div>

                        <hr class="my-4">

                        {{-- Section 1: Direct Commission --}}
                        <div class="card bg-light border-0 mb-4 rounded-lg p-3">
                            <h5 class="font-weight-bold text-primary mb-3">
                                <i class="fa fa-handshake-o mr-1"></i> 1. إعدادات العمولة المباشرة (Direct Commission)
                            </h5>
                            <p class="small text-muted mb-3">
                                وفقاً للقرار المالي: يتم احتساب العمولة المباشرة للمستفيد دائماً بعملة خطة مجموعته الإقليمية.
                            </p>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="font-weight-bold d-block">طريقة احتساب العمولة المباشرة <span class="text-danger">*</span></label>
                                    <div class="custom-control custom-radio custom-control-inline mt-1">
                                        <input type="radio" id="dc_fixed" name="direct_commission_type" value="fixed_amount" class="custom-control-input"
                                            {{ old('direct_commission_type', $plan->direct_commission_type) === 'fixed_amount' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="dc_fixed">مبلغ ثابت بعملة المجموعة</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline mt-1">
                                        <input type="radio" id="dc_percent" name="direct_commission_type" value="percentage" class="custom-control-input"
                                            {{ old('direct_commission_type', $plan->direct_commission_type) === 'percentage' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="dc_percent">نسبة مئوية من السعر (مثل النظام المصري 50%)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3" id="fixedAmountBox">
                                    <label class="font-weight-bold">المبلغ الثابت للعمولة المباشرة لكل مبيعة <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="direct_commission_fixed_amount"
                                            value="{{ old('direct_commission_fixed_amount', $plan->direct_commission_fixed_amount) }}" class="form-control font-weight-bold">
                                        <div class="input-group-append">
                                            <span class="input-group-text currencyLabel font-weight-bold">{{ optional($plan->countryGroup)->effective_wallet_currency_code }}</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">المبلغ الذي يحصل عليه المستفيد بعملته عند شراء أي عضو مُحال منه.</small>
                                </div>

                                <div class="col-md-6 mb-3" id="percentBox">
                                    <label class="font-weight-bold">النسبة المئوية (%) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" max="100" name="direct_commission_percent"
                                            value="{{ old('direct_commission_percent', $plan->direct_commission_percent ? ($plan->direct_commission_percent * 100) : 50) }}" class="form-control font-weight-bold">
                                        <div class="input-group-append">
                                            <span class="input-group-text font-weight-bold">%</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">مثال: 50 يعني 50% من سعر الباقة أو الكاش باك.</small>
                                </div>
                            </div>

                            <div class="custom-control custom-checkbox mt-1">
                                <input type="checkbox" class="custom-control-input" id="honour_override" name="honour_product_cashback_override" value="1"
                                    {{ old('honour_product_cashback_override', $plan->honour_product_cashback_override) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="honour_override">
                                    احترام التجاوز المباشر للكاش باك المحدد على مستوى المنتج (إذا تم تحديده على المنتج).
                                </label>
                            </div>
                        </div>

                        {{-- Section 2: Binary Commission --}}
                        <div class="card bg-light border-0 mb-4 rounded-lg p-3">
                            <h5 class="font-weight-bold text-success mb-3">
                                <i class="fa fa-balance-scale mr-1"></i> 2. إعدادات التوازن الثنائي (Binary Commission)
                            </h5>
                            <p class="small text-muted mb-3">
                                وفقاً للقرار المالي: نقاط BV موحدة (1 BV = 1 BV)، وقيمة الشيك تُصرف للمستفيد بعملة خطته الإقليمية.
                            </p>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold">النقاط المطلوبة لكل شيك (BV Per Check) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="bv_per_check" value="{{ old('bv_per_check', $plan->bv_per_check) }}" class="form-control font-weight-bold" min="1" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text font-weight-bold">BV</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">الافتراضي 10 نقاط في كلا الطرفين لتكوين زوج/شيك.</small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold">القيمة الافتراضية للشيك الواحد <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="binary_default_check_amount"
                                            value="{{ old('binary_default_check_amount', $plan->binary_default_check_amount) }}" class="form-control font-weight-bold" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text currencyLabel font-weight-bold">{{ optional($plan->countryGroup)->effective_wallet_currency_code }}</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">القيمة التي يحصل عليها العضو عن كل زوج بعد استنفاد فترة العضو الجديد.</small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold">قيمة شيك العضو الجديد <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="binary_new_member_check_amount"
                                            value="{{ old('binary_new_member_check_amount', $plan->binary_new_member_check_amount) }}" class="form-control font-weight-bold text-success" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text currencyLabel font-weight-bold">{{ optional($plan->countryGroup)->effective_wallet_currency_code }}</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">مكافأة الانضمام لأول شهور (مصر: 300 ج.م).</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="font-weight-bold">مدة اعتبار العضو جديداً (بالشهور)</label>
                                    <input type="number" name="binary_new_member_months" value="{{ old('binary_new_member_months', $plan->binary_new_member_months) }}" class="form-control" min="1" max="12" required>
                                </div>
                            </div>

                            <h6 class="font-weight-bold text-dark mt-2 mb-2">محطات الترقية الإضافية (Stations 2 - 5)</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered bg-white mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>المحطة</th>
                                            <th>الشرط (نقاط المبيعات المباشرة CV للشهر السابق)</th>
                                            <th>قيمة الشيك الممنوحة للمحطة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @for($s = 2; $s <= 5; $s++)
                                        <tr>
                                            <td class="font-weight-bold">المحطة Station {{ $s }}</td>
                                            <td>
                                                <input type="number" step="0.01" min="0" name="binary_station_{{ $s }}_condition"
                                                    value="{{ old('binary_station_' . $s . '_condition', $plan->{'binary_station_' . $s . '_condition'} ?: 0) }}" class="form-control form-control-sm" placeholder="0">
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" step="0.01" min="0" name="binary_station_{{ $s }}_check_amount"
                                                        value="{{ old('binary_station_' . $s . '_check_amount', $plan->{'binary_station_' . $s . '_check_amount'} ?: 0) }}" class="form-control" placeholder="0">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text currencyLabel">{{ optional($plan->countryGroup)->effective_wallet_currency_code }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Section 3: Annual Renewal --}}
                        <div class="card bg-light border-0 mb-4 rounded-lg p-3">
                            <h5 class="font-weight-bold text-dark mb-3">
                                <i class="fa fa-calendar-check-o mr-1"></i> 3. رسوم التجديد السنوي (Annual Renewal)
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">رسوم التجديد السنوي لكل عقد/نود نشط <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="annual_renewal_fee_per_node"
                                            value="{{ old('annual_renewal_fee_per_node', $plan->annual_renewal_fee_per_node) }}" class="form-control font-weight-bold" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text currencyLabel font-weight-bold">{{ optional($plan->countryGroup)->effective_wallet_currency_code }}</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">مصر: 500 ج.م لكل عقد أساسي سنوي.</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.commission_plans.create', ['clone_from' => $plan->id, 'group_id' => $plan->country_group_id]) }}" class="btn btn-outline-info">
                                <i class="fa fa-copy mr-1"></i> استنساخ هذه الخطة إلى خطة جديدة
                            </a>
                            <button type="submit" class="btn btn-primary px-5 py-2 font-weight-bold shadow-sm">
                                <i class="fa fa-save mr-1"></i> تحديث خطة العمولات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function toggleDirectCommissionBoxes() {
        var isFixed = document.getElementById('dc_fixed').checked;
        var fixedBox = document.getElementById('fixedAmountBox');
        var percentBox = document.getElementById('percentBox');
        if (isFixed) {
            fixedBox.style.display = 'block';
            percentBox.style.display = 'none';
        } else {
            fixedBox.style.display = 'none';
            percentBox.style.display = 'block';
        }
    }

    document.getElementById('dc_fixed').addEventListener('change', toggleDirectCommissionBoxes);
    document.getElementById('dc_percent').addEventListener('change', toggleDirectCommissionBoxes);
    toggleDirectCommissionBoxes();
});
</script>
@endsection
