<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use App\OrderContract;
use App\Traits\Order\hasAttributes;
use App\Traits\Order\hasTotals;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use hasTotals, hasAttributes;

    public $timestamps = false;

    protected $fillable = [
        'public_id',
        'status',
        'type',
        'address',
        'country_id',
        'city_id',
        'mobile',
        'other_person_name',
        'other_person_mobile',
        'suit_hours',
        'buyer_country_group_id',
        'order_currency_code',
        'commission_plan_id',
        'exchange_rate_to_egp',
        'order_total',
        'order_total_egp',
        'promo_code_id',
        'promo_code',
        'discount_amount',
    ];

    protected $dates = ['timestamp'];

    protected $types = [
        0 => 'Admin Order',
        1 => 'Shop Purchase',
        2 => 'Shop Purchase (Modified)',
        3 => 'Retail Purchase'
    ];

    protected $paymentMethods = [
        3 => 'E-money',
        14 => 'E-money',
        12 => 'Purchase Credit'
    ];

    public function user()
    {
        return $this->belongsTo('App\Entities\User');
    }

    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'buyer_country_group_id');
    }

    public function commissionPlan()
    {
        return $this->belongsTo(CommissionPlan::class, 'commission_plan_id');
    }
    public function medical_card()
    {
        return $this->hasMany(UserMedicalCard::class,'order_id');
    }
    public function course()
    {
        return $this->hasMany(UserCourse::class,'order_id');
    }

    public function items()
    {
        return $this->hasMany('App\Entities\OrderItem', 'order_id');
    }

    public function user_autopay()
    {
        return $this->belongsTo('App\Entities\UserAutopay', 'user_autopay_id');
    }

    public function cards()
    {
        return $this->hasMany('App\Entities\UserCard', 'order_id');
    }

    public function transactionFrom()
    {
        return $this->hasMany(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [11]);
    }

    public function transactionTo()
    {
        return $this->hasOne(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [3, 12, 14]);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [3, 12, 14]);
    }

    public function statuses()
    {
        return $this->hasMany(OrderStatus::class);
    }

    public function contract()
    {
        return $this->hasOne(OrderContract::class,'order_id');
    }
    public function currentStatus()
    {
        return $this->hasOne(OrderStatus::class)
            ->latest('timestamp');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'gov');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
    public function products()
    {
        return $this->belongsToMany(
            'App\Entities\Product',
            'order_items',
            'order_id',
            'product_id'
        );
    }

    public function promoCode()
    {
        return $this->belongsTo(\App\Entities\PromoCode::class, 'promo_code_id')->withTrashed();
    }

    public function promoUsage()
    {
        return $this->hasOne(\App\Entities\PromoCodeUsage::class, 'order_id');
    }
}