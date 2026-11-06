@extends('layouts.system.master')
@section('title', 'خطط العمولات')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    {{-- Header --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">
                    <i class="fa fa-sitemap text-success mr-2"></i> إدارة خطط العمولات الإقليمية
                </h3>
                <p class="text-muted mb-0">خطط العمولات المباشرة والتوازن الثنائي ورسوم التجديد لكل مجموعة دول بشكل مستقل.</p>
            </div>
            <div>
                <a href="{{ route('admin.commission_plans.create', ['group_id' => request('group_id')]) }}" class="btn btn-success shadow-sm">
                    <i class="fa fa-plus mr-1"></i> إنشاء خطة عمولات جديدة
                </a>
            </div>
        </div>
    </div>

    {{-- Filter by Group --}}
    <div class="card border-0 shadow-sm rounded-lg mb-3">
        <div class="card-body p-3">
            <form action="{{ route('admin.commission_plans.index') }}" method="GET" class="row align-items-center">
                <div class="col-md-5">
                    <label class="small font-weight-bold text-muted mb-1">تصفية حسب المجموعة الإقليمية:</label>
                    <select name="group_id" class="form-control" onchange="this.form.submit()">
                        <option value="">-- جميع المجموعات --</option>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" {{ request('group_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->name_ar }} (عملة: {{ $g->effective_wallet_currency_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(request('group_id'))
                <div class="col-md-3 d-flex align-items-end pt-4">
                    <a href="{{ route('admin.commission_plans.index') }}" class="btn btn-light">إلغاء التصفية</a>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Plans Table --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="mb-0 font-weight-bold text-dark">قائمة خطط العمولات</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 text-center" style="width: 50px;">#</th>
                        <th class="py-3">الخطة / الإصدار</th>
                        <th class="py-3">المجموعة الإقليمية</th>
                        <th class="py-3 text-center">الحالة</th>
                        <th class="py-3">العمولة المباشرة</th>
                        <th class="py-3">قيمة الشيك البايناري</th>
                        <th class="py-3 text-center">النقاط لكل زوج</th>
                        <th class="py-3 text-center">شيك العضو الجديد</th>
                        <th class="py-3 text-center">رسوم التجديد</th>
                        <th class="py-3 text-center" style="width: 170px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                    @php($curr = $plan->countryGroup ? $plan->countryGroup->effective_wallet_currency_code : 'EGP')
                    <tr>
                        <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $plan->name }}</div>
                            @if($plan->version_tag)
                                <small class="badge badge-light border text-monospace">{{ $plan->version_tag }}</small>
                            @endif
                            @if($plan->effective_from)
                                <small class="text-muted d-block">مطبقة منذ: {{ $plan->effective_from->format('Y-m-d') }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-info px-2 py-1">
                                <i class="fa fa-object-group mr-1"></i> {{ $plan->countryGroup ? $plan->countryGroup->name_ar : '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($plan->status === 'active')
                                <span class="badge badge-success px-2 py-1"><i class="fa fa-check-circle mr-1"></i> نشطة (مطبقة)</span>
                            @elseif($plan->status === 'draft')
                                <span class="badge badge-warning px-2 py-1"><i class="fa fa-clock-o mr-1"></i> مسودة</span>
                            @else
                                <span class="badge badge-secondary px-2 py-1">مؤرشفة</span>
                            @endif
                        </td>
                        <td>
                            @if($plan->direct_commission_type === 'fixed_amount')
                                <span class="badge badge-light border font-weight-bold text-dark">مبلغ ثابت</span>
                                <div class="font-weight-bold text-primary mt-1">
                                    {{ number_format($plan->direct_commission_fixed_amount) }} {{ $curr }}
                                </div>
                            @else
                                <span class="badge badge-light border font-weight-bold text-dark">نسبة مئوية</span>
                                <div class="font-weight-bold text-primary mt-1">
                                    {{ $plan->direct_commission_percent * 100 }}%
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="font-weight-bold text-dark">
                                {{ number_format($plan->binary_default_check_amount) }} {{ $curr }}
                            </div>
                            <small class="text-muted">المحطات: 2-5 محددة</small>
                        </td>
                        <td class="text-center font-weight-bold">
                            <span class="badge badge-light border">{{ $plan->bv_per_check }} BV</span>
                        </td>
                        <td class="text-center">
                            <div class="font-weight-bold text-success">{{ number_format($plan->binary_new_member_check_amount) }} {{ $curr }}</div>
                            <small class="text-muted">أول {{ $plan->binary_new_member_months }} شهور</small>
                        </td>
                        <td class="text-center font-weight-bold">
                            {{ number_format($plan->annual_renewal_fee_per_node) }} {{ $curr }}
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                @if($plan->status !== 'active')
                                <form action="{{ route('admin.commission_plans.activate', $plan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من تفعيل هذه الخطة؟ سيتم أرشفة الخطة السابقة تلقائياً.')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="تفعيل الخطة">
                                        <i class="fa fa-check"></i> تفعيل
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('admin.commission_plans.edit', $plan->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.commission_plans.create', ['clone_from' => $plan->id]) }}" class="btn btn-sm btn-outline-secondary" title="استنساخ كخطة جديدة">
                                    <i class="fa fa-copy"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            لا توجد خطط عمولات مضافة حتى الآن.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
