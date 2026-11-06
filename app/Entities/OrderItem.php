<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'variation_id',
        'quantity',
        'price',
        'bv',
        'pc',
        'product_id',
        'shop_id',
        'currency_code',
        'price_egp',
        'group_pricing_id',
        'bv_earned',
    ];

    public function order()
    {
        return $this->belongsTo('App\Entities\Order');
    }

    public function shop()
    {
        return $this->belongsTo('App\Entities\Shop');
    }

    public function variation()
    {
        return $this->belongsTo('App\Entities\ProductVariation');
    }

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }

    public function groupPricing()
    {
        return $this->belongsTo(ProductGroupPricing::class, 'group_pricing_id');
    }


}