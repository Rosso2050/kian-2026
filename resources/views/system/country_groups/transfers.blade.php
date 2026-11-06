@extends('layouts.system.master')
@section('title', 'نقل الأعضاء بين المجموعات الإقليمية')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="card border-0 shadow-sm rounded-lg mb-4">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1 font-weight-bold text-dark">
                    <i class="fa fa-exchange text-info mr-2"></i> نقل الأعضاء بين المجموعات الإقليمية وسجل التدقيق
                </h5>
                <p class="text-muted small mb-0">
                    البحث عن الأعضاء، ونقلهم بين المجموعات مع الاحتفاظ بسجل تدقيق كامل وشامل (Audit Trail).
                </p>
            </div>
            <a href="{{ route('admin.country_groups.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-globe mr-1"></i> إدارة المجموعات
            </a>
        </div>

        {{-- Search Member Bar --}}
        <div class="card-body bg-light border-top border-bottom py-3">
            <form method="GET" action="{{ route('admin.user_transfers.index') }}" class="row align-items-center">
                <div class="col-md-7">
                    <div class="input-group">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-lg"
                            placeholder="ابحث برقم العضوية (ID أو Ref ID)، أو البريد، أو الموبايل، أو الرقم القومي...">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4 font-weight-bold" type="submit">
                                <i class="fa fa-search mr-1"></i> بحث عن العضو
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 text-muted small">
                    <i class="fa fa-info-circle mr-1 text-primary"></i>
                    سيتم عرض تفاصيل العضو ومجموعته الحالية وإمكانية نقله لمجموعة أخرى مع توثيق السبب.
                </div>
            </form>
        </div>

        {{-- Member Context Section if found --}}
        @if(request()->filled('search'))
            @if($selectedUser)
                <div class="card-body p-4 border-bottom">
                    <div class="row">
                        {{-- User Info Card --}}
                        <div class="col-lg-5 mb-4 mb-lg-0">
                            <div class="card border-0 bg-light rounded-lg p-3 h-100">
                                <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3">
                                    <i class="fa fa-user-circle text-primary mr-1"></i> بيانات العضو الحالي
                                </h6>
                                <div class="mb-2">
                                    <span class="text-muted">الاسم الكامل:</span>
                                    <strong class="text-dark">{{ $selectedUser->fullname }}</strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">كود الإحالة (Ref ID):</span>
                                    <code class="text-primary font-weight-bold">{{ $selectedUser->ref_id }}</code>
                                    <span class="text-muted ml-2">(ID: #{{ $selectedUser->id }})</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">الموبايل / البريد:</span>
                                    <span class="text-dark">{{ $selectedUser->mobile }} | {{ $selectedUser->email }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">دولة الإقامة:</span>
                                    <span class="badge badge-light border">{{ optional($selectedUser->country)->name_ar ?: 'غير محدد' }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">المجموعة الإقليمية الحالية:</span>
                                    <span class="badge badge-primary px-2 py-1">
                                        <i class="fa fa-globe mr-1"></i> {{ optional($selectedUser->countryGroup)->name_ar ?: 'غير محدد' }}
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">عملة المحفظة:</span>
                                    <code class="font-weight-bold text-success">{{ $selectedUser->effective_wallet_currency_code }}</code>
                                </div>
                                <div>
                                    <span class="text-muted">تاريخ التسجيل:</span>
                                    <span class="text-muted small">{{ $selectedUser->created_at ? $selectedUser->created_at->format('Y-m-d H:i') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Transfer Form Card --}}
                        <div class="col-lg-7">
                            <div class="card border border-warning rounded-lg p-3">
                                <h6 class="font-weight-bold text-warning border-bottom pb-2 mb-3">
                                    <i class="fa fa-exchange mr-1"></i> نقل العضو إلى مجموعة إقليمية جديدة
                                </h6>
                                <form action="{{ route('admin.user_transfers.transfer', $selectedUser->id) }}" method="POST" onsubmit="return confirm('تأكيد نقل العضو {{ $selectedUser->fullname }} إلى المجموعة الجديدة؟ سيتم تسجيل سبب النقل في سجل التدقيق المالي.');">
                                    @csrf

                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-dark">اختر المجموعة الإقليمية الجديدة <span class="text-danger">*</span></label>
                                        <select name="new_country_group_id" class="form-control font-weight-bold" required>
                                            <option value="">-- اختر المجموعة الجديدة --</option>
                                            @foreach($groups as $g)
                                                <option value="{{ $g->id }}" {{ $selectedUser->country_group_id == $g->id ? 'disabled' : '' }}>
                                                    {{ $g->name_ar }} (عملة المحفظة: {{ $g->effective_wallet_currency_code }})
                                                    @if($selectedUser->country_group_id == $g->id) [المجموعة الحالية] @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-dark">سبب النقل / الملاحظات الإدارية <span class="text-danger">*</span></label>
                                        <textarea name="reason" rows="3" class="form-control" placeholder="يرجى كتابة سبب النقل بوضوح (مثال: انتقال إقامة العضو إلى الإمارات العربية المتحدة بناءً على إثبات الهوية المقدم)..." required minlength="5" maxlength="500"></textarea>
                                        <small class="text-muted">هذا الحقل إلزامي وسيتم تسجيله في تقارير التدقيق الإدارية.</small>
                                    </div>

                                    <div class="alert alert-light border small text-muted mb-3">
                                        <i class="fa fa-shield text-info mr-1"></i>
                                        <strong>تنبيهات هامة:</strong>
                                        <ul class="mb-0 pr-3">
                                            <li>سيتم تحديث عملة محفظة العضو لعملة المجموعة الجديدة تلقائياً.</li>
                                            <li>العمولات المباشرة والترقيات المستقبلية ستحتسب وفقاً لخطة عمولات المجموعة الجديدة.</li>
                                            <li>موقع العضو في الشجرة الثنائية ونقاط BV السابقة لا تتأثر.</li>
                                        </ul>
                                    </div>

                                    <button type="submit" class="btn btn-warning px-4 font-weight-bold shadow-sm">
                                        <i class="fa fa-check mr-1"></i> تنفيذ النقل وتسجيله
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Member's own transfer history --}}
                    @if($history->isNotEmpty())
                        <div class="mt-4">
                            <h6 class="font-weight-bold text-dark mb-2">
                                <i class="fa fa-history mr-1"></i> سجل تنقلات هذا العضو ({{ $history->count() }})
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered bg-white mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>التاريخ والوقت</th>
                                            <th>من مجموعة</th>
                                            <th>إلى مجموعة</th>
                                            <th>سبب النقل</th>
                                            <th>تم بواسطة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($history as $item)
                                            <tr>
                                                <td class="text-muted small">{{ $item->created_at ? $item->created_at->format('Y-m-d H:i') : '-' }}</td>
                                                <td>{{ optional($item->oldCountryGroup)->name_ar ?: 'غير محدد' }}</td>
                                                <td><span class="badge badge-info">{{ optional($item->newCountryGroup)->name_ar }}</span></td>
                                                <td class="small">{{ $item->transfer_reason }}</td>
                                                <td class="small">
                                                    @if($item->transfer_type === 'admin')
                                                        <span class="badge badge-secondary">{{ optional($item->admin)->fullname ?: 'مدير النظام' }}</span>
                                                    @elseif($item->transfer_type === 'initial_registration')
                                                        <span class="badge badge-light border">تسجيل أولي</span>
                                                    @else
                                                        <span class="badge badge-light">{{ $item->transfer_type }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="card-body py-5 text-center text-muted">
                    <i class="fa fa-user-times fa-3x mb-2 text-warning d-block"></i>
                    لم يتم العثور على أي عضو يطابق البحث: <strong>"{{ request('search') }}"</strong>
                </div>
            @endif
        @endif

        {{-- System-wide Recent Transfers Section --}}
        <div class="card-body">
            <h6 class="font-weight-bold text-dark mb-3">
                <i class="fa fa-clock-o text-muted mr-1"></i> أحدث عمليات نقل المجموعات المسجلة في النظام
            </h6>
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>التاريخ</th>
                            <th>العضو</th>
                            <th>من مجموعة</th>
                            <th>إلى مجموعة</th>
                            <th>السبب</th>
                            <th>طريقة النقل / المنفذ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransfers as $rt)
                            <tr>
                                <td class="text-muted small text-nowrap">
                                    {{ $rt->created_at ? $rt->created_at->format('Y-m-d H:i') : '-' }}
                                </td>
                                <td>
                                    @if($rt->user)
                                        <a href="{{ route('admin.user_transfers.index', ['search' => $rt->user->id]) }}" class="font-weight-bold text-dark">
                                            {{ $rt->user->fullname }}
                                        </a>
                                        <small class="text-muted d-block">Ref: {{ $rt->user->ref_id }}</small>
                                    @else
                                        <span class="text-muted">مستخدم غير متوفر (#{{ $rt->user_id }})</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-light border">
                                        {{ optional($rt->oldCountryGroup)->name_ar ?: 'غير محدد' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        {{ optional($rt->newCountryGroup)->name_ar ?: '-' }}
                                    </span>
                                </td>
                                <td class="small" style="max-width: 300px;">
                                    {{ $rt->transfer_reason ?: '-' }}
                                </td>
                                <td>
                                    @if($rt->transfer_type === 'admin')
                                        <span class="badge badge-primary">إداري ({{ optional($rt->admin)->fullname ?: 'Admin' }})</span>
                                    @elseif($rt->transfer_type === 'initial_registration')
                                        <span class="badge badge-light border">تسجيل أولي</span>
                                    @elseif($rt->transfer_type === 'system_migration')
                                        <span class="badge badge-secondary">ترحيل النظام</span>
                                    @else
                                        <span class="badge badge-light border">{{ $rt->transfer_type }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    لا توجد عمليات نقل مسجلة حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
