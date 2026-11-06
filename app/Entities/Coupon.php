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
class Coupon extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'product_id',
        'description',
        'count',
        'status',
        'coupon_condition',
        'coupon_discount',
    ];

    protected $dates = ['deleted_at'];

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }


    public function users()
    {
        return $this->belongsToMany('App\Entities\User', 'user_coupons');
    }



}