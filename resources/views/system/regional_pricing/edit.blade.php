@extends('layouts.system.master')
@section('title', 'تعديل السعر الإقليمي: ' . getDataOfLang($product->product_name))

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="fa fa-pencil text-primary mr-2"></i> تعديل التسعير الإقليمي للمنتج
                        </h5>
                        <div class="mt-1">
                            <span class="badge badge-info p-1 mr-1">
                                <i class="fa fa-globe mr-1"></i> المجموعة: {{ $group->name_ar }}
                            </span>
                            <span class="badge badge-light border p-1">
                                <i class="fa fa-money mr-1"></i> عملة التسعير: {{ $group->effective_currency_code }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('admin.regional_pricing.index', ['group_id' => $group->id]) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-right mr-1"></i> العودة لقائمة الأسعار
                    </a>
                </div>

                <div class="card-body p-4">
                    {{-- Product Baseline Info Card --}}
                    <div class="card bg-light border-0 rounded-lg p-3 mb-4">
                        <div class="d-flex align-items-center">
                            @if($product->product_photo)
                                <img src="{{ asset('uploads/' . $product->product_photo) }}" alt="" class="img-thumbnail mr-3" style="width: 70px; height: 70px; object-fit: cover;">
                            @else
                                <div class="bg-white border text-center text-muted mr-3" style="width: 70px; height: 70px; line-height: 70px;">
                                    <i class="fa fa-image fa-2x"></i>
                                </div>
                            @endif
                            @php
                                $rawName = $product->product_name;
                                $decoded = is_string($rawName) ? json_decode($rawName, true) : (is_array($rawName) ? $rawName : null);
                                $arName = is_array($decoded) ? ($decoded['ar'] ?? '') : '';
                                $enName = is_array($decoded) ? ($decoded['en'] ?? '') : '';
                                $primaryName = getDataOfLang($rawName) ?: ($arName ?: ($enName ?: $rawName));
                                $secondaryName = (app()->getLocale() == 'ar') ? ($enName && $enName !== $primaryName ? $enName : '') : ($arName && $arName !== $primaryName ? $arName : '');
                                $isPkg = ($product->product_cat == 8);
                                $catObj = $product->category;
                                $catLabel = $catObj ? (getDataOfLang($catObj->name) ?: ($catObj->name_ar ?? 'قسم ' . $catObj->id)) : ($isPkg ? 'الباقات' : 'عام');
                            @endphp
                            <div>
                                <h5 class="font-weight-bold text-dark mb-1">
                                    {{ $primaryName }}
                                    @if(!empty($secondaryName)) <small class="text-muted font-weight-normal">({{ $secondaryName }})</small> @endif
                                    @if($isPkg)
                                        <span class="badge badge-warning text-dark font-weight-bold mr-2"><i class="fa fa-gem"></i> باقة معتمدة</span>
                                    @endif
                                </h5>
                                <div class="text-muted small">
                                    <span>الكود: <code class="text-dark">{{ $product->product_code }}</code></span> |
                                    <span>القسم: <span class="badge {{ $isPkg ? 'badge-warning text-dark font-weight-bold' : 'badge-light border' }}">{{ $catLabel }}</span></span> |
                                    <span>السعر الأساسي بمصر: <strong>{{ number_format($product->product_price, 2) }} ج.م</strong></span> |
                                    <span>نقاط BV الأساسية: <strong>{{ number_format($product->product_bv, 2) }} BV</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.regional_pricing.update', [$product->id, $group->id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Section 1: Price and BV --}}
                        <h6 class="font-weight-bold text-primary mb-3">
                            <i class="fa fa-money mr-1"></i> السعر ونقاط الشبكة للمجموعة الإقليمية
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">
                                    سعر البيع الفعلي <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="price"
                                        value="{{ old('price', optional($pricing)->price ?? $product->product_price) }}"
                                        class="form-control font-weight-bold" style="font-size: 1.15rem;" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold bg-primary text-white">
                                            {{ $group->effective_currency_code }}
                                        </span>
                                    </div>
                                </div>
                                <small class="text-muted">السعر الذي سيظهر للمشتري في دول هذه المجموعة ويدفعه عند الشراء.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">
                                    نقاط التوازن الثنائي (BV) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="product_bv"
                                        value="{{ old('product_bv', optional($pricing)->product_bv ?? $product->product_bv) }}"
                                        class="form-control font-weight-bold" style="font-size: 1.15rem;" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold bg-success text-white">
                                            BV
                                        </span>
                                    </div>
                                </div>
                                <small class="text-muted">النقاط التي تُضاف للشبكة الثنائية (المبدأ المالي: 1 BV = 1 BV عالمياً).</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold">السعر الأساسي المرجعي (قبل الخصم إن وجد)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="basic_price"
                                        value="{{ old('basic_price', optional($pricing)->basic_price ?? $product->basic_price) }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text">{{ $group->effective_currency_code }}</span>
                                    </div>
                                </div>
                                <small class="text-muted">سعر اختياري للشطب عليه وعرض خصم في المتجر.</small>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold">السعر المخفض (Sale Price)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="price_discounted"
                                        value="{{ old('price_discounted', optional($pricing)->price_discounted ?? $product->price_discounted) }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text">{{ $group->effective_currency_code }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold">نقاط المستهلك (PC)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="product_pc"
                                        value="{{ old('product_pc', optional($pricing)->product_pc ?? $product->product_pc) }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text">PC</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- Section 2: Direct Commission Cashback Override --}}
                        <h6 class="font-weight-bold text-success mb-3">
                            <i class="fa fa-handshake-o mr-1"></i> العمولة المباشرة / الكاش باك المخصص للمنتج
                        </h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="font-weight-bold">مبلغ الكاش باك المباشر للمُحيل (Direct Commission Override)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="direct_commission_amount"
                                        value="{{ old('direct_commission_amount', optional($pricing)->direct_commission_amount) }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold">{{ $group->effective_wallet_currency_code }}</span>
                                    </div>
                                </div>
                                <small class="text-muted">
                                    اتركه فارغاً أو 0 لتطبيق النسبة أو المبلغ المعرّف في خطة عمولات المجموعة تلقائياً.
                                </small>
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- Section 3: Availability & Controls --}}
                        <h6 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-eye mr-1"></i> التوفر والظهور في متجر المجموعة
                        </h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="is_visible" name="is_visible" value="1"
                                        {{ old('is_visible', optional($pricing)->is_visible ?? true) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold text-dark" for="is_visible">
                                        ظهور المنتج في المتجر لدول هذه المجموعة (Is Visible)
                                    </label>
                                </div>
                                <small class="text-muted d-block mr-4">
                                    إذا تم إلغاء التحديد، لن يظهر هذا المنتج لزوار وأعضاء دول هذه المجموعة في قائمة المنتجات.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="is_purchasable" name="is_purchasable" value="1"
                                        {{ old('is_purchasable', optional($pricing)->is_purchasable ?? true) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold text-dark" for="is_purchasable">
                                        متاح للشراء والإضافة للسلة (Is Purchasable)
                                    </label>
                                </div>
                                <small class="text-muted d-block mr-4">
                                    إذا تم إلغاء التحديد، يظهر المنتج دون إمكانية إضافته لسلة التسوق من دول هذه المجموعة.
                                </small>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-2">
                                <label class="font-weight-bold">تاريخ بدء سريان السعر (اختياري)</label>
                                <input type="date" name="price_valid_from" value="{{ old('price_valid_from', optional($pricing)->price_valid_from ? optional($pricing)->price_valid_from->format('Y-m-d') : '') }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="font-weight-bold">تاريخ انتهاء سريان السعر (اختياري)</label>
                                <input type="date" name="price_valid_to" value="{{ old('price_valid_to', optional($pricing)->price_valid_to ? optional($pricing)->price_valid_to->format('Y-m-d') : '') }}" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.regional_pricing.index', ['group_id' => $group->id]) }}" class="btn btn-secondary">
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary px-5 py-2 font-weight-bold shadow-sm">
                                <i class="fa fa-save mr-1"></i> حفظ السعر الإقليمي
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
