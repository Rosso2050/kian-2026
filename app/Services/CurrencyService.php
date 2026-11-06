<?php

namespace App\Services;

use App\Entities\Currency;
use App\Entities\CurrencyExchangeRateHistory;
use App\Entities\CountryGroupAdminLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * CurrencyService
 *
 * Handles currency conversion, exchange rate management with audit logging,
 * and monetary formatting across all system modules.
 *
 * Mathematical Convention (Documented):
 *   exchange_rate_to_egp = how many EGP equals 1 unit of this currency.
 *   E.g., USD rate = 50.00  => 1 USD = 50 EGP
 *         AED rate = 13.60  => 1 AED = 13.60 EGP
 *         EGP rate = 1.00   => 1 EGP = 1 EGP (base)
 *
 *   amount_in_egp = amount_in_foreign * exchange_rate_to_egp
 *   amount_in_foreign = amount_in_egp / exchange_rate_to_egp
 */
class CurrencyService
{
    const CACHE_TTL_SECONDS = 3600; // 1 hour
    const CACHE_KEY_ALL = 'kian_currencies_all';
    const CACHE_KEY_ACTIVE = 'kian_currencies_active';

    /**
     * Get all currencies (cached).
     */
    public function getAllCurrencies()
    {
        return Cache::remember(self::CACHE_KEY_ALL, self::CACHE_TTL_SECONDS, function () {
            return Currency::orderBy('id', 'asc')->get();
        });
    }

    /**
     * Get all active currencies (cached).
     */
    public function getActiveCurrencies()
    {
        return Cache::remember(self::CACHE_KEY_ACTIVE, self::CACHE_TTL_SECONDS, function () {
            return Currency::where('is_active', true)->orderBy('id', 'asc')->get();
        });
    }

    /**
     * Get the base reference currency (EGP).
     */
    public function getBaseCurrency(): ?Currency
    {
        return $this->findByCode('EGP') ?: Currency::where('is_base', true)->first();
    }

    /**
     * Find a currency by ISO code (case-insensitive).
     */
    public function findByCode(string $code): ?Currency
    {
        $code = strtoupper(trim($code));
        return $this->getAllCurrencies()->firstWhere('code', $code)
            ?: Currency::where('code', $code)->first();
    }

    /**
     * Find a currency by ID.
     */
    public function findById(int $id): ?Currency
    {
        return $this->getAllCurrencies()->firstWhere('id', $id)
            ?: Currency::find($id);
    }

    /**
     * Convert an amount from foreign currency to EGP base.
     */
    public function convertToEgp(float $amount, string $fromCurrencyCode): float
    {
        $fromCode = strtoupper(trim($fromCurrencyCode));
        if ($fromCode === 'EGP') {
            return round($amount, 4);
        }

        $currency = $this->findByCode($fromCode);
        if (!$currency || (float)$currency->exchange_rate_to_egp <= 0) {
            return round($amount, 4);
        }

        return round($amount * (float)$currency->exchange_rate_to_egp, 4);
    }

    /**
     * Convert an amount from EGP base to target currency.
     */
    public function convertFromEgp(float $egpAmount, string $toCurrencyCode): float
    {
        $toCode = strtoupper(trim($toCurrencyCode));
        if ($toCode === 'EGP') {
            return round($egpAmount, 4);
        }

        $currency = $this->findByCode($toCode);
        if (!$currency || (float)$currency->exchange_rate_to_egp <= 0) {
            return round($egpAmount, 4);
        }

        return round($egpAmount / (float)$currency->exchange_rate_to_egp, 4);
    }

    /**
     * Convert an amount between any two currencies via EGP base.
     */
    public function convert(float $amount, string $fromCode, string $toCode): float
    {
        $fromCode = strtoupper(trim($fromCode));
        $toCode = strtoupper(trim($toCode));

        if ($fromCode === $toCode) {
            return round($amount, 4);
        }

        $egpAmount = $this->convertToEgp($amount, $fromCode);
        return $this->convertFromEgp($egpAmount, $toCode);
    }

    /**
     * Update exchange rate for a currency, with audit logging and history.
     */
    public function updateExchangeRate($currency, float $newRate, ?string $reason = null, ?int $adminId = null): Currency
    {
        if (is_numeric($currency)) {
            $currency = Currency::findOrFail((int)$currency);
        }

        if ($newRate <= 0) {
            throw new InvalidArgumentException('Exchange rate must be greater than zero.');
        }

        $oldRate = (float)$currency->exchange_rate_to_egp;

        DB::transaction(function () use ($currency, $newRate, $oldRate, $reason, $adminId) {
            // Update currency
            $currency->exchange_rate_to_egp = $newRate;
            $currency->save();

            // Record history
            CurrencyExchangeRateHistory::create([
                'currency_id' => $currency->id,
                'currency_code' => $currency->code,
                'rate_to_egp' => $newRate,
                'recorded_by' => $adminId ?: (auth()->check() ? auth()->id() : null),
                'notes' => $reason,
                'effective_from' => now(),
            ]);

            // Audit log
            CountryGroupAdminLog::logAction(
                'currency',
                $currency->id,
                'rate_updated',
                ['exchange_rate_to_egp' => $oldRate],
                ['exchange_rate_to_egp' => $newRate],
                $reason ?: "Rate updated from {$oldRate} to {$newRate} EGP"
            );
        });

        $this->clearCache();
        return $currency->fresh();
    }

    /**
     * Format money with currency symbol or code.
     */
    public function format(float $amount, string $currencyCode = 'EGP', ?int $decimals = null): string
    {
        $currency = $this->findByCode($currencyCode);
        $decimalPlaces = $decimals !== null ? $decimals : ($currency ? $currency->decimal_places : 2);
        $formattedNumber = number_format($amount, $decimalPlaces, '.', ',');

        $symbol = $currency ? ($currency->symbol ?: $currency->code) : $currencyCode;
        return $formattedNumber . ' ' . $symbol;
    }

    /**
     * Clear currency cache.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ALL);
        Cache::forget(self::CACHE_KEY_ACTIVE);
    }
}
