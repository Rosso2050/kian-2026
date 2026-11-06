<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class EmployeeNote extends Model
{
    protected $fillable=['user_id','report','day'];
}
