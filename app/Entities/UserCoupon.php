<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 2:27 AM
 */
class UserCoupon extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'status',
        'coupon_id',
        'order_id',
        'user_card_id'
    ];


    public function user()
    {
        return $this->belongsTo('App\Entities\User');
    }

    public function coupon()
    {
        return $this->belongsTo('App\Entities\Coupon')->withTrashed();
    }

    public function history()
    {
        return $this->hasMany('App\Entities\UserCouponsHistory');
    }

    public function order()
    {
        return $this->belongsTo('App\Entities\Order');

    }

    public function scopeUsed($query)
    {
        return $query->whereIn('status', [1, 2]);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 2);
    }


}