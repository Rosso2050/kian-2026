@extends('layouts.system.master')
@section('title', 'إضافة كود خصم جديد')

@section('content')
<div class="row page-titles">
    <div class="col-md-6 align-self-center">
        <h4 class="text-themecolor">
            <i class="fa fa-plus-circle"></i> إضافة كود خصم جديد (Create Promo Code)
        </h4>
    </div>
    <div class="col-md-6 align-self-center text-left">
        <a href="{{ route('admin.promo_codes.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-right"></i> رجوع للقائمة
        </a>
    </div>
</div>

<div class="card">
    @include('layouts.system.alert')
    <div class="card-body">
        <form action="{{ route('admin.promo_codes.store') }}" method="POST" id="promo-code-form">
            @csrf

            {{-- 1. General Info --}}
            <h5 class="text-primary border-bottom pb-2 mb-3">
                <i class="fa fa-info-circle"></i> 1. البيانات الأساسية لكود الخصم
            </h5>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">كود الخصم (Promo Code) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="code" id="code-input" class="form-control text-uppercase font-weight-bold" 
                                   value="{{ old('code') }}" placeholder="مثال: SUMMER2026" required maxlength="50" style="letter-spacing: 1px;">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary" id="btn-generate-code" title="توليد كود تلقائي">
                                    <i class="fa fa-magic"></i> توليد كود
                                </button>
                            </div>
                        </div>
                        <small class="form-text text-muted">سيتم تحويل الكود تلقائياً لحروف إنجليزية كبيرة وبدون مسافات.</small>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">عنوان العرض / الكود <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" 
                               placeholder="مثال: خصم الصيف 20% على الملابس" required maxlength="191">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">المجموعة الإقليمية (Country Group) <span class="text-danger">*</span></label>
                        <select name="country_group_id" id="country_group_id" class="form-control" style="color: #000 !important; font-weight: 600;">
                            <option value="" style="color: #000 !important; font-weight: bold;">🌍 -- متاح لجميع مجموعات الدول (عام) --</option>
                            @foreach($countryGroups as $cg)
                                <option value="{{ $cg->id }}" {{ old('country_group_id') == $cg->id ? 'selected' : '' }} style="color: #000 !important;">
                                    {{ country_group_flag($cg) }} {{ $cg->name_ar }} ({{ $cg->effective_currency_code }})
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">حدد مجموعة إقليمية ليقتصر الكود عليها، أو اتركه عاماً.</small>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">الحالة الأولية</label>
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="status" name="status" value="1" {{ old('status', '1') ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-success" for="status">تفعيل الكود فور الحفظ (نشط)</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="font-weight-bold">شروط وتفاصيل الكود (الوصف) <small class="text-muted">(يظهر في نافذة التفاصيل وصفحة العرض)</small></label>
                        <textarea name="description" class="form-control" rows="3" 
                                  placeholder="اكتب هنا أي شروط أو إرشادات للمستخدم حول كيفية استخدام الكود...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- 2. Discount Details --}}
            <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">
                <i class="fa fa-percent"></i> 2. قيمة وتفاصيل الخصم
            </h5>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">نوع الخصم <span class="text-danger">*</span></label>
                        <select name="discount_type" id="discount_type" class="form-control" required style="color: #000 !important;">
                            <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }} style="color: #000 !important;">نسبة مئوية (%)</option>
                            <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }} style="color: #000 !important;">مبلغ مالي ثابت</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold" id="discount-val-label">قيمة النسبة المئوية (%) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="discount_value" class="form-control font-weight-bold text-success" 
                               value="{{ old('discount_value') }}" placeholder="مثال: 20" required>
                    </div>
                </div>

                <div class="col-md-3" id="max-discount-container">
                    <div class="form-group">
                        <label class="font-weight-bold">الحد الأقصى للخصم <small class="text-muted">(اختياري للنسبة)</small></label>
                        <input type="number" step="0.01" min="0" name="max_discount" class="form-control" 
                               value="{{ old('max_discount') }}" placeholder="مثال: 200 (اتركه فارغاً لبلا حد)">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">الحد الأدنى للطلب <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="min_order_total" class="form-control" 
                               value="{{ old('min_order_total', 0) }}" placeholder="0 = بدون حد أدنى" required>
                        <small class="form-text text-muted">لن يتم قبول الكود إذا كان إجمالي الطلب أقل من هذا المبلغ.</small>
                    </div>
                </div>
            </div>

            {{-- 3. Scope & Payment Methods --}}
            <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">
                <i class="fa fa-tags"></i> 3. نطاق الأقسام وطرق الدفع المسموحة
            </h5>
            <div class="row">
                <div class="col-md-6 border-left">
                    <div class="form-group">
                        <label class="font-weight-bold d-block">نطاق تطبيق الكود على الأقسام: <span class="text-danger">*</span></label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="scope_all" name="category_scope" value="all" class="custom-control-input" 
                                   {{ old('category_scope', 'all') === 'all' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="scope_all">
                                <strong>تطبيق على جميع الأقسام والمنتجات</strong>
                            </label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="scope_specific" name="category_scope" value="specific" class="custom-control-input" 
                                   {{ old('category_scope') === 'specific' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="scope_specific">
                                <strong>تحديد أقسام معينة فقط</strong>
                            </label>
                        </div>
                    </div>

                    <div id="category-picker" class="p-3 bg-light rounded border mt-2" style="{{ old('category_scope') === 'specific' ? '' : 'display:none;' }}">
                        <label class="font-weight-bold">اختر الأقسام المشمولة بالخصم:</label>
                        <div class="row">
                            @foreach($categories as $category)
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" 
                                               class="custom-control-input cat-checkbox" id="cat_{{ $category->id }}"
                                               {{ is_array(old('category_ids')) && in_array($category->id, old('category_ids')) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="cat_{{ $category->id }}">
                                            {{ getDataOfLang($category->name) }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <small class="form-text text-muted">إذا تم اختيار أقسام معينة، سيُرفض الكود إذا لم تكن السلة تحتوي على منتجات من تلك الأقسام.</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="font-weight-bold d-block">طرق الدفع المسموح بها لاستخدام الكود: <span class="text-danger">*</span></label>
                        <div class="p-3 bg-light rounded border">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" name="payment_methods[]" value="all" id="pm_all" class="custom-control-input"
                                       {{ !old('payment_methods') || in_array('all', (array)old('payment_methods')) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold text-success" for="pm_all">
                                    جميع طرق الدفع (بدون قيود)
                                </label>
                            </div>
                            <hr class="my-2">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" name="payment_methods[]" value="ec" id="pm_ec" class="custom-control-input pm-item"
                                       {{ is_array(old('payment_methods')) && in_array('ec', old('payment_methods')) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="pm_ec">رصيد المحفظة الإلكترونية (EC)</label>
                            </div>
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" name="payment_methods[]" value="pc" id="pm_pc" class="custom-control-input pm-item"
                                       {{ is_array(old('payment_methods')) && in_array('pc', old('payment_methods')) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="pm_pc">رصيد المشتريات (PC)</label>
                            </div>
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" name="payment_methods[]" value="fawaterk" id="pm_fawaterk" class="custom-control-input pm-item"
                                       {{ is_array(old('payment_methods')) && in_array('fawaterk', old('payment_methods')) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="pm_fawaterk">الدفع الإلكتروني (فواتيرك / كروت بنكية ومحافظ)</label>
                            </div>
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" name="payment_methods[]" value="coupon" id="pm_coupon" class="custom-control-input pm-item"
                                       {{ is_array(old('payment_methods')) && in_array('coupon', old('payment_methods')) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="pm_coupon">كوبونات المتجر</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. Limits & Dates --}}
            <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">
                <i class="fa fa-calendar"></i> 4. تواريخ الصلاحية وحدود الاستخدام
            </h5>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">تاريخ وساعة البداية</label>
                        <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date') }}">
                        <small class="form-text text-muted">اتركه فارغاً لبدء الصلاحية فوراً.</small>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">تاريخ وساعة الانتهاء (الصلاحية)</label>
                        <input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date') }}">
                        <small class="form-text text-muted">اتركه فارغاً لكود مفتوح بدون انتهاء صلاحية.</small>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">إجمالي عدد مرات الاستخدام المتاحة</label>
                        <input type="number" min="1" name="usage_limit" class="form-control" value="{{ old('usage_limit') }}" placeholder="مثال: 100 (فارغ = غير محدود)">
                        <small class="form-text text-muted">الحد الأقصى لمرات استخدام الكود عبر جميع العملاء.</small>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="font-weight-bold">مرات الاستخدام المسموحة للعضو الواحد</label>
                        <input type="number" min="1" name="usage_limit_per_user" class="form-control" value="{{ old('usage_limit_per_user', 1) }}" required>
                        <small class="form-text text-muted">كم مرة يستطيع نفس العضو استخدام هذا الكود (الافتراضي: 1).</small>
                    </div>
                </div>
            </div>

            {{-- 5. Featured Announcement on Homepage --}}
            <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">
                <i class="fa fa-star text-warning"></i> 5. النشر كإعلان مميز في الصفحة الرئيسية
            </h5>
            <div class="p-3 bg-light rounded border mb-4">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1" 
                                   {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark" for="is_featured" style="font-size: 15px;">
                                <i class="fa fa-bullhorn text-primary"></i> نشر كإعلان مميز بتصميم جذاب في الصفحة الرئيسية
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            سيظهر الكود في شريط عروض وإعلانات مميز في الصفحة الرئيسية للموقع، ويمكن للزائر النقر عليه لمعاينة التفاصيل ونسخ الكود بنقرة واحدة!
                        </small>
                    </div>
                    <div class="col-md-7" id="featured-options" style="{{ old('is_featured') ? '' : 'display:none;' }}">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">نص الشارة الترويجية (Badge Text)</label>
                            <input type="text" name="featured_badge" class="form-control" value="{{ old('featured_badge', 'عرض خاص ومميز') }}" 
                                   placeholder="مثال: عرض حصري لفترة محدودة، أقوى عروض الموسم، خصم الصيف">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit buttons --}}
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-lg px-5">
                    <i class="fa fa-check-circle"></i> حفظ وإنشاء كود الخصم
                </button>
                <a href="{{ route('admin.promo_codes.index') }}" class="btn btn-secondary btn-lg px-4 mr-2">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function () {
        // Toggle discount type label and max discount field
        $('#discount_type').on('change', function () {
            if ($(this).val() === 'percentage') {
                $('#discount-val-label').text('قيمة النسبة المئوية (%) *');
                $('#max-discount-container').show();
            } else {
                $('#discount-val-label').text('قيمة المبلغ الثابت *');
                $('#max-discount-container').hide();
            }
        }).trigger('change');

        // Toggle category picker
        $('input[name="category_scope"]').on('change', function () {
            if ($(this).val() === 'specific') {
                $('#category-picker').slideDown();
            } else {
                $('#category-picker').slideUp();
            }
        });

        // Toggle featured options
        $('#is_featured').on('change', function () {
            if ($(this).is(':checked')) {
                $('#featured-options').slideDown();
            } else {
                $('#featured-options').slideUp();
            }
        });

        // Payment methods: "All" toggling
        $('#pm_all').on('change', function () {
            if ($(this).is(':checked')) {
                $('.pm-item').prop('checked', false);
            }
        });
        $('.pm-item').on('change', function () {
            if ($(this).is(':checked')) {
                $('#pm_all').prop('checked', false);
            }
        });

        // Generate Random Code button
        $('#btn-generate-code').on('click', function () {
            var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            var result = 'PROMO';
            for (var i = 0; i < 5; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            $('#code-input').val(result);
        });
    });
</script>
@endsection
