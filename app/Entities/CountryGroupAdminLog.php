<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * CountryGroupAdminLog Model
 *
 * Audit trail for administrative operations on countries, groups, currencies,
 * commission plans, and product pricings.
 */
class CountryGroupAdminLog extends Model
{
    protected $table = 'country_group_admin_log';

    protected $fillable = [
        'entity_type', // country | country_group | currency | commission_plan | product_pricing | user_group
        'entity_id',
        'action', // created | updated | activated | deactivated | approved | user_group_changed
        'old_values',
        'new_values',
        'admin_id',
        'admin_name',
        'notes',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Log an admin action.
     */
    public static function logAction(string $entityType, int $entityId, string $action, ?array $oldValues = null, ?array $newValues = null, ?string $notes = null): self
    {
        $admin = auth()->user();
        return self::create([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'admin_id' => $admin ? $admin->id : null,
            'admin_name' => $admin ? ($admin->fullname ?: $admin->email) : 'System',
            'notes' => $notes,
        ]);
    }
}
