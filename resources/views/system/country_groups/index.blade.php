@extends('layouts.system.master')
@section('title', 'مجموعات الدول والأسواق')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    {{-- Header & Stats --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">
                    <i class="fa fa-object-group text-primary mr-2"></i> إدارة مجموعات الدول والأسواق الإقليمية
                </h3>
                <p class="text-muted mb-0">تحديد مناطق العمليات، والعملات الموحدة لكل سوق، وخطط العمولات المرتبطة بكل مجموعة.</p>
            </div>
            <div>
                <a href="{{ route('admin.country_groups.countries') }}" class="btn btn-outline-info mr-2">
                    <i class="fa fa-flag mr-1"></i> توزيع الدول
                </a>
                <a href="{{ route('admin.country_groups.create') }}" class="btn btn-primary shadow-sm">
                    <i class="fa fa-plus mr-1"></i> إضافة مجموعة جديدة
                </a>
            </div>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg" style="border-right: 4px solid #007bff !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">إجمالي المجموعات</span>
                            <h3 class="font-weight-bold mb-0 text-dark">{{ $groups->count() }}</h3>
                        </div>
                        <div class="rounded-circle bg-light p-3 text-primary">
                            <i class="fa fa-globe fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg" style="border-right: 4px solid #28a745 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">الدول الموزعة</span>
                            <h3 class="font-weight-bold mb-0 text-success">{{ $assignedCountries }} / {{ $totalCountries }}</h3>
                        </div>
                        <div class="rounded-circle bg-light p-3 text-success">
                            <i class="fa fa-flag fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg" style="border-right: 4px solid #17a2b8 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">الأعضاء المرتبطين</span>
                            <h3 class="font-weight-bold mb-0 text-info">{{ number_format($totalUsers) }}</h3>
                        </div>
                        <div class="rounded-circle bg-light p-3 text-info">
                            <i class="fa fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg" style="border-right: 4px solid #ffc107 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">المجموعات النشطة</span>
                            <h3 class="font-weight-bold mb-0 text-warning">{{ $groups->where('is_active', true)->count() }}</h3>
                        </div>
                        <div class="rounded-circle bg-light p-3 text-warning">
                            <i class="fa fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Groups Table --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="mb-0 font-weight-bold text-dark">قائمة المجموعات الإقليمية</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 text-center" style="width: 60px;">#</th>
                        <th class="py-3">اسم المجموعة</th>
                        <th class="py-3">الرمز البرمجي</th>
                        <th class="py-3">عملة التداول</th>
                        <th class="py-3">عملة المحفظة</th>
                        <th class="py-3">الدول التابعة</th>
                        <th class="py-3">خطة العمولات النشطة</th>
                        <th class="py-3 text-center">الأعضاء</th>
                        <th class="py-3 text-center">التسجيل الصوتي والعقود</th>
                        <th class="py-3 text-center">الحالة</th>
                        <th class="py-3 text-center">التسجيل</th>
                        <th class="py-3 text-center" style="width: 150px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $group)
                    <tr>
                        <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $group->name_ar }}</div>
                            <small class="text-muted">{{ $group->name_en }}</small>
                        </td>
                        <td>
                            <span class="badge badge-light border text-monospace px-2 py-1">{{ $group->code }}</span>
                        </td>
                        <td>
                            <span class="badge badge-primary px-2 py-1">
                                {{ $group->currency_code }}
                                @if($group->currency)
                                    <small>({{ $group->currency->symbol }})</small>
                                @endif
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-info px-2 py-1">
                                {{ $group->effective_wallet_currency_code }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-pill badge-secondary">{{ $group->countries_count }} دول</span>
                            @if($group->countries->isNotEmpty())
                                <div class="small text-muted mt-1">
                                    {{ $group->countries->pluck('name_ar')->take(3)->implode('، ') }}
                                    @if($group->countries->count() > 3)
                                        <small class="text-primary">+{{ $group->countries->count() - 3 }} أخرى</small>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($group->activeCommissionPlan)
                                <a href="{{ route('admin.commission_plans.edit', $group->activeCommissionPlan->id) }}" class="text-success font-weight-bold">
                                    <i class="fa fa-check-circle mr-1"></i> {{ $group->activeCommissionPlan->name }}
                                </a>
                                <div class="small text-muted">
                                    {{ $group->activeCommissionPlan->direct_commission_type == 'fixed_amount' ? 'عمولة مباشرة: ' . number_format($group->activeCommissionPlan->direct_commission_fixed_amount) . ' ' . $group->effective_wallet_currency_code : 'عمولة مباشرة: ' . ($group->activeCommissionPlan->direct_commission_percent * 100) . '%' }}
                                </div>
                            @else
                                <span class="badge badge-warning">لا توجد خطة نشطة</span>
                                <a href="{{ route('admin.commission_plans.create', ['group_id' => $group->id]) }}" class="d-block small text-primary mt-1">
                                    + إنشاء خطة
                                </a>
                            @endif
                        </td>
                        <td class="text-center font-weight-bold">
                            {{ number_format($group->users_count) }}
                        </td>
                        <td class="text-center">
                            <div class="d-flex flex-column align-items-center" style="gap: 3px;">
                                @if($group->require_voice_recording)
                                    <span class="badge badge-success px-2 py-1" style="font-size: 10.5px;" title="التسجيل الصوتي مطلوب"><i class="fa fa-microphone mr-1"></i> صوتي: ON</span>
                                @else
                                    <span class="badge badge-light border text-muted px-2 py-1" style="font-size: 10.5px;"><i class="fa fa-microphone-slash mr-1"></i> صوتي: OFF</span>
                                @endif
                                @if($group->require_contract_upload)
                                    <span class="badge badge-warning text-dark px-2 py-1" style="font-size: 10.5px;" title="رفع العقود مطلوب"><i class="fa fa-file-contract mr-1"></i> عقود: ON</span>
                                @else
                                    <span class="badge badge-light border text-muted px-2 py-1" style="font-size: 10.5px;"><i class="fa fa-times mr-1"></i> عقود: OFF</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            @if($group->is_active)
                                <span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i> نشط</span>
                            @else
                                <span class="badge badge-danger px-2 py-1"><i class="fa fa-times mr-1"></i> معطل</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($group->registration_open)
                                <span class="badge badge-outline-success border border-success text-success px-2 py-1">مفتوح</span>
                            @else
                                <span class="badge badge-outline-secondary border border-secondary text-secondary px-2 py-1">مغلق</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.country_groups.edit', $group->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.regional_pricing.index', ['group_id' => $group->id]) }}" class="btn btn-sm btn-outline-info" title="أسعار الباقات">
                                    <i class="fa fa-tags"></i>
                                </a>
                                <a href="{{ route('admin.commission_plans.index', ['group_id' => $group->id]) }}" class="btn btn-sm btn-outline-success" title="خطط العمولات">
                                    <i class="fa fa-sitemap"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4 text-muted">
                            لا توجد مجموعات دول مضافة حتى الآن.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
