<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * CommissionPlan Model
 *
 * Defines the direct commission, binary compensation parameters,
 * and annual fees for a specific country group.
 */
class CommissionPlan extends Model
{
    protected $table = 'commission_plans';

    protected $fillable = [
        'country_group_id',
        'name',
        'description',
        'version_tag',
        'status', // draft | active | archived
        'effective_from',
        'effective_to',
        // Direct commission
        'direct_commission_type', // 'fixed_amount' | 'percentage'
        'direct_commission_fixed_amount',
        'direct_commission_percent',
        'honour_product_cashback_override',
        // Binary commission
        'bv_per_check',
        'binary_default_check_amount',
        'binary_new_member_check_amount',
        'binary_new_member_months',
        'binary_station_2_condition',
        'binary_station_2_check_amount',
        'binary_station_3_condition',
        'binary_station_3_check_amount',
        'binary_station_4_condition',
        'binary_station_4_check_amount',
        'binary_station_5_condition',
        'binary_station_5_check_amount',
        // Annual renewal
        'annual_renewal_fee_per_node',
        // Audit
        'created_by',
        'approved_by',
        'approved_at',
        'change_notes',
    ];

    protected $casts = [
        'effective_from' => 'datetime',
        'effective_to' => 'datetime',
        'approved_at' => 'datetime',
        'direct_commission_fixed_amount' => 'float',
        'direct_commission_percent' => 'float',
        'honour_product_cashback_override' => 'boolean',
        'bv_per_check' => 'integer',
        'binary_default_check_amount' => 'float',
        'binary_new_member_check_amount' => 'float',
        'binary_new_member_months' => 'integer',
        'binary_station_2_condition' => 'float',
        'binary_station_2_check_amount' => 'float',
        'binary_station_3_condition' => 'float',
        'binary_station_3_check_amount' => 'float',
        'binary_station_4_condition' => 'float',
        'binary_station_4_check_amount' => 'float',
        'binary_station_5_condition' => 'float',
        'binary_station_5_check_amount' => 'float',
        'annual_renewal_fee_per_node' => 'float',
    ];

    /**
     * Group this plan belongs to.
     */
    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    /**
     * Scope: Only active plans.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Calculate direct commission for an item.
     *
     * @param float $price Selling price in group currency
     * @param float|null $cashbackOverride Optional product cashback override
     * @param int $quantity Quantity purchased
     * @return float Calculated direct commission in plan's currency
     */
    public function calculateDirectCommission(float $price, ?float $cashbackOverride = null, int $quantity = 1): float
    {
        if ($this->direct_commission_type === 'fixed_amount') {
            return (float) ($this->direct_commission_fixed_amount * $quantity);
        }

        // Percentage-based calculation (matches legacy Egyptian formula)
        if ($this->honour_product_cashback_override && $cashbackOverride !== null && $cashbackOverride > 0) {
            return (float) floor($cashbackOverride * $quantity);
        }

        $rate = $this->direct_commission_percent > 0 ? $this->direct_commission_percent : 0.5;
        return (float) floor($price * $quantity * $rate);
    }

    /**
     * Get binary check amount for a user.
     * Takes into account member age (new member bonus) and stations if applicable.
     *
     * @param User|null $user
     * @return float Check amount in group's wallet currency
     */
    public function getBinaryCheckAmount(?User $user = null): float
    {
        if ($user && $user->timestamp) {
            $userCreated = Carbon::parse($user->timestamp);
            $monthsOld = $userCreated->diffInMonths(Carbon::now());
            if ($monthsOld < ($this->binary_new_member_months ?: 2)) {
                return (float) $this->binary_new_member_check_amount;
            }
        }

        return (float) $this->binary_default_check_amount;
    }
}
