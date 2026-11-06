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
class UserCouponsHistory extends Model
{
//    use SoftDeletes;
    protected $connection = 'mysql_new';

    protected $fillable = [
        'action',
        'user_id',
        'shop_id',
        'user_coupon_id',
        'notes'
    ];

    protected $table = 'user_coupons_history';


    public function user()
    {
        return $this->belongsTo('App\Entities\User');
    }

    public function userCoupon()
    {
        return $this->belongsTo('App\Entities\UserCoupon');
    }

    public function shop()
    {
        return $this->belongsTo('App\Entities\Shop');
    }

}