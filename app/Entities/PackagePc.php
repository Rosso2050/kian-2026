<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class PackagePc extends Model
{
    protected $fillable = [
        'package_id',
        'category_id',
        'pc_amount'
    ];

    public function Category()
    {
            return $this->belongsTo(Category::class,'category_id');
    }
}
