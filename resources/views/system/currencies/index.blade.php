@extends('layouts.system.master')
@section('title', 'العملات وأسعار الصرف')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    {{-- Header --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">
                    <i class="fa fa-money text-success mr-2"></i> إدارة العملات وأسعار الصرف
                </h3>
                <p class="text-muted mb-0">جميع أسعار الصرف مُقاسة بالنسبة إلى العملة الأساسية للنظام (الجنيه المصري = 1.000000 EGP).</p>
            </div>
            <div>
                <a href="{{ route('admin.currencies.create') }}" class="btn btn-success shadow-sm">
                    <i class="fa fa-plus mr-1"></i> إضافة عملة جديدة
                </a>
            </div>
        </div>
    </div>

    {{-- Explanation Alert --}}
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-3">
        <i class="fa fa-info-circle fa-2x mr-3 text-info"></i>
        <div>
            <strong>قاعدة احتساب سعر الصرف:</strong>
            سعر الصرف المدخل لكل عملة يمثل <code>كم جنيهاً مصرياً يعادل 1 وحدة من هذه العملة</code>.
            مثلاً: إذا كان 1 دولار = 50.00 ج.م، فإن سعر الصرف المسجل هو 50.000000.
        </div>
    </div>

    {{-- Currencies Table --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="mb-0 font-weight-bold text-dark">قائمة العملات المعتمدة</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 text-center" style="width: 50px;">#</th>
                        <th class="py-3">رمز العملة (ISO)</th>
                        <th class="py-3">اسم العملة</th>
                        <th class="py-3 text-center">الرمز المختصر</th>
                        <th class="py-3 text-center">الكسور العشرية</th>
                        <th class="py-3 text-center">سعر الصرف إلى الجنيه (EGP)</th>
                        <th class="py-3 text-center">آخر تحديث</th>
                        <th class="py-3 text-center">المجموعات المرتبطة</th>
                        <th class="py-3 text-center">الحالة</th>
                        <th class="py-3 text-center" style="width: 180px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($currencies as $currency)
                    <tr>
                        <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge badge-dark text-monospace font-weight-bold px-2 py-1" style="font-size: 1rem;">
                                {{ $currency->code }}
                            </span>
                            @if($currency->is_base)
                                <span class="badge badge-primary mr-1">العملة الأساسية (Reference)</span>
                            @endif
                        </td>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $currency->name_ar }}</div>
                            <small class="text-muted">{{ $currency->name_en }}</small>
                        </td>
                        <td class="text-center font-weight-bold">
                            {{ $currency->symbol ?: '-' }}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-light border">{{ $currency->decimal_places }} خانات</span>
                        </td>
                        <td class="text-center font-weight-bold">
                            @if($currency->is_base)
                                <span class="text-primary">1.000000 ج.م</span>
                            @else
                                <span class="text-success font-weight-bold" style="font-size: 1.05rem;">
                                    {{ number_format($currency->exchange_rate_to_egp, 4) }} ج.م
                                </span>
                            @endif
                        </td>
                        <td class="text-center small text-muted">
                            {{ $currency->rate_updated_at ? \Carbon\Carbon::parse($currency->rate_updated_at)->diffForHumans() : '-' }}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-pill badge-info">{{ $currency->country_groups_count }} مجموعات</span>
                        </td>
                        <td class="text-center">
                            @if($currency->is_active)
                                <span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i> نشط</span>
                            @else
                                <span class="badge badge-secondary px-2 py-1"><i class="fa fa-times mr-1"></i> معطل</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                @if(!$currency->is_base)
                                <button type="button" class="btn btn-sm btn-outline-success" data-toggle="modal" data-target="#updateRateModal{{ $currency->id }}" title="تحديث سعر الصرف">
                                    <i class="fa fa-refresh mr-1"></i> سعر الصرف
                                </button>
                                @endif
                                <a href="{{ route('admin.currencies.history', $currency->id) }}" class="btn btn-sm btn-outline-secondary" title="سجل أسعار الصرف">
                                    <i class="fa fa-history"></i>
                                </a>
                                <a href="{{ route('admin.currencies.edit', $currency->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                    <i class="fa fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal for Rate Update --}}
                    @if(!$currency->is_base)
                    <div class="modal fade" id="updateRateModal{{ $currency->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.currencies.update_rate', $currency->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title font-weight-bold">
                                            <i class="fa fa-refresh text-success mr-1"></i> تحديث سعر صرف: {{ $currency->name_ar }} ({{ $currency->code }})
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="alert alert-light border small text-muted mb-3">
                                            السعر الحالي: <strong>{{ number_format($currency->exchange_rate_to_egp, 6) }} ج.م</strong>
                                            لكل 1 {{ $currency->code }}.
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="font-weight-bold">سعر الصرف الجديد (بالجنيه المصري) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" step="0.000001" min="0.000001" name="exchange_rate_to_egp" value="{{ $currency->exchange_rate_to_egp }}" class="form-control form-control-lg font-weight-bold text-success" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text font-weight-bold">EGP</span>
                                                </div>
                                            </div>
                                            <small class="text-muted">1 {{ $currency->code }} = كم جنيه مصري؟</small>
                                        </div>

                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">سبب التحديث / ملاحظات التدقيق</label>
                                            <textarea name="notes" class="form-control" rows="2" placeholder="مثال: تحديث أسبوعي وفق نشرة البنك المركزي"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                                        <button type="submit" class="btn btn-success font-weight-bold shadow-sm">
                                            <i class="fa fa-check mr-1"></i> اعتماد وحفظ السعر
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            لا توجد عملات مضافة حتى الآن.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
