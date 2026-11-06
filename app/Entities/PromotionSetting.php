<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class PromotionSetting extends Model
{
    const SINGLETON_ID = 1;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'promo_expired_at',
        'updated_at',
    ];

    protected $dates = [
        'promo_expired_at',
        'updated_at',
    ];

    public static function current()
    {
        return static::firstOrCreate(
            ['id' => self::SINGLETON_ID],
            [
                'promo_expired_at' => null,
                'updated_at' => now(),
            ]
        );
    }
}
