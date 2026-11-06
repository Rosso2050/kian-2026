<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{




    public $translatedAttributes = ['name'];

    public $timestamps = false;

    protected $fillable = [
        'name',
        'slug',
        'status',
        'order'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1)
            ->orderBy('order');
    }

    public function coupons()
    {
        return $this->hasManyThrough(
            'App\Entities\UserCoupon',
            'App\Entities\Coupon'
        );
    }

    public function products()
    {
        return $this->hasMany('App\Entities\Product');
    }

    public function deliveredCoupons()
    {
        return $this->hasMany(
            'App\Entities\UserCouponsHistory'
        );
    }

    public function orders()
    {
        return $this->hasMany('App\Entities\OrderItem');
    }

    public function categories()
    {
        return $this->belongsToMany(
            Category::class,
            'products',
            'shop_id',
            'product_cat'
        )->groupBy('products.product_cat')
            ->where('products.hide', 0);
    }
}

class ShopTranslation extends Model
{

    public $timestamps = false;
    protected $fillable = ['name'];

}