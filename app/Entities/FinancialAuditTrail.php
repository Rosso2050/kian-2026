<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FinancialAuditTrail extends Model
{
    protected $table = 'financial_audit_trails';

    protected $fillable = [
        'transaction_ref',
        'transaction_id',
        'beneficiary_id',
        'source_user_id',
        'order_id',
        'transaction_type',
        'original_amount',
        'original_currency',
        'exchange_rate',
        'conversion_direction',
        'egp_amount',
        'commission_plan_id',
        'country_group_id',
        'bv_points',
        'status',
        'related_audit_id',
        'execution_source',
        'admin_id',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'original_amount' => 'float',
        'exchange_rate' => 'float',
        'egp_amount' => 'float',
        'bv_points' => 'float',
        'metadata' => 'array',
    ];

    /**
     * Boot model to automatically generate a unique transaction_ref if not set.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->transaction_ref)) {
                $model->transaction_ref = 'FAT-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            }
        });
    }

    /* ================= Relationships ================= */

    public function beneficiary()
    {
        return $this->belongsTo(User::class, 'beneficiary_id');
    }

    public function sourceUser()
    {
        return $this->belongsTo(User::class, 'source_user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function commissionPlan()
    {
        return $this->belongsTo(CommissionPlan::class, 'commission_plan_id');
    }

    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    public function relatedAudit()
    {
        return $this->belongsTo(self::class, 'related_audit_id');
    }

    public function reversals()
    {
        return $this->hasMany(self::class, 'related_audit_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /* ================= Domain Helpers ================= */

    public function isReversed(): bool
    {
        return $this->status === 'reversed';
    }

    /**
     * Create an inverse reversal audit record linked to this transaction.
     * Retains the original immutable historical record.
     */
    public function createReversal(array $overrides = []): self
    {
        $this->update(['status' => 'reversed']);

        $data = array_merge([
            'transaction_ref' => 'REV-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
            'transaction_id' => $this->transaction_id,
            'beneficiary_id' => $this->beneficiary_id,
            'source_user_id' => $this->source_user_id,
            'order_id' => $this->order_id,
            'transaction_type' => $this->transaction_type . '_reversal',
            'original_amount' => -abs($this->original_amount),
            'original_currency' => $this->original_currency,
            'exchange_rate' => $this->exchange_rate,
            'conversion_direction' => $this->conversion_direction,
            'egp_amount' => $this->egp_amount !== null ? -abs($this->egp_amount) : null,
            'commission_plan_id' => $this->commission_plan_id,
            'country_group_id' => $this->country_group_id,
            'bv_points' => -abs($this->bv_points),
            'status' => 'completed',
            'related_audit_id' => $this->id,
            'execution_source' => $overrides['execution_source'] ?? 'admin',
            'admin_id' => $overrides['admin_id'] ?? null,
            'notes' => $overrides['notes'] ?? ('Reversal of ' . $this->transaction_ref),
            'metadata' => [
                'reversed_audit_ref' => $this->transaction_ref,
                'reversed_at' => now()->toIso8601String(),
                'reason' => $overrides['reason'] ?? 'User refund or cancellation',
            ],
        ], $overrides);

        return self::create($data);
    }
}
