@extends('layouts.system.master')
@section('title', 'تعديل عملة: ' . $currency->name_ar)

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-edit text-primary mr-2"></i> تعديل بيانات العملة: {{ $currency->name_ar }} ({{ $currency->code }})
                        </h5>
                        @if($currency->is_base)
                            <span class="badge badge-primary">العملة الأساسية للنظام</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.currencies.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-right mr-1"></i> العودة للعملات
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.currencies.update', $currency->id) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالعربية <span class="text-danger">*</span></label>
                                <input type="text" name="name_ar" value="{{ old('name_ar', $currency->name_ar) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الاسم بالإنجليزية <span class="text-danger">*</span></label>
                                <input type="text" name="name_en" value="{{ old('name_en', $currency->name_en) }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الرمز المختصر أو الشعار</label>
                                <input type="text" name="symbol" value="{{ old('symbol', $currency->symbol) }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">موضع الرمز بالنسبة للرقم <span class="text-danger">*</span></label>
                                <select name="symbol_position" class="form-control" required>
                                    <option value="after" {{ old('symbol_position', $currency->symbol_position) === 'after' ? 'selected' : '' }}>بعد الرقم (100 ر.س)</option>
                                    <option value="before" {{ old('symbol_position', $currency->symbol_position) === 'before' ? 'selected' : '' }}>قبل الرقم ($100)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">الكسور العشرية <span class="text-danger">*</span></label>
                                <select name="decimal_places" class="form-control" required>
                                    <option value="0" {{ old('decimal_places', $currency->decimal_places) == 0 ? 'selected' : '' }}>0 (بدون كسور)</option>
                                    <option value="2" {{ old('decimal_places', $currency->decimal_places) == 2 ? 'selected' : '' }}>2 (افتراضي - 0.00)</option>
                                    <option value="3" {{ old('decimal_places', $currency->decimal_places) == 3 ? 'selected' : '' }}>3 (دينار كويتي/بحريني - 0.000)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">ترتيب العرض <span class="text-danger">*</span></label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $currency->sort_order) }}" class="form-control" min="0" required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $currency->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="is_active">تفعيل العملة في النظام</label>
                            </div>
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
