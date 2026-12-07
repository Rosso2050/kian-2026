<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table = 'countries';

    public $timestamps = false;

    protected $fillable = [
        'name_ar',
        'name_en',
        'name_fr',
        'code',
        'iso2',
        'iso3',
        'country_group_id',
        'is_market_active',
        'registration_open',
        'is_system_default',
        'local_currency_id',
        'timezone',
        'phone_prefix',
        'sort_order',
    ];

    protected $casts = [
        'is_market_active' => 'boolean',
        'registration_open' => 'boolean',
        'is_system_default' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function cities()
    {
        return $this->hasMany(City::class, 'country_id');
    }

    public function states()
    {
        return $this->hasMany(State::class, 'country_id');
    }

    public function governorates()
    {
        return $this->hasMany(State::class, 'country_id');
    }

    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    public function localCurrency()
    {
        return $this->belongsTo(Currency::class, 'local_currency_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'country_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'country_id');
    }

    public function getDisplayNameAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $this->name_ar ?: ($this->name_en ?: ($this->code ?: ''));
    }

    public function scopeMarketActive($query)
    {
        return $query->where('is_market_active', true);
    }

    public function scopeRegistrationOpen($query)
    {
        return $query->where('is_market_active', true)->where('registration_open', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_system_default', true);
    }
}
