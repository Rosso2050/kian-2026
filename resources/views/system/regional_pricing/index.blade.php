@extends('layouts.system.master')
@section('title', 'التسعير الإقليمي للمنتجات والباقات')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="card border-0 shadow-sm rounded-lg mb-4">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="mb-1 font-weight-bold text-dark">
                    <i class="fa fa-tags text-primary mr-2"></i> التسعير الإقليمي للمنتجات والباقات
                </h5>
                <p class="text-muted small mb-0">
                    إدارة أسعار المنتجات ونقاط BV وإتاحتها بشكل مخصص ومستقل لكل مجموعة دول.
                </p>
            </div>
            <div class="mt-2 mt-md-0 d-flex align-items-center flex-wrap">
                <button type="button" class="btn btn-outline-primary mr-2" data-toggle="modal" data-target="#batchSyncModal">
                    <i class="fa fa-clone mr-1"></i> تهيئة واستنساخ الأسعار آلياً
                </button>
                <a href="{{ route('admin.country_groups.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-globe mr-1"></i> إدارة المجموعات
                </a>
            </div>
        </div>

        {{-- Filter & Group Selector Bar --}}
        <div class="card-body bg-light border-top border-bottom py-3">
            <form method="GET" action="{{ route('admin.regional_pricing.index') }}" class="row align-items-end">
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-dark mb-1">المجموعة الإقليمية النشطة:</label>
                    <select name="group_id" class="form-control font-weight-bold" onchange="this.form.submit()" style="color: #000000 !important; background-color: #ffffff !important; font-weight: 700; border: 1.5px solid #cbd5e1;">
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" {{ $selectedGroup && $selectedGroup->id == $g->id ? 'selected' : '' }} style="color: #000000 !important; background-color: #ffffff !important; font-weight: 700;">
                                {{ $g->name_ar }} ({{ $g->effective_currency_code }})
                                @if($g->is_default) [الافتراضية] @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-dark mb-1">القسم / التصنيف:</label>
                    <select name="cat_id" class="form-control font-weight-bold" onchange="this.form.submit()" style="color: #000000 !important; background-color: #ffffff !important; font-weight: 700; border: 1.5px solid #cbd5e1;">
                        <option value="" style="color: #000000 !important; background-color: #ffffff !important; font-weight: 700;">-- جميع الأقسام والتصنيفات --</option>
                        @foreach($categories as $cat)
                            @php
                                $catName = getDataOfLang($cat->name) ?: ($cat->name_ar ?? $cat->name_en ?? ('قسم ' . $cat->id));
                                $isPkg = ($cat->id == 8);
                            @endphp
                            <option value="{{ $cat->id }}" {{ $selectedCatId !== null && $selectedCatId !== '' && $selectedCatId == $cat->id ? 'selected' : '' }} style="color: #000000 !important; background-color: #ffffff !important; font-weight: 700;">
                                {{ $catName }} {{ $isPkg ? '★ (الباقات)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="small font-weight-bold text-dark mb-1">بحث بالاسم أو الكود:</label>
                    <div class="input-group">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="اسم المنتج، الباقة أو الكود..." style="color: #000000 !important; background-color: #ffffff !important; font-weight: 600; border: 1.5px solid #cbd5e1;">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-2 text-md-left">
                    @if(request('search') || (request('cat_id') !== null && request('cat_id') !== ''))
                        <a href="{{ route('admin.regional_pricing.index', ['group_id' => $selectedGroup->id]) }}" class="btn btn-sm btn-link text-danger font-weight-bold">
                            <i class="fa fa-times mr-1"></i> إلغاء الفلتر
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Group Info Banner --}}
        @if($selectedGroup)
        <div class="px-4 py-2 bg-white d-flex align-items-center justify-content-between border-bottom text-muted small">
            <div>
                <strong>المجموعة الحالية:</strong> <span class="badge badge-info">{{ $selectedGroup->name_ar }}</span>
                | <strong>عملة التداول:</strong> <code>{{ $selectedGroup->effective_currency_code }}</code>
                | <strong>عملة المحفظة:</strong> <code>{{ $selectedGroup->effective_wallet_currency_code }}</code>
                | <strong>عدد الدول التابعة:</strong> {{ $selectedGroup->countries()->count() }}
            </div>
            <div>
                إجمالي المنتجات المعروضة: <strong>{{ $products->total() }}</strong>
            </div>
        </div>
        @endif

        {{-- Products Table --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 70px;">الصورة</th>
                            <th>المنتج / الكود</th>
                            <th>القسم</th>
                            <th class="text-center">السعر الأساسي (مصر)</th>
                            <th class="text-center bg-light">
                                السعر في {{ $selectedGroup->name_ar }}
                                <br><small class="text-muted">({{ $selectedGroup->effective_currency_code }})</small>
                            </th>
                            <th class="text-center">نقاط BV</th>
                            <th class="text-center">كاش باك مخصص</th>
                            <th class="text-center">الظهور بالمجموعة</th>
                            <th class="text-center">قابل للشراء</th>
                            <th class="text-center" style="width: 100px;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            @php
                                $gp = $product->groupPricings->first();
                                $hasCustomPricing = $gp !== null;
                                $price = $hasCustomPricing ? $gp->price : $product->product_price;
                                $bv = $hasCustomPricing ? $gp->product_bv : $product->product_bv;
                                $isVisible = $hasCustomPricing ? (bool)$gp->is_visible : true;
                                $isPurchasable = $hasCustomPricing ? (bool)$gp->is_purchasable : true;
                                $cashback = $hasCustomPricing ? $gp->direct_commission_amount : $product->product_cash_back;
                            @endphp
                            <tr>
                                <td>
                                    @if($product->product_photo)
                                        <img src="{{ asset('uploads/' . $product->product_photo) }}" alt="" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light border text-center text-muted" style="width: 50px; height: 50px; line-height: 50px;">
                                            <i class="fa fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $rawName = $product->product_name;
                                        $decoded = is_string($rawName) ? json_decode($rawName, true) : (is_array($rawName) ? $rawName : null);
                                        $arName = is_array($decoded) ? ($decoded['ar'] ?? '') : '';
                                        $enName = is_array($decoded) ? ($decoded['en'] ?? '') : '';
                                        $primaryName = getDataOfLang($rawName) ?: ($arName ?: ($enName ?: $rawName));
                                        $secondaryName = (app()->getLocale() == 'ar') ? ($enName && $enName !== $primaryName ? $enName : '') : ($arName && $arName !== $primaryName ? $arName : '');
                                        $isPkg = ($product->product_cat == 8);
                                    @endphp
                                    <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                        <span class="font-weight-bold text-dark" style="font-size: 14.5px;">
                                            {{ $primaryName }}
                                        </span>
                                        @if($isPkg)
                                            <span class="badge badge-warning text-dark font-weight-bold px-2 py-1" style="font-size: 11px; border: 1px solid #d97706;">
                                                <i class="fa fa-gem mr-1"></i> باقة معتمدة
                                            </span>
                                        @endif
                                    </div>
                                    @if(!empty($secondaryName))
                                        <small class="text-muted d-block font-weight-bold" style="font-size: 12px; opacity: 0.85;">{{ $secondaryName }}</small>
                                    @endif
                                    <small class="text-monospace text-muted d-block mt-1" style="font-size: 11px;">
                                        <i class="fa fa-barcode mr-1"></i> {{ $product->product_code }}
                                    </small>
                                </td>
                                <td>
                                    @php
                                        $catObj = $product->category;
                                        $catLabel = $catObj ? (getDataOfLang($catObj->name) ?: ($catObj->name_ar ?? 'قسم ' . $catObj->id)) : ($isPkg ? 'الباقات' : 'عام');
                                    @endphp
                                    <span class="badge {{ $isPkg ? 'badge-warning text-dark font-weight-bold' : 'badge-light text-dark border' }}" style="font-size: 12px; padding: 5px 9px;">
                                        {{ $catLabel }}
                                    </span>
                                </td>
                                <td class="text-center text-muted">
                                    {{ number_format($product->product_price, 2) }} ج.م
                                    <br><small>{{ number_format($product->product_bv, 2) }} BV</small>
                                </td>
                                <td class="text-center font-weight-bold bg-light">
                                    @if($hasCustomPricing)
                                        <span class="text-primary font-weight-bold" style="font-size: 1.1rem;">
                                            {{ number_format($price, 2) }} {{ $selectedGroup->effective_currency_code }}
                                        </span>
                                    @else
                                        <span class="text-warning small" title="يستخدم السعر الافتراضي العام">
                                            <i class="fa fa-exclamation-circle mr-1"></i> {{ number_format($price, 2) }} {{ $selectedGroup->effective_currency_code }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-secondary px-2 py-1">{{ number_format($bv, 2) }} BV</span>
                                </td>
                                <td class="text-center">
                                    @if($cashback > 0)
                                        <span class="badge badge-success px-2 py-1">
                                            {{ number_format($cashback, 2) }} {{ $selectedGroup->effective_wallet_currency_code }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.regional_pricing.toggle_visibility', [$product->id, $selectedGroup->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none" title="انقر لتغيير حالة الظهور">
                                            @if($isVisible)
                                                <span class="badge badge-success px-2 py-1"><i class="fa fa-eye mr-1"></i> ظاهر</span>
                                            @else
                                                <span class="badge badge-danger px-2 py-1"><i class="fa fa-eye-slash mr-1"></i> مخفي</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    @if($isPurchasable)
                                        <span class="badge badge-light text-success border border-success"><i class="fa fa-check"></i> نعم</span>
                                    @else
                                        <span class="badge badge-light text-danger border border-danger"><i class="fa fa-times"></i> لا</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.regional_pricing.edit', [$product->id, $selectedGroup->id]) }}" class="btn btn-sm btn-outline-primary" title="تعديل السعر الإقليمي">
                                        <i class="fa fa-pencil"></i> تعديل
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fa fa-inbox fa-3x mb-3 text-secondary d-block"></i>
                                    لا توجد منتجات مطابقة للبحث أو القسم المختار.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Batch Sync Modal --}}
<div class="modal fade" id="batchSyncModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.regional_pricing.batch_sync') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fa fa-clone text-primary mr-1"></i> تهيئة واستنساخ الأسعار آلياً
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">
                        يقوم هذا الإجراء باستنساخ جميع المنتجات النشطة من السوق الأساسي (مصر) إلى المجموعة الإقليمية المختارة.
                        إذا كانت عملة المجموعة مختلفة عن الجنيه المصري ولديها سعر صرف، فسيتم احتساب السعر تلقائياً وفقاً لسعر الصرف مع الحفاظ على نقاط BV موحدة.
                    </p>
                    <div class="form-group">
                        <label class="font-weight-bold">اختر المجموعة المستهدفة للتهيئة <span class="text-danger">*</span></label>
                        <select name="target_group_id" class="form-control" required>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}" {{ $selectedGroup && $selectedGroup->id == $g->id ? 'selected' : '' }}>
                                    {{ $g->name_ar }} (عملة: {{ $g->effective_currency_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-warning small mb-0">
                        <i class="fa fa-exclamation-triangle mr-1"></i>
                        المنتجات التي تم تخصيص أسعار لها يدوياً مسبقاً لن يتم استبدال أسعارها إلا إذا كانت غير مسجلة.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">
                        <i class="fa fa-check mr-1"></i> بدء عملية الاستنساخ والتهيئة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
