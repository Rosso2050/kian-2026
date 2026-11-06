<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'node_id',
        'product_id',
        'amount',
        'refund_type',
        'refund_date'
    ];

    protected $dates = ['refund_date'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function node()
    {
        return $this->belongsTo(UserNode::class, 'node_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
