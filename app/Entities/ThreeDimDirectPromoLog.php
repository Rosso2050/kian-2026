<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class ThreeDimDirectPromoLog extends Model
{
    protected $table = 'three_dim_direct_promo_logs';

    protected $fillable = [
        'promo_id',
        'order_id',
        'buyer_id',
        'receiver_id',
        'bonus_level',
        'bonus_percent',
        'calculation_base',
        'calculation_type',
        'bonus_amount',
        'wallet_type',
        'affecting',
        'transaction_id',
        'executed_at',
    ];

    protected $casts = [
        'bonus_percent' => 'float',
        'calculation_base' => 'float',
        'bonus_amount' => 'float',
        'executed_at' => 'datetime',
    ];

    public function promo()
    {
        return $this->belongsTo(ThreeDimDirectPromo::class, 'promo_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
