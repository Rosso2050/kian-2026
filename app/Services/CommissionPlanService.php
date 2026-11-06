<?php

namespace App\Services;

use App\Entities\CommissionPlan;
use App\Entities\CountryGroup;
use App\Entities\CountryGroupAdminLog;
use App\Entities\ProductGroupPricing;
use App\Entities\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * CommissionPlanService
 *
 * Implements business rules for Direct and Binary Commissions
 * respecting the beneficiary's CountryGroup and CommissionPlan.
 *
 * GOVERNING DECISIONS:
 *   1. Direct Commission:
 *      Determined by the BENEFICIARY's group commission plan.
 *      Beneficiary receives commission in THEIR group wallet currency.
 *      Buyer's country and currency do NOT affect beneficiary's credited amount or currency.
 *
 *   2. Binary Points (BV):
 *      BV points are unified across all countries (1 BV = 1 BV everywhere).
 *
 *   3. Binary Check Amount:
 *      Check value is determined by the BENEFICIARY's group commission plan
 *      in their group wallet currency.
 *
 *   4. Wallet Currency:
 *      EC wallet is denominated in the member's country group currency.
 */
class CommissionPlanService
{
    protected $countryGroupService;
    protected $currencyService;

    public function __construct(CountryGroupService $countryGroupService, CurrencyService $currencyService)
    {
        $this->countryGroupService = $countryGroupService;
        $this->currencyService = $currencyService;
    }

    /**
     * Get the active CommissionPlan for a CountryGroup.
     */
    public function getActivePlanForGroup($group = null): ?CommissionPlan
    {
        $groupModel = $this->countryGroupService->findGroupById(
            $group instanceof CountryGroup ? $group->id : ($group ? (int)$group : 0)
        );

        if (!$groupModel) {
            $groupModel = $this->countryGroupService->getDefaultGroup();
        }

        if (!$groupModel) {
            return null;
        }

        return CommissionPlan::where('country_group_id', $groupModel->id)
            ->where('status', 'active')
            ->latest('effective_from')
            ->first();
    }

    /**
     * Get the active CommissionPlan for a user (based on their country group).
     */
    public function getActivePlanForUser(?User $user): ?CommissionPlan
    {
        $group = $this->countryGroupService->getUserCountryGroup($user);
        return $this->getActivePlanForGroup($group);
    }

    /**
     * Calculate direct commission for a beneficiary user when a purchase is made.
     *
     * @param User $beneficiary The member receiving the commission (sponsor/referrer)
     * @param float $itemPrice The purchase price (in buyer's currency or item's currency)
     * @param float|null $cashbackOverride Optional product cashback override
     * @param int $quantity Quantity purchased
     * @param ProductGroupPricing|null $pricing Optional pricing row used for product
     * @return array [amount, currency_code, plan_id, amount_egp, exchange_rate_to_egp]
     */
    public function calculateDirectCommission(
        User $beneficiary,
        float $itemPrice,
        ?float $cashbackOverride = null,
        int $quantity = 1,
        ?ProductGroupPricing $pricing = null
    ): array {
        $plan = $this->getActivePlanForUser($beneficiary);
        $group = $this->countryGroupService->getUserCountryGroup($beneficiary);
        $currencyCode = $group ? $group->effective_wallet_currency_code : 'EGP';

        $rateToEgp = 1.0;
        $currency = $this->currencyService->findByCode($currencyCode);
        if ($currency && (float)$currency->exchange_rate_to_egp > 0) {
            $rateToEgp = (float)$currency->exchange_rate_to_egp;
        }

        // Check if there is an explicit product-level DC override for the beneficiary's group
        if ($pricing && $pricing->direct_commission_amount !== null && $pricing->direct_commission_amount > 0) {
            $amount = (float) ($pricing->direct_commission_amount * $quantity);
            return [
                'amount' => $amount,
                'currency_code' => $currencyCode,
                'plan_id' => $plan ? $plan->id : null,
                'amount_egp' => round($amount * $rateToEgp, 4),
                'exchange_rate_to_egp' => $rateToEgp,
                'calculation_method' => 'product_override',
            ];
        }

        // If no plan is found, fall back to legacy Egyptian behavior (50% or product_cashback)
        if (!$plan) {
            $base = ($cashbackOverride !== null && $cashbackOverride > 0) ? $cashbackOverride : $itemPrice;
            $amount = ($cashbackOverride !== null && $cashbackOverride > 0)
                ? (float) floor($cashbackOverride * $quantity)
                : (float) floor($base * $quantity * 0.5);

            return [
                'amount' => $amount,
                'currency_code' => $currencyCode,
                'plan_id' => null,
                'amount_egp' => round($amount * $rateToEgp, 4),
                'exchange_rate_to_egp' => $rateToEgp,
                'calculation_method' => 'legacy_fallback',
            ];
        }

        // Use plan calculation
        $amount = $plan->calculateDirectCommission($itemPrice, $cashbackOverride, $quantity);

        return [
            'amount' => $amount,
            'currency_code' => $currencyCode,
            'plan_id' => $plan->id,
            'amount_egp' => round($amount * $rateToEgp, 4),
            'exchange_rate_to_egp' => $rateToEgp,
            'calculation_method' => $plan->direct_commission_type,
        ];
    }

