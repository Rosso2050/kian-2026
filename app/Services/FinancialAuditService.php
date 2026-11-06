<?php

namespace App\Services;

use App\Entities\FinancialAuditTrail;
use App\Entities\Order;
use App\Entities\Transaction;
use App\Entities\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FinancialAuditService
{
    protected $currencyService;
    protected $countryGroupService;
    protected $commissionPlanService;

    public function __construct(
        CurrencyService $currencyService,
        CountryGroupService $countryGroupService,
        CommissionPlanService $commissionPlanService
    ) {
        $this->currencyService = $currencyService;
        $this->countryGroupService = $countryGroupService;
        $this->commissionPlanService = $commissionPlanService;
    }

    /**
     * Check if direct commission was already granted and audited for this order + beneficiary.
     * Guarantees idempotency and prevents duplicate commission releases.
     */
    public function hasDirectCommissionForOrder(int $orderId, int $beneficiaryId): bool
    {
        return FinancialAuditTrail::where('order_id', $orderId)
            ->where('beneficiary_id', $beneficiaryId)
            ->where('transaction_type', 'direct_commission')
            ->where('status', 'completed')
            ->exists();
    }

    /**
     * Record a direct commission event in the audit trail.
     */
    public function recordDirectCommission(
        User $beneficiary,
        User $buyer,
        Order $order,
        float $amount,
        string $currencyCode,
        float $bvPoints = 0.0,
        ?int $planId = null,
        ?int $groupId = null,
        ?float $rate = null,
        ?float $egpAmount = null,
        array $metadata = [],
        ?int $transactionId = null
    ): FinancialAuditTrail {
        if ($rate === null) {
            $rate = $this->resolveRateToEgp($currencyCode);
        }
        if ($egpAmount === null) {
            $egpAmount = round($amount * $rate, 4);
        }

        return FinancialAuditTrail::create([
            'transaction_ref' => 'FAT-DC-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
            'transaction_id' => $transactionId,
            'beneficiary_id' => $beneficiary->id,
            'source_user_id' => $buyer->id,
            'order_id' => $order->id,
            'transaction_type' => 'direct_commission',
            'original_amount' => $amount,
            'original_currency' => $currencyCode,
            'exchange_rate' => $rate,
            'conversion_direction' => 'FROM_ORIGINAL_TO_EGP',
            'egp_amount' => $egpAmount,
            'commission_plan_id' => $planId,
            'country_group_id' => $groupId,
            'bv_points' => $bvPoints,
            'status' => 'completed',
            'execution_source' => 'order',
            'notes' => "عمولة مباشرة للمستفيد {$beneficiary->fullname} من طلب #{$order->id} للمشتري {$buyer->fullname}",
            'metadata' => array_merge([
                'buyer_ref_id' => $buyer->ref_id,
                'beneficiary_ref_id' => $beneficiary->ref_id,
                'buyer_country' => $buyer->country,
                'beneficiary_country' => $beneficiary->country,
                'calculation_time' => now()->toIso8601String(),
            ], $metadata),
        ]);
    }

    /**
     * Record a binary balance check issuance event in the audit trail.
     */
    public function recordBinaryCheck(
        User $beneficiary,
        $node,
        int $checksCount,
        float $checkCashValue,
        string $currencyCode,
        float $bvConsumed = 0.0,
        ?int $planId = null,
        ?int $groupId = null,
        ?float $rate = null,
        ?float $egpAmount = null,
        array $metadata = [],
        ?int $transactionId = null
    ): FinancialAuditTrail {
        $totalOriginalAmount = $checksCount * $checkCashValue;

        if ($rate === null) {
            $rate = $this->resolveRateToEgp($currencyCode);
        }
        if ($egpAmount === null) {
            $egpAmount = round($totalOriginalAmount * $rate, 4);
        }

        $nodeId = is_object($node) ? $node->id : $node;
        $nodeName = is_object($node) ? ($node->name ?? '') : '';

        return FinancialAuditTrail::create([
            'transaction_ref' => 'FAT-BC-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
            'transaction_id' => $transactionId,
            'beneficiary_id' => $beneficiary->id,
            'source_user_id' => null,
            'order_id' => null,
            'transaction_type' => 'binary_check',
            'original_amount' => $totalOriginalAmount,
            'original_currency' => $currencyCode,
            'exchange_rate' => $rate,
            'conversion_direction' => 'FROM_ORIGINAL_TO_EGP',
            'egp_amount' => $egpAmount,
            'commission_plan_id' => $planId,
            'country_group_id' => $groupId,
            'bv_points' => $bvConsumed,
            'status' => 'completed',
            'execution_source' => 'cron',
            'notes' => "شيك توازن ثنائي للمستفيد {$beneficiary->fullname} (عدد الشيكات: {$checksCount}، القيمة الإفرادية: {$checkCashValue} {$currencyCode})",
            'metadata' => array_merge([
                'node_id' => $nodeId,
                'node_name' => $nodeName,
                'checks_count' => $checksCount,
                'check_unit_value' => $checkCashValue,
                'bv_consumed' => $bvConsumed,
                'calculation_time' => now()->toIso8601String(),
            ], $metadata),
        ]);
    }

    /**
     * Record a package or product purchase in the audit trail.
     */
    public function recordPurchase(
        User $buyer,
        Order $order,
        float $amount,
        string $currencyCode,
        float $bvPoints = 0.0,
        ?int $groupId = null,
        ?float $rate = null,
        ?float $egpAmount = null,
        array $metadata = []
    ): FinancialAuditTrail {
        if ($rate === null) {
            $rate = $this->resolveRateToEgp($currencyCode);
        }
        if ($egpAmount === null) {
            $egpAmount = round($amount * $rate, 4);
        }

        return FinancialAuditTrail::create([
            'transaction_ref' => 'FAT-ORD-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
            'transaction_id' => null,
            'beneficiary_id' => $buyer->id,
            'source_user_id' => $buyer->id,
            'order_id' => $order->id,
            'transaction_type' => 'package_purchase',
            'original_amount' => $amount,
            'original_currency' => $currencyCode,
            'exchange_rate' => $rate,
            'conversion_direction' => 'FROM_ORIGINAL_TO_EGP',
            'egp_amount' => $egpAmount,
            'commission_plan_id' => null,
            'country_group_id' => $groupId,
            'bv_points' => $bvPoints,
            'status' => 'completed',
            'execution_source' => 'order',
            'notes' => "عملية شراء طلب #{$order->id} للعضو {$buyer->fullname} بقيمة {$amount} {$currencyCode}",
            'metadata' => array_merge([
                'order_items_count' => $order->items ? $order->items->count() : 0,
                'order_timestamp' => (string)$order->timestamp,
            ], $metadata),
        ]);
    }

    /**
     * Record pure marketing BV point distribution (without monetary currency conversion).
     * 1 BV = 1 BV globally.
     */
    public function recordBvDistribution(
        User $beneficiary,
        $node,
        float $bvPoints,
        string $position,
        ?Order $order = null,
        array $metadata = []
    ): FinancialAuditTrail {
        $nodeId = is_object($node) ? $node->id : $node;

        return FinancialAuditTrail::create([
            'transaction_ref' => 'FAT-BV-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
            'transaction_id' => null,
            'beneficiary_id' => $beneficiary->id,
            'source_user_id' => $order && $order->user ? $order->user->id : null,
            'order_id' => $order ? $order->id : null,
            'transaction_type' => 'bv_credit',
            'original_amount' => 0.0,
            'original_currency' => 'BV',
            'exchange_rate' => null, // Pure BV: non-monetary marketing volume unit, no currency rate
            'conversion_direction' => 'NONE',
            'egp_amount' => null,
            'commission_plan_id' => null,
            'country_group_id' => $beneficiary->country_group_id,
            'bv_points' => $bvPoints,
            'status' => 'completed',
            'execution_source' => 'order',
            'notes' => "إضافة نقاط BV موحدة ({$bvPoints} BV) في الجانب {$position} للعقدة #{$nodeId}",
            'metadata' => array_merge([
                'node_id' => $nodeId,
                'position' => $position,
                'principle' => '1 BV in any country = 1 BV globally',
            ], $metadata),
        ]);
    }

    /**
     * Reverse an existing financial audit transaction upon order cancellation or refund.
     * Retains the immutable original history and links the reversal via related_audit_id.
     */
    public function reverseAudit(FinancialAuditTrail $audit, array $overrides = []): FinancialAuditTrail
    {
        return $audit->createReversal($overrides);
    }

    /**
     * Reverse all audit trail entries for an order upon refund/cancellation.
     */
    public function reverseOrderFinancials(Order $order, ?int $adminId = null, string $reason = ''): array
    {
        $audits = FinancialAuditTrail::where('order_id', $order->id)
            ->where('status', 'completed')
            ->get();

        $reversals = [];
        foreach ($audits as $audit) {
            $reversals[] = $audit->createReversal([
                'admin_id' => $adminId,
                'execution_source' => $adminId ? 'admin' : 'system',
                'reason' => $reason ?: "إلغاء واسترداد الطلب #{$order->id}",
            ]);
        }

        return $reversals;
    }

    /**
     * Helper to resolve the historical exchange rate of a currency to EGP.
     */
    protected function resolveRateToEgp(string $currencyCode): float
    {
        if (strtoupper($currencyCode) === 'EGP') {
            return 1.0;
        }

        $currency = $this->currencyService->findByCode($currencyCode);
        if ($currency && (float)$currency->exchange_rate_to_egp > 0) {
            return (float)$currency->exchange_rate_to_egp;
        }

        return 1.0;
    }
}
