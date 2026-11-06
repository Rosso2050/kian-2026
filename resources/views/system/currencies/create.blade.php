@extends('layouts.system.master')
@section('title', 'إضافة عملة جديدة')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-dark">
                        <i class="fa fa-plus-circle text-success mr-2"></i> إضافة عملة جديدة إلى النظام
                    </h5>
                    <a href="{{ route('admin.currencies.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-right mr-1"></i> العودة للعملات
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.currencies.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">رمز العملة الدولي (ISO 4217) <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code') }}" maxlength="3" class="form-control text-uppercase text-monospace font-weight-bold" placeholder="SAR, AED, KWD, USD" required>
                                <small class="text-muted">3 أحرف كبيرة مطابقة للمعايير الدولية.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الرمز المختصر أو الشعار</label>
                                <input type="text" name="symbol" value="{{ old('symbol') }}" class="form-control" placeholder="ر.س, د.إ, د.ك, $">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالعربية <span class="text-danger">*</span></label>
                                <input type="text" name="name_ar" value="{{ old('name_ar') }}" class="form-control" placeholder="مثال: ريال سعودي" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالإنجليزية <span class="text-danger">*</span></label>
                                <input type="text" name="name_en" value="{{ old('name_en') }}" class="form-control" placeholder="e.g. Saudi Riyal" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">موضع الرمز بالنسبة للرقم <span class="text-danger">*</span></label>
                                <select name="symbol_position" class="form-control" required>
                                    <option value="after" {{ old('symbol_position', 'after') === 'after' ? 'selected' : '' }}>بعد الرقم (100 ر.س)</option>
                                    <option value="before" {{ old('symbol_position') === 'before' ? 'selected' : '' }}>قبل الرقم ($100)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الكسور العشرية <span class="text-danger">*</span></label>
                                <select name="decimal_places" class="form-control" required>
                                    <option value="0" {{ old('decimal_places') == 0 ? 'selected' : '' }}>0 (بدون كسور)</option>
                                    <option value="2" {{ old('decimal_places', 2) == 2 ? 'selected' : '' }}>2 (افتراضي - 0.00)</option>
                                    <option value="3" {{ old('decimal_places') == 3 ? 'selected' : '' }}>3 (دينار كويتي/بحريني - 0.000)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">سعر الصرف المبدئي إلى الجنيه (EGP) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.000001" min="0.000001" name="exchange_rate_to_egp" value="{{ old('exchange_rate_to_egp') }}" class="form-control font-weight-bold text-success" placeholder="كم جنيه = 1 وحدة من هذه العملة؟" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold">EGP</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">ترتيب العرض <span class="text-danger">*</span></label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', 10) }}" class="form-control" min="0" required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="is_active">تفعيل العملة في النظام</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold shadow-sm">
                                <i class="fa fa-save mr-1"></i> حفظ العملة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
