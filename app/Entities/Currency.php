<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * Currency Model
 *
 * Exchange rate direction (DOCUMENTED TO PREVENT REVERSAL):
 *   exchange_rate_to_egp = how many EGP = 1 unit of this currency
 *   egp_amount = foreign_amount * exchange_rate_to_egp
 *   foreign_amount = egp_amount / exchange_rate_to_egp
 *
 * For EGP itself: exchange_rate_to_egp = 1.000000
 */
class Currency extends Model
{
    protected $table = 'currencies';

    protected $fillable = [
        'code',
        'name_ar',
        'name_en',
        'symbol',
        'symbol_position',
        'decimal_places',
        'thousands_separator',
        'decimal_separator',
        'exchange_rate_to_egp',
        'rate_updated_at',
        'rate_updated_by',
        'rate_staleness_warning_hours',
        'is_active',
        'rounding_policy',
    ];

    protected $casts = [
        'exchange_rate_to_egp' => 'float',
        'decimal_places'       => 'integer',
        'is_active'            => 'boolean',
        'rate_updated_at'      => 'datetime',
    ];

    // ─── Relations ──────────────────────────────────────────────────

    public function countryGroups()
    {
        return $this->hasMany(CountryGroup::class, 'currency_id');
    }

    public function rateHistory()
    {
        return $this->hasMany(CurrencyExchangeRateHistory::class, 'currency_id');
    }

    // ─── Scopes ─────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ─── Helpers ────────────────────────────────────────────────────

    /**
     * Convert a foreign amount to EGP.
     * egp_amount = foreign_amount × exchange_rate_to_egp
     */
    public function toEgp(float $amount): float
    {
        return $amount * (float) $this->exchange_rate_to_egp;
    }

    /**
     * Convert EGP to this currency.
     * foreign_amount = egp_amount ÷ exchange_rate_to_egp
     */
    public function fromEgp(float $egpAmount): float
    {
        $rate = (float) $this->exchange_rate_to_egp;
        if ($rate <= 0) {
            return 0.0;
        }
        return $egpAmount / $rate;
    }

    /**
     * Format an amount according to this currency's display settings.
     */
    public function format(float $amount): string
    {
        $formatted = number_format($amount, $this->decimal_places, $this->decimal_separator, $this->thousands_separator);
        $symbol = $this->symbol ?? $this->code;

        return $this->symbol_position === 'before'
            ? $symbol . ' ' . $formatted
            : $formatted . ' ' . $symbol;
    }

    /**
     * Round an amount according to this currency's decimal places and rounding policy.
     */
    public function roundAmount(float $amount): float
    {
        $places = (int) $this->decimal_places;
        switch ($this->rounding_policy) {
            case 'floor':
                return floor($amount * (10 ** $places)) / (10 ** $places);
            case 'ceil':
                return ceil($amount * (10 ** $places)) / (10 ** $places);
            default: // 'standard'
                return round($amount, $places);
        }
    }

    /**
     * Is the exchange rate stale (older than staleness warning threshold)?
     */
    public function isRateStale(): bool
    {
        if (!$this->rate_updated_at) {
            return true;
        }
        $threshold = $this->rate_staleness_warning_hours ?? 24;
        return $this->rate_updated_at->diffInHours(now()) >= $threshold;
    }

    /**
     * Get EGP currency instance.
     */
    public static function egp(): self
    {
        return static::where('code', 'EGP')->first()
            ?? (object) [
                'code'                 => 'EGP',
                'exchange_rate_to_egp' => 1.0,
                'decimal_places'       => 2,
                'symbol'               => 'ج.م',
                'symbol_position'      => 'after',
            ];
    }
}
