@extends('layouts.system.master')
@section('title', 'تعديل مجموعة: ' . $group->name_ar)

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-edit text-primary mr-2"></i> تعديل مجموعة: {{ $group->name_ar }}
                        </h5>
                        <small class="text-muted">الرمز: {{ $group->code }} | الدول التابعة: {{ $group->countries->count() }}</small>
                    </div>
                    <a href="{{ route('admin.country_groups.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-right mr-1"></i> العودة للمجموعات
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.country_groups.update', $group->id) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالعربية <span class="text-danger">*</span></label>
                                <input type="text" name="name_ar" value="{{ old('name_ar', $group->name_ar) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالإنجليزية <span class="text-danger">*</span></label>
                                <input type="text" name="name_en" value="{{ old('name_en', $group->name_en) }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الرمز البرمجي الفريد (Code) <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code', $group->code) }}" class="form-control text-monospace" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">ترتيب العرض <span class="text-danger">*</span></label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $group->sort_order) }}" class="form-control" min="0" required>
                            </div>
                        </div>

                        <hr class="my-3">

                        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-money mr-1"></i> إعدادات العملة والتسعير</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">عملة التداول في المتجر <span class="text-danger">*</span></label>
                                <select name="currency_id" class="form-control" required>
                                    @foreach($currencies as $curr)
                                        <option value="{{ $curr->id }}" {{ old('currency_id', $group->currency_id) == $curr->id ? 'selected' : '' }}>
                                            {{ $curr->name_ar }} ({{ $curr->code }} - {{ $curr->symbol }}) - سعر الصرف: {{ number_format($curr->exchange_rate_to_egp, 4) }} ج.م
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">عملة رصيد المحفظة المالية (EC)</label>
                                <select name="wallet_currency_id" class="form-control">
                                    <option value="">نفس عملة التداول أعلاه</option>
                                    @foreach($currencies as $curr)
                                        <option value="{{ $curr->id }}" {{ old('wallet_currency_id', $group->wallet_currency_id) == $curr->id ? 'selected' : '' }}>
                                            {{ $curr->name_ar }} ({{ $curr->code }} - {{ $curr->symbol }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">عدد الخانات العشرية <span class="text-danger">*</span></label>
                                <select name="amount_decimal_places" class="form-control" required>
                                    <option value="0" {{ old('amount_decimal_places', $group->amount_decimal_places) == 0 ? 'selected' : '' }}>0 (بدون كسور)</option>
                                    <option value="2" {{ old('amount_decimal_places', $group->amount_decimal_places) == 2 ? 'selected' : '' }}>2 (افتراضي - 0.00)</option>
                                    <option value="3" {{ old('amount_decimal_places', $group->amount_decimal_places) == 3 ? 'selected' : '' }}>3 (دينار كويتي/بحريني - 0.000)</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-3">

                        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-toggle-on mr-1"></i> خيارات التفعيل</h6>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-2">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $group->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="is_active">تفعيل المجموعة في النظام</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="registration_open" name="registration_open" value="1" {{ old('registration_open', $group->registration_open) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="registration_open">فتح تسجيل الأعضاء الجدد</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-shield-alt mr-1"></i> متطلبات تنشيط المستخدمين والتحويلات المالية</h6>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <div class="card border p-3 h-100 bg-light" style="border-radius: 10px;">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="require_voice_recording" name="require_voice_recording" value="1" {{ old('require_voice_recording', $group->require_voice_recording) ? 'checked' : '' }}>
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
                                        <input type="checkbox" class="custom-control-input" id="require_contract_upload" name="require_contract_upload" value="1" {{ old('require_contract_upload', $group->require_contract_upload) ? 'checked' : '' }}>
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
                            <textarea name="description" class="form-control" rows="2">{{ old('description', $group->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="font-weight-bold">ملاحظات الإدارة الداخلية</label>
                            <textarea name="admin_notes" class="form-control" rows="2">{{ old('admin_notes', $group->admin_notes) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm">
                                <i class="fa fa-save mr-1"></i> حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
