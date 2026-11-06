<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PaymentMethodSetting extends Model
{
    const SINGLETON_ID = 1;
    const CACHE_KEY = 'payment_method_settings';

    public $timestamps = false;

    protected $table = 'payment_method_settings';

    protected $fillable = [
        'id',
        'ec_enabled',
        'fawaterk_enabled',
        'updated_at',
    ];

    protected $casts = [
        'ec_enabled' => 'boolean',
        'fawaterk_enabled' => 'boolean',
    ];

    public static function current()
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            return static::firstOrCreate(
                ['id' => self::SINGLETON_ID],
                [
                    'ec_enabled' => 1,
                    'fawaterk_enabled' => 1,
                    'updated_at' => now(),
                ]
            );
        });
    }

    public static function clearCache()
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function isEcEnabled()
    {
        return (bool) $this->ec_enabled;
    }

    public function isFawaterkEnabled()
    {
        return (bool) $this->fawaterk_enabled;
    }
}
