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

class ProductVariationStock extends Model
{

    protected $table = 'product_stock';

    protected $fillable = [
'product_id',
'variation_id',
'stock_in',
'stock_out',
];
public $timestamps;
    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
}