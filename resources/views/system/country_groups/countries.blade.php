@extends('layouts.system.master')
@section('title', 'توزيع وتفعيل الدول')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    {{-- Header --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">
                    <i class="fa fa-flag text-primary mr-2"></i> إدارة وتوزيع الدول على المجموعات
                </h3>
                <p class="text-muted mb-0">تحديد المجموعة الإقليمية لكل دولة، وتفعيل السوق وفتح التسجيل لكل بلد على حدة.</p>
            </div>
            <div>
                <a href="{{ route('admin.country_groups.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-right mr-1"></i> العودة للمجموعات
                </a>
            </div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm rounded-lg mb-3">
        <div class="card-body p-3">
            <form action="{{ route('admin.country_groups.countries') }}" method="GET" class="row align-items-center">
                <div class="col-md-4 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">تصفية حسب المجموعة الإقليمية:</label>
                    <select name="group_id" class="form-control font-weight-bold" onchange="this.form.submit()" style="color: #000000 !important; background-color: #ffffff !important; font-weight: 700; border: 1.5px solid #cbd5e1;">
                        <option value="" style="color: #000000 !important; background-color: #ffffff !important;">-- جميع الدول --</option>
                        <option value="none" {{ request('group_id') === 'none' ? 'selected' : '' }} style="color: #000000 !important; background-color: #ffffff !important;">-- دول غير مخصصة لمجموعة --</option>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" {{ request('group_id') == $g->id ? 'selected' : '' }} style="color: #000000 !important; background-color: #ffffff !important;">
                                {{ $g->name_ar }} ({{ $g->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-muted mb-1">بحث بالاسم أو الرمز:</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control font-weight-bold" placeholder="اسم الدولة، ISO2 (EG, AE, SA...)" style="color: #000000 !important; background-color: #ffffff !important; border: 1.5px solid #cbd5e1;">
                </div>
                <div class="col-md-3 d-flex align-items-end pt-4">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fa fa-search mr-1"></i> بحث
                    </button>
                    @if(request()->hasAny(['group_id', 'search']))
                        <a href="{{ route('admin.country_groups.countries') }}" class="btn btn-light">إلغاء</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Countries Table --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">قائمة الدول ({{ $countries->count() }})</h5>
            <span class="small text-muted">اضغط على زر التعديل لربط الدولة بمجموعة أو تفعيلها</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 text-center" style="width: 50px;">#</th>
                        <th class="py-3">الدولة</th>
                        <th class="py-3 text-center">رمز ISO</th>
                        <th class="py-3 text-center">مفتاح الهاتف</th>
                        <th class="py-3 text-center">المنطقة الزمنية</th>
                        <th class="py-3">المجموعة الإقليمية</th>
                        <th class="py-3 text-center">سوق نشط</th>
                        <th class="py-3 text-center">التسجيل</th>
                        <th class="py-3 text-center" style="width: 100px;">تعديل</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($countries as $country)
                    <tr>
                        <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $country->name_ar }}</div>
                            <small class="text-muted">{{ $country->name_en }}</small>
                            @if($country->is_system_default)
                                <span class="badge badge-primary mr-1">الدولة الافتراضية للنظام</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($country->iso2)
                                <span class="badge badge-light border text-monospace font-weight-bold">{{ $country->iso2 }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center text-monospace">
                            {{ $country->phone_prefix ?: '-' }}
                        </td>
                        <td class="text-center small text-muted">
                            {{ $country->timezone ?: '-' }}
                        </td>
                        <td>
                            @if($country->countryGroup)
                                <span class="badge badge-info px-2 py-1">
                                    <i class="fa fa-object-group mr-1"></i> {{ $country->countryGroup->name_ar }}
                                </span>
                                <div class="small text-muted">العملة: {{ $country->countryGroup->effective_wallet_currency_code }}</div>
                            @else
                                <span class="badge badge-warning px-2 py-1">غير مخصصة لمجموعة</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($country->is_market_active)
                                <span class="badge badge-success px-2 py-1"><i class="fa fa-check"></i> نعم</span>
                            @else
                                <span class="badge badge-secondary px-2 py-1"><i class="fa fa-times"></i> لا</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($country->registration_open)
                                <span class="badge badge-success px-2 py-1"><i class="fa fa-check"></i> مفتوح</span>
                            @else
                                <span class="badge badge-secondary px-2 py-1"><i class="fa fa-times"></i> مغلق</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-open-country-modal" data-toggle="modal" data-target="#editCountryModal{{ $country->id }}" onclick="$('#editCountryModal{{ $country->id }}').modal('show')">
                                <i class="fa fa-edit mr-1"></i> ضبط
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            لا توجد دول مطابقة لمعايير البحث.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modals for Editing Countries (Outside Table for Standard Bootstrap Rendering & Accessibility) --}}
@foreach($countries as $country)
<div class="modal fade" id="editCountryModal{{ $country->id }}" tabindex="-1" role="dialog" aria-labelledby="editCountryModalLabel{{ $country->id }}" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.country_groups.countries.update', $country->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title font-weight-bold" id="editCountryModalLabel{{ $country->id }}">
                        <i class="fa fa-flag text-primary mr-1"></i> ضبط الدولة: {{ $country->name_ar }} ({{ $country->name_en }})
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark">المجموعة الإقليمية</label>
                        <select name="country_group_id" class="form-control font-weight-bold" style="color: #000000 !important; background-color: #ffffff !important;">
                            <option value="" style="color: #000000 !important; background-color: #ffffff !important;">-- بدون مجموعة --</option>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}" {{ $country->country_group_id == $g->id ? 'selected' : '' }} style="color: #000000 !important; background-color: #ffffff !important;">
                                    {{ $g->name_ar }} (عملة: {{ $g->currency_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark">رمز ISO2</label>
                            <input type="text" name="iso2" value="{{ $country->iso2 }}" maxlength="2" class="form-control text-uppercase font-weight-bold" placeholder="EG, AE, SA" style="color: #000000 !important; background-color: #ffffff !important;">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark">رمز ISO3</label>
                            <input type="text" name="iso3" value="{{ $country->iso3 }}" maxlength="3" class="form-control text-uppercase font-weight-bold" placeholder="EGY, ARE, SAU" style="color: #000000 !important; background-color: #ffffff !important;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark">مفتاح الهاتف</label>
                            <input type="text" name="phone_prefix" value="{{ $country->phone_prefix }}" class="form-control font-weight-bold" placeholder="+20, +971" style="color: #000000 !important; background-color: #ffffff !important;">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark">المنطقة الزمنية</label>
                            <input type="text" name="timezone" value="{{ $country->timezone }}" class="form-control font-weight-bold" placeholder="Africa/Cairo" style="color: #000000 !important; background-color: #ffffff !important;">
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="form-group mb-2">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_market_active_{{ $country->id }}" name="is_market_active" value="1" {{ $country->is_market_active ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark" for="is_market_active_{{ $country->id }}">سوق نشط لعمليات البيع والشحن</label>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="registration_open_{{ $country->id }}" name="registration_open" value="1" {{ $country->registration_open ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark" for="registration_open_{{ $country->id }}">فتح تسجيل الأعضاء الجدد من هذه الدولة</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">
                        <i class="fa fa-save mr-1"></i> حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@section('scripts')
<script>
    $(document).ready(function() {
        $(document).on('click', '.btn-open-country-modal', function(e) {
            e.preventDefault();
            var target = $(this).attr('data-target');
            if (target && $(target).length) {
                $(target).modal('show');
            }
        });
    });
</script>
@endsection
@endsection
