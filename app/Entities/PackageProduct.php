<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class PackageProduct extends Model
{
    protected $fillable = [
        'package_id',
        'product_id',
        'product_amount',
    ];
}
