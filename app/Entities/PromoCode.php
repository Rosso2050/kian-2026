<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use SoftDeletes;

    protected $table = 'promo_codes';

    protected $fillable = [
        'code',
        'title',
        'description',
        'country_group_id',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_order_total',
        'start_date',
        'end_date',
        'usage_limit',
        'usage_limit_per_user',
        'times_used',
        'payment_methods',
        'category_scope',
        'category_ids',
        'is_featured',
        'featured_badge',
        'featured_image',
        'status',
        'created_by',
    ];

    protected $casts = [
        'country_group_id' => 'integer',
        'payment_methods' => 'array',
        'category_ids' => 'array',
        'is_featured' => 'boolean',
        'status' => 'boolean',
        'discount_value' => 'float',
        'max_discount' => 'float',
        'min_order_total' => 'float',
        'usage_limit' => 'integer',
        'usage_limit_per_user' => 'integer',
        'times_used' => 'integer',
    ];

    protected $dates = [
        'start_date',
        'end_date',
        'deleted_at',
    ];

    public function usages()
    {
        return $this->hasMany(PromoCodeUsage::class, 'promo_code_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeFeatured($query)
    {
        $now = Carbon::now();
        return $query->where('status', 1)
            ->where('is_featured', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            });
    }

    public function scopeForCountryGroup($query, $countryGroupId)
    {
        return $query->where(function ($q) use ($countryGroupId) {
            $q->whereNull('country_group_id')
              ->orWhere('country_group_id', (int)$countryGroupId);
        });
    }

    public function isExpired()
    {
        return $this->end_date && Carbon::now()->gt($this->end_date);
    }

    public function hasStarted()
    {
        return !$this->start_date || Carbon::now()->gte($this->start_date);
    }

    public function isMaxUsagesReached()
    {
        return !is_null($this->usage_limit) && $this->times_used >= $this->usage_limit;
    }

    public function getCurrencyCodeAttribute()
    {
        if ($this->countryGroup) {
            return $this->countryGroup->effective_currency_code ?: 'EGP';
        }
        return function_exists('current_currency_code') ? current_currency_code() : 'EGP';
    }

    public function getCountryGroupNameAttribute()
    {
        if ($this->countryGroup) {
            return $this->countryGroup->name_ar ?: $this->countryGroup->code;
        }
        return 'جميع مجموعات الدول (عام)';
    }

    public function getFormattedDiscountAttribute()
    {
        $currency = $this->currency_code;
        if ($this->discount_type === 'percentage') {
            $text = rtrim(rtrim(number_format($this->discount_value, 2), '0'), '.') . '%';
            if ($this->max_discount > 0) {
                $text .= ' (بحد أقصى ' . number_format($this->max_discount, 0) . ' ' . $currency . ')';
            }
            return $text;
        }

        return number_format($this->discount_value, 2) . ' ' . $currency;
    }

    public function getPaymentMethodLabelsAttribute()
    {
        $methods = $this->payment_methods;
        if (empty($methods) || in_array('all', $methods)) {
            return [__('lang.all_payment_methods') ?: 'جميع طرق الدفع'];
        }

        $names = [
            'ec' => 'رصيد المحفظة (EC)',
            'pc' => 'رصيد المشتريات (PC)',
            'fawaterk' => 'الدفع الإلكتروني (فواتيرك)',
            'coupon' => 'كوبونات المتجر',
        ];

        $labels = [];
        foreach ($methods as $m) {
            $labels[] = $names[$m] ?? $m;
        }

        return $labels;
    }

    public function getCategoryNamesAttribute()
    {
        if ($this->category_scope !== 'specific' || empty($this->category_ids)) {
            return [__('lang.all_categories') ?: 'جميع الأقسام'];
        }

        $cats = Category::whereIn('id', (array)$this->category_ids)->get();
        if ($cats->isEmpty()) {
            return [__('lang.all_categories') ?: 'جميع الأقسام'];
        }

        return $cats->map(function ($c) {
            return getDataOfLang($c->name);
        })->toArray();
    }

    public function getShareableTextAttribute()
    {
        $currency = $this->currency_code;
        $lines = [];
        $lines[] = '🎉 كود الخصم: ' . $this->code;
        if (!empty($this->title)) {
            $lines[] = '📌 عنوان العرض: ' . $this->title;
        }
        $lines[] = '💰 قيمة الخصم: ' . $this->formatted_discount;

        if ($this->country_group_id && $this->countryGroup) {
            $lines[] = '🌍 النطاق الإقليمي: مخصص لـ ' . $this->countryGroup->name_ar;
        } else {
            $lines[] = '🌍 النطاق الإقليمي: متاح لجميع مجموعات الدول';
        }

        if ($this->min_order_total > 0) {
            $lines[] = '🛒 الحد الأدنى للطلب: ' . number_format($this->min_order_total, 2) . ' ' . $currency;
        } else {
            $lines[] = '🛒 الحد الأدنى للطلب: بدون حد أدنى';
        }

        if ($this->category_scope === 'specific') {
            $lines[] = '📂 الأقسام المشمولة: ' . implode('، ', $this->category_names);
        } else {
            $lines[] = '📂 الأقسام المشمولة: جميع أقسام المتجر';
        }

        $lines[] = '💳 طرق الدفع المتاحة: ' . implode('، ', $this->payment_method_labels);

        if ($this->start_date && $this->end_date) {
            $lines[] = '⏳ فترة الصلاحية: من ' . $this->start_date->format('Y-m-d') . ' إلى ' . $this->end_date->format('Y-m-d');
        } elseif ($this->end_date) {
            $lines[] = '⏳ ينتهي في: ' . $this->end_date->format('Y-m-d H:i');
        } elseif ($this->start_date) {
            $lines[] = '⏳ يبدأ من: ' . $this->start_date->format('Y-m-d');
        } else {
            $lines[] = '⏳ فترة الصلاحية: مفتوح الصلاحية';
        }

        if (!is_null($this->usage_limit)) {
            $remaining = max(0, $this->usage_limit - $this->times_used);
            $lines[] = '🔄 عدد مرات الاستخدام المتبقية: ' . $remaining . ' من أصل ' . $this->usage_limit;
        } else {
            $lines[] = '🔄 عدد مرات الاستخدام: غير محدود';
        }

        if (!is_null($this->usage_limit_per_user)) {
            $lines[] = '👤 حد الاستخدام لكل عميل: ' . $this->usage_limit_per_user . ' مرة';
        }

        if (!empty($this->description)) {
            $lines[] = '📝 تفاصيل إضافية: ' . trim(strip_tags($this->description));
        }

        try {
            $lines[] = '🔗 رابط العرض المباشر: ' . url('/promo/' . $this->code);
        } catch (\Throwable $e) {
            // fallback
        }

        return implode("\n", $lines);
    }

    public function getShareableDataAttribute()
    {
        $currency = $this->currency_code;
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'badge' => $this->featured_badge ?: 'عرض خاص ومميز',
            'discount' => $this->formatted_discount,
            'country_group' => $this->country_group_name,
            'country_group_id' => $this->country_group_id,
            'currency' => $currency,
            'min_order' => $this->min_order_total > 0 ? number_format($this->min_order_total, 2) . ' ' . $currency : 'بدون حد أدنى للطلب',
            'categories' => $this->category_scope === 'specific' ? implode('، ', $this->category_names) : 'جميع أقسام المتجر',
            'categories_list' => $this->category_scope === 'specific' ? $this->category_names : ['جميع أقسام المتجر'],
            'payment_methods' => implode('، ', $this->payment_method_labels),
            'payment_methods_list' => $this->payment_method_labels,
            'validity' => ($this->start_date && $this->end_date)
                ? 'من ' . $this->start_date->format('Y-m-d') . ' إلى ' . $this->end_date->format('Y-m-d')
                : ($this->end_date ? 'ساري حتى: ' . $this->end_date->format('Y-m-d H:i') : 'مفتوح الصلاحية بدون تاريخ انتهاء'),
            'usage' => !is_null($this->usage_limit)
                ? (max(0, $this->usage_limit - $this->times_used) . ' متبقي من أصل ' . $this->usage_limit)
                : 'استخدام غير محدود',
            'user_limit' => !is_null($this->usage_limit_per_user) ? ($this->usage_limit_per_user . ' مرة لكل عميل') : 'غير محدود',
            'description' => $this->description ? trim(strip_tags($this->description)) : '',
            'url' => url('/promo/' . $this->code),
            'full_text' => $this->shareable_text,
        ];
    }
}
