<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserMedicalCard extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'fullname',
        'photo',
        'status',
        'created_by',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class,'order_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
