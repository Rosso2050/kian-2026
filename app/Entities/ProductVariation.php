<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:02 AM
 */

namespace App\Entities;

use App\Traits\hasStock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariation extends Model
{
    use SoftDeletes, hasStock;
    protected $fillable = [
        'product_id',
        'description'
    ];

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class, 'variation_id');
    }

    public function items()
    {
        return $this->hasMany(ProductAttribute::class, 'variation_id');
    }

    public function images()
    {
        return $this->belongsToMany('App\Entities\Image', 'product_images', 'variation_id')->orderBy('id','asc');
    }

    public function featured()
    {
        return $this->hasOne('App\Entities\FeaturedVariation', 'variation_id');
    }


    public function orderItems()
    {
        return $this->hasMany('App\Entities\OrderItem', 'variation_id');
    }

    public function stock()
    {
        return $this->hasMany('App\Entities\ProductVariationStock', 'variation_id')
            ->orderBy('id', 'desc');
    }

}