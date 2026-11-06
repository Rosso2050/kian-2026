<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class WalletReconciliation extends Model
{
    protected $fillable = [
        'wallet_id',
        'system_balance',
        'actual_balance',
        'difference',
        'adjustment_transaction_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'system_balance' => 'float',
        'actual_balance' => 'float',
        'difference' => 'float',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function adjustmentTransaction()
    {
        return $this->belongsTo(WalletTransaction::class, 'adjustment_transaction_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
