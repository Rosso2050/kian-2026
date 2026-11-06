<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserAlert extends Model
{
    protected $fillable=['user_id','note','created_by'];
}
