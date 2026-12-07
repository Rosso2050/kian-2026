@extends('layouts.system.master')
@section('title', 'إضافة مجموعة دول جديدة')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-dark">
                        <i class="fa fa-plus-circle text-primary mr-2"></i> إضافة مجموعة دول / سوق إقليمي جديد
                    </h5>
                    <a href="{{ route('admin.country_groups.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-right mr-1"></i> العودة للمجموعات
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.country_groups.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالعربية <span class="text-danger">*</span></label>
                                <input type="text" name="name_ar" value="{{ old('name_ar') }}" class="form-control" placeholder="مثال: مجموعة الخليج العربي" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالإنجليزية <span class="text-danger">*</span></label>
                                <input type="text" name="name_en" value="{{ old('name_en') }}" class="form-control" placeholder="e.g. Gulf Countries Group" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الرمز البرمجي الفريد (Code) <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code') }}" class="form-control text-monospace" placeholder="e.g. gulf, maghreb, europe" required>
                                <small class="text-muted">حروف إنجليزية صغيرة بدون مسافات تستخدم لتعريف السوق برمجياً.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">ترتيب العرض <span class="text-danger">*</span></label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', 10) }}" class="form-control" min="0" required>
                            </div>
                        </div>

                        <hr class="my-3">

                        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-money mr-1"></i> إعدادات العملة والتسعير</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">عملة التداول في المتجر <span class="text-danger">*</span></label>
                                <select name="currency_id" class="form-control" required>
                                    <option value="">-- اختر العملة --</option>
                                    @foreach($currencies as $curr)
                                        <option value="{{ $curr->id }}" {{ old('currency_id') == $curr->id ? 'selected' : '' }}>
                                            {{ $curr->name_ar }} ({{ $curr->code }} - {{ $curr->symbol }}) - سعر الصرف: {{ number_format($curr->exchange_rate_to_egp, 4) }} ج.م
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">العملة التي ستُعرض بها أسعار المنتجات في واجهة المتجر لهذه المجموعة.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">عملة رصيد المحفظة المالية (EC)</label>
                                <select name="wallet_currency_id" class="form-control">
                                    <option value="">نفس عملة التداول أعلاه (افتراضي)</option>
                                    @foreach($currencies as $curr)
                                        <option value="{{ $curr->id }}" {{ old('wallet_currency_id') == $curr->id ? 'selected' : '' }}>
                                            {{ $curr->name_ar }} ({{ $curr->code }} - {{ $curr->symbol }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">العملة التي سيُقيد بها رصيد محفظة العضو وتصرف بها شيكاته وعمولاته.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">عدد الخانات العشرية <span class="text-danger">*</span></label>
                                <select name="amount_decimal_places" class="form-control" required>
                                    <option value="0" {{ old('amount_decimal_places') == 0 ? 'selected' : '' }}>0 (بدون كسور)</option>
                                    <option value="2" {{ old('amount_decimal_places', 2) == 2 ? 'selected' : '' }}>2 (افتراضي - 0.00)</option>
                                    <option value="3" {{ old('amount_decimal_places') == 3 ? 'selected' : '' }}>3 (دينار كويتي/بحريني - 0.000)</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-3">

                        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-toggle-on mr-1"></i> خيارات التفعيل</h6>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-2">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="is_active">تفعيل المجموعة في النظام</label>
                                </div>
                                <small class="text-muted d-block mt-1">إذا تم التعطيل لن يتمكن المستخدمون من اختيار هذه المجموعة.</small>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="registration_open" name="registration_open" value="1" {{ old('registration_open', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="registration_open">فتح تسجيل الأعضاء الجدد</label>
                                </div>
                                <small class="text-muted d-block mt-1">السماح بتسجيل أعضاء جدد يختارون دول هذه المجموعة.</small>
                            </div>
                        </div>

                        <hr class="my-3">

                        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-shield-alt mr-1"></i> متطلبات تنشيط المستخدمين والتحويلات المالية</h6>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <div class="card border p-3 h-100 bg-light" style="border-radius: 10px;">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="require_voice_recording" name="require_voice_recording" value="1" {{ old('require_voice_recording', false) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold text-dark" for="require_voice_recording">
                                            <i class="fa fa-microphone text-info mr-1"></i> اشتراط التسجيل الصوتي
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        عند التفعيل (ON): يشترط إتمام العضو للتسجيل الصوتي لتنشيط حسابه وإمكانية تحويل الأموال.<br>
                                        عند الإيقاف (OFF): يتم التنشيط والتحويل دون الحاجة لتسجيل صوتي.
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border p-3 h-100 bg-light" style="border-radius: 10px;">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="require_contract_upload" name="require_contract_upload" value="1" {{ old('require_contract_upload', false) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold text-dark" for="require_contract_upload">
                                            <i class="fa fa-file-contract text-warning mr-1"></i> اشتراط رفع العقود
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        عند التفعيل (ON): يشترط رفع واستلام العقد المعتمد لتنشيط الحساب وإمكانية تحويل الأموال.<br>
                                        عند الإيقاف (OFF): يتم التنشيط والتحويل دون الحاجة لرفع عقد.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="font-weight-bold">الوصف</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="ملاحظات توضيحية حول السوق">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="font-weight-bold">ملاحظات الإدارة الداخلية</label>
                            <textarea name="admin_notes" class="form-control" rows="2" placeholder="ملاحظات سرية للإدارة">{{ old('admin_notes') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm">
                                <i class="fa fa-save mr-1"></i> حفظ المجموعة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
