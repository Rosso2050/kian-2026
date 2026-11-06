<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 2:27 AM
 */
class PasswordReset extends Model
{

    protected $fillable = [
        'token',
        'email'
    ];


    public function user()
    {
        return $this->belongsTo('App\Entities\User', 'email', 'email');
    }

}