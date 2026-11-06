<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    const TYPE_BANK = 'bank';
    const TYPE_EWALLET = 'ewallet';
    const TYPE_CASH = 'cash';

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'title',
        'type',
        'account_number',
        'current_status',
        'notes',
    ];

    public static function types()
    {
        return [
            self::TYPE_BANK,
            self::TYPE_EWALLET,
            self::TYPE_CASH,
        ];
    }

    public static function statuses()
    {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_INACTIVE,
        ];
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id');
    }

    public function reconciliations()
    {
        return $this->hasMany(WalletReconciliation::class, 'wallet_id');
    }

    public function getTypeLabelAttribute()
    {
        return __('lang.wm_type_' . $this->type);
    }

    public function getStatusLabelAttribute()
    {
        return __('lang.wm_status_' . $this->current_status);
    }

    public function scopeActive($query)
    {
        return $query->where('current_status', self::STATUS_ACTIVE);
    }

    public function scopeOfType($query, $type)
    {
        if ($type) {
            return $query->where('type', $type);
        }

        return $query;
    }
}
