<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class MobileVerification extends Model
{
    protected $fillable = [
        'mobile',
        'code',
        'verified'
    ];
}
