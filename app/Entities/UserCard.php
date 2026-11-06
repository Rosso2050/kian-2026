<?php

namespace App\Entities;

use App\Traits\hasCoupons;
use App\Traits\UserCard\Expires;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 2:27 AM
 */
class UserCard extends Model
{
    use SoftDeletes, hasCoupons, Expires;

    protected $fillable = [
        'status',
        'product_id',
        'order_id',
        'expiry_date'
    ];

    protected $statuses = [
        0 => 'inactive',
        1 => 'active',
        2 => 'expired'
    ];

    protected $dates = [
        'expiry_date'
    ];


    public function user()
    {
        return $this->belongsTo('App\Entities\User');
    }

    public function card()
    {
        return $this->belongsTo('App\Entities\Product');
    }

    public function order()
    {
        return $this->belongsTo('App\Entities\Order');
    }

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }

    public function coupons()
    {
        return $this->hasMany('App\Entities\UserCoupon');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function getOrderItem()
    {
        return $this->orderItems
            ->filter(function ($item) {
                return $item->product_id == $this->product_id;
            })
            ->first();
    }

    public function pcCredit()
    {
        return $this->belongsToMany(Transaction::class, 'orders', 'affecting');
    }

    public function expiredPc()
    {
        return $this->hasMany(Transaction::class, 'affecting')->where('type', 20);
    }
    public function releasedPc()
    {
        return $this->hasMany(Transaction::class, 'affecting')->where('type', 11);
    }

}