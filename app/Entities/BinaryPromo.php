<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class BinaryPromo extends Model
{
    protected $table = 'binary_promos';

    protected $fillable = [
        'default_check_amount',
        'station_2_condition',
        'station_2_check_amount',
        'station_3_condition',
        'station_3_check_amount',
        'station_4_condition',
        'station_4_check_amount',
        'station_5_condition',
        'station_5_check_amount',
    ];

    /**
     * Single configuration row (id = 1).
     */
    public static function settings(): self
    {
        $row = static::query()->find(1);
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'default_check_amount' => 0,
            'station_2_condition' => 0,
            'station_2_check_amount' => 0,
            'station_3_condition' => 0,
            'station_3_check_amount' => 0,
            'station_4_condition' => 0,
            'station_4_check_amount' => 0,
            'station_5_condition' => 0,
            'station_5_check_amount' => 0,
        ]);
    }
}