    /**
     * Get binary check amount for a user based on their group plan and station/age.
     *
     * @param User $user
     * @return array [amount, currency_code, plan_id, bv_per_check, amount_egp, exchange_rate_to_egp]
     */
    public function getBinaryCheckDetails(User $user): array
    {
        $plan = $this->getActivePlanForUser($user);
        $group = $this->countryGroupService->getUserCountryGroup($user);
        $currencyCode = $group ? $group->effective_wallet_currency_code : 'EGP';

        $rateToEgp = 1.0;
        $currency = $this->currencyService->findByCode($currencyCode);
        if ($currency && (float)$currency->exchange_rate_to_egp > 0) {
            $rateToEgp = (float)$currency->exchange_rate_to_egp;
        }

        $bvPerCheck = $plan ? $plan->bv_per_check : 10;
        $amount = $plan ? $plan->getBinaryCheckAmount($user) : 300.0;

        $isNewMember = false;
        $newMemberUntil = null;
        if ($user && ($user->timestamp || $user->created_at) && $plan) {
            $userCreated = \Carbon\Carbon::parse($user->timestamp ?: $user->created_at);
            $monthsLimit = $plan->binary_new_member_months ?: 2;
            $newMemberUntilDate = (clone $userCreated)->addMonths($monthsLimit);
            if (\Carbon\Carbon::now()->lt($newMemberUntilDate)) {
                $isNewMember = true;
                $newMemberUntil = $newMemberUntilDate->toDateString();
            }
        }

        return [
            'amount' => (float)$amount,
            'check_amount' => (float)$amount,
            'default_check_amount' => $plan ? (float)$plan->binary_default_check_amount : 200.0,
            'new_member_check_amount' => $plan ? (float)$plan->binary_new_member_check_amount : 300.0,
            'is_new_member' => $isNewMember,
            'new_member_until' => $newMemberUntil,
            'currency_code' => $currencyCode,
            'plan_id' => $plan ? $plan->id : null,
            'bv_per_check' => $bvPerCheck,
            'amount_egp' => round($amount * $rateToEgp, 4),
            'exchange_rate_to_egp' => $rateToEgp,
        ];
    }

    /**
     * Get annual renewal fee per active node for a user.
     */
    public function getAnnualRenewalFee(User $user): float
    {
        $plan = $this->getActivePlanForUser($user);
        if ($plan && $plan->annual_renewal_fee_per_node > 0) {
            return (float) $plan->annual_renewal_fee_per_node;
        }
        return 500.0; // Default 500 EGP
    }

    /**
     * Create a new commission plan.
     */
    public function createPlan(int $groupId, array $data, ?int $adminId = null): CommissionPlan
    {
        $data['country_group_id'] = $groupId;
        $data['created_by'] = $adminId ?: (auth()->check() ? auth()->id() : null);

        $plan = CommissionPlan::create($data);

        CountryGroupAdminLog::logAction(
            'commission_plan',
            $plan->id,
            'created',
            null,
            $plan->toArray(),
            "Created commission plan {$plan->name} for group #{$groupId}"
        );

        return $plan;
    }

    /**
     * Activate a commission plan (archives previous active plan for that group).
     */
    public function activatePlan(int $planId, ?int $adminId = null): CommissionPlan
    {
        $plan = CommissionPlan::findOrFail($planId);

        DB::transaction(function () use ($plan, $adminId) {
            // Archive previous active plans for this group
            CommissionPlan::where('country_group_id', $plan->country_group_id)
                ->where('status', 'active')
                ->where('id', '!=', $plan->id)
                ->update([
                    'status' => 'archived',
                    'effective_to' => now(),
                ]);

            // Activate new plan
            $plan->status = 'active';
            $plan->effective_from = now();
            $plan->approved_by = $adminId ?: (auth()->check() ? auth()->id() : null);
            $plan->approved_at = now();
            $plan->save();

            CountryGroupAdminLog::logAction(
                'commission_plan',
                $plan->id,
                'activated',
                null,
                ['status' => 'active'],
                "Activated commission plan {$plan->name}"
            );
        });

        return $plan->fresh();
    }
}
