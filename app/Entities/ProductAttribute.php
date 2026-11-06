<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:02 AM
 */

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductAttribute extends Model
{
    use SoftDeletes;

    protected $fillable = ['product_id','variation_id', 'name', 'value'];

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }

    public function variation()
    {
        return $this->belongsTo('App\Entities\ProductVariation', 'variation_id');
    }


}