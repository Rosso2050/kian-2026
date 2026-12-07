<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * CountryGroup Model
 *
 * Represents a market zone / geographic cluster with unified currency,
 * product pricing, and commission plan.
 */
class CountryGroup extends Model
{
    protected $table = 'country_groups';

    protected $fillable = [
        'name_ar',
        'name_en',
        'description',
        'code',
        'currency_id',
        'currency_code',
        'wallet_currency_id',
        'wallet_currency_code',
        'is_active',
        'registration_open',
        'require_voice_recording',
        'require_contract_upload',
        'amount_decimal_places',
        'sort_order',
        'admin_notes',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'registration_open' => 'boolean',
        'require_voice_recording' => 'boolean',
        'require_contract_upload' => 'boolean',
        'amount_decimal_places' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Check if voice recording is required for user activation & fund transfer.
     */
    public function requiresVoiceRecording(): bool
    {
        return (bool) $this->require_voice_recording;
    }

    /**
     * Check if contract upload is required for user activation & fund transfer.
     */
    public function requiresContractUpload(): bool
    {
        return (bool) $this->require_contract_upload;
    }

    /**
     * Trading currency for this group.
     */
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    /**
     * Wallet currency for member balances in this group.
     * Falls back to trading currency if not explicitly set.
     */
    public function walletCurrency()
    {
        return $this->belongsTo(Currency::class, 'wallet_currency_id');
    }

    /**
     * Countries assigned to this group.
     */
    public function countries()
    {
        return $this->hasMany(Country::class, 'country_group_id')->orderBy('sort_order', 'asc');
    }

    /**
     * Active commission plans for this group.
     */
    public function commissionPlans()
    {
        return $this->hasMany(CommissionPlan::class, 'country_group_id');
    }

    /**
     * Currently active commission plan.
     */
    public function activeCommissionPlan()
    {
        return $this->hasOne(CommissionPlan::class, 'country_group_id')
            ->where('status', 'active')
            ->latest('effective_from');
    }

    /**
     * Product pricing entries for this group.
     */
    public function productPricings()
    {
        return $this->hasMany(ProductGroupPricing::class, 'country_group_id');
    }

    /**
     * Users belonging to this group.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'country_group_id');
    }

    /**
     * Get effective trading currency code.
     */
    public function getEffectiveCurrencyCodeAttribute(): string
    {
        return $this->currency_code ?: 'EGP';
    }

    /**
     * Get effective wallet currency code.
     */
    public function getEffectiveWalletCurrencyCodeAttribute(): string
    {
        return $this->wallet_currency_code ?: ($this->currency_code ?: 'EGP');
    }

    /**
     * Get display name based on locale.
     */
    public function getDisplayNameAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $this->name_ar ?: ($this->name_en ?: $this->code);
    }

    /**
     * Scope: Only active groups.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Groups where registration is open.
     */
    public function scopeRegistrationOpen($query)
    {
        return $query->where('is_active', true)->where('registration_open', true);
    }
}
