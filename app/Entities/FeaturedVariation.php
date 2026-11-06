<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:20 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeaturedVariation extends Model
{
    protected $fillable = [
        'product_id',
        'variation_id',
    ];
    public $timestamps = false;
}