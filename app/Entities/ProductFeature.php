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

class ProductFeature extends Model
{
    public $timestamps = false;

    protected $table = 'featured_products';

    protected $fillable = ['image_id'];

    protected $dates = ['timestamp'];

    public function image()
    {
        return $this->belongsTo('App\Entities\Image');
    }

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }
}