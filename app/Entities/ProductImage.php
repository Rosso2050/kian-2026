<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'product_id',
        'variation_id',
        'image_id',
    ];
}
