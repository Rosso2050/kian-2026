<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    const TYPE_IN = 'IN';
    const TYPE_OUT = 'OUT';

    protected $fillable = [
        'wallet_id',
        'transaction_type',
        'amount',
        'transaction_date',
        'notes',
        'created_by',
        'is_adjustment',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'is_adjustment' => 'boolean',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isIn()
    {
        return $this->transaction_type === self::TYPE_IN;
    }

    public function isOut()
    {
        return $this->transaction_type === self::TYPE_OUT;
    }
}
