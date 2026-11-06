<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * UserCountryGroupHistory Model
 *
 * Full audit trail tracking user transfers between country groups.
 */
class UserCountryGroupHistory extends Model
{
    protected $table = 'user_country_group_history';

    protected $fillable = [
        'user_id',
        'old_country_group_id',
        'old_country_group_code',
        'old_wallet_currency_code',
        'new_country_group_id',
        'new_country_group_code',
        'new_wallet_currency_code',
        'effective_from',
        'changed_by',
        'reason',
        'change_source', // admin | system_migration | registration
    ];

    protected $casts = [
        'effective_from' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function oldCountryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'old_country_group_id');
    }

    public function newCountryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'new_country_group_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
