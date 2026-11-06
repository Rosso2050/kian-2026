<?php

namespace App;

use App\Entities\Order;
use App\Entities\User;
use Illuminate\Database\Eloquent\Model;

class OrderContract extends Model
{
    protected $fillable=[
        'order_id',
        'print',
        'send',
        'file',
    ];

    public function Order()
    {
        return $this->belongsTo(Order::class,'order_id');
    }
    public function User()
    {
        return $this->hasOneThrough(User::class,Order::class,
            'id',
            'id',
            'order_id',
            'user_id'
        );
    }
}
