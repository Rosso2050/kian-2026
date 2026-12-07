<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class PromoCodeUsage extends Model
{
    protected $table = 'promo_code_usages';

    protected $fillable = [
        'promo_code_id',
        'country_group_id',
        'order_id',
        'user_id',
        'code',
        'order_total_before',
        'discount_amount',
        'order_total_after',
        'payment_method',
    ];

    protected $casts = [
        'country_group_id' => 'integer',
        'order_total_before' => 'float',
        'discount_amount' => 'float',
        'order_total_after' => 'float',
    ];

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id')->withTrashed();
    }

    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getPaymentMethodLabelAttribute()
    {
        $names = [
            'ec' => 'رصيد المحفظة (EC)',
            'pc' => 'رصيد المشتريات (PC)',
            'fawaterk' => 'الدفع الإلكتروني (فواتيرك)',
            'coupon' => 'كوبونات المتجر',
        ];

        return $names[$this->payment_method] ?? ($this->payment_method ?: 'غير محدد');
    }
}
