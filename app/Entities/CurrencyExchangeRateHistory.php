<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * CurrencyExchangeRateHistory Model
 *
 * Stores historical exchange rates so past financial operations
 * can always reference the rate that was in effect.
 */
class CurrencyExchangeRateHistory extends Model
{
    protected $table = 'currency_exchange_rate_history';

    protected $fillable = [
        'currency_id',
        'currency_code',
        'exchange_rate_to_egp',
        'effective_from',
        'effective_to',
        'updated_by',
        'notes',
    ];

    protected $casts = [
        'exchange_rate_to_egp' => 'float',
        'effective_from'       => 'datetime',
        'effective_to'         => 'datetime',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}
