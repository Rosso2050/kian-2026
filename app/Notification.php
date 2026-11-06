<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table='notifications';
    protected $fillable=['user_id','message','seen'];
}
