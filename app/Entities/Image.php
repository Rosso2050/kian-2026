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

class Image extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'url',
        'gallery_id'
    ];


    public function products()
    {
        return $this->belongsToMany('App\Entities\Product', 'product_images');
    }

    public function variations()
    {
        return $this->belongsToMany(
            'App\Entities\ProductVariation',
            'product_images',
            'image_id',
            'variation_id'
        );
    }

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

}