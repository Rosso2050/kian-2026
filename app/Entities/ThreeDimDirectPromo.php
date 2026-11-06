<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ThreeDimDirectPromo extends Model
{
    const CALC_DIRECT_COMMISSION = 'direct_commission';
    const CALC_PACKAGE_PRICE = 'package_price';

    protected $table = 'three_dim_direct_promos';

    protected $fillable = [
        'title',
        'bonus_level_1_percent',
        'bonus_level_2_percent',
        'bonus_level_3_percent',
        'bonus_calculation_type',
        'grant_immediately',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'bonus_level_1_percent' => 'float',
        'bonus_level_2_percent' => 'float',
        'bonus_level_3_percent' => 'float',
        'grant_immediately' => 'boolean',
        'status' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function logs()
    {
        return $this->hasMany(ThreeDimDirectPromoLog::class, 'promo_id');
    }

    public function levelPercent($level)
    {
        if ((int) $level === 1) {
            return (float) $this->bonus_level_1_percent;
        }
        if ((int) $level === 2) {
            return (float) $this->bonus_level_2_percent;
        }
        if ((int) $level === 3) {
            return (float) $this->bonus_level_3_percent;
        }

        return 0.0;
    }

    public function isCurrentlyActive($date = null)
    {
        if (!(bool) $this->status) {
            return false;
        }

        $date = $date ? Carbon::parse($date)->startOfDay() : Carbon::today();
        if (!$this->start_date || !$this->end_date) {
            return false;
        }

        return $date->between(
            Carbon::parse($this->start_date)->startOfDay(),
            Carbon::parse($this->end_date)->endOfDay()
        );
    }

    public static function activeForDate($date = null)
    {
        $date = $date ? Carbon::parse($date)->toDateString() : Carbon::today()->toDateString();

        return static::query()
            ->where('status', 1)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->orderByDesc('id')
            ->first();
    }

    public static function calculationTypes()
    {
        return [
            self::CALC_DIRECT_COMMISSION,
            self::CALC_PACKAGE_PRICE,
        ];
    }
}
