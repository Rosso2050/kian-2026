<?php

namespace App\Services;

use App\Entities\Country;
use App\Entities\CountryGroup;
use App\Entities\CountryGroupAdminLog;
use App\Entities\User;
use App\Entities\UserCountryGroupHistory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * CountryGroupService
 *
 * Manages Country Groups, assigning countries to groups,
 * resolving user market context, and transferring members between groups.
 */
class CountryGroupService
{
    const CACHE_TTL_SECONDS = 3600;
    const CACHE_KEY_ALL = 'kian_country_groups_all';
    const CACHE_KEY_ACTIVE = 'kian_country_groups_active';

    /**
     * Get all country groups with relationships (cached).
     */
    public function getAllGroups()
    {
        return Cache::remember(self::CACHE_KEY_ALL, self::CACHE_TTL_SECONDS, function () {
            return CountryGroup::with(['currency', 'walletCurrency', 'countries', 'activeCommissionPlan'])
                ->orderBy('sort_order', 'asc')
                ->get();
        });
    }

    /**
     * Get active country groups (cached).
     */
    public function getActiveGroups()
    {
        return Cache::remember(self::CACHE_KEY_ACTIVE, self::CACHE_TTL_SECONDS, function () {
            return CountryGroup::with(['currency', 'walletCurrency', 'countries', 'activeCommissionPlan'])
                ->where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get();
        });
    }

    /**
     * Get country groups open for member registration.
     */
    public function getRegistrationOpenGroups()
    {
        return $this->getActiveGroups()->where('registration_open', true);
    }

    /**
     * Get default system country group (Egypt group).
     */
    public function getDefaultGroup(): ?CountryGroup
    {
        return $this->findGroupByCode('egypt')
            ?: $this->getActiveGroups()->first()
            ?: CountryGroup::first();
    }

    /**
     * Find group by ID.
     */
    public function findGroupById(int $id): ?CountryGroup
    {
        return $this->getAllGroups()->firstWhere('id', $id)
            ?: CountryGroup::find($id);
    }

    /**
     * Find group by unique code.
     */
    public function findGroupByCode(string $code): ?CountryGroup
    {
        $code = strtolower(trim($code));
        return $this->getAllGroups()->firstWhere('code', $code)
            ?: CountryGroup::where('code', $code)->first();
    }

    /**
     * Resolve the country group for a specific country.
     */
    public function getGroupByCountry($country): ?CountryGroup
    {
        if (is_numeric($country)) {
            $country = Country::find((int)$country);
        }

        if (!$country) {
            return $this->getDefaultGroup();
        }

        if ($country->country_group_id) {
            return $this->findGroupById($country->country_group_id) ?: $this->getDefaultGroup();
        }

        return $this->getDefaultGroup();
    }

    /**
     * Resolve the active CountryGroup for a user.
     * Fallback chain:
     *   1. User's explicit country_group_id
     *   2. Group of user's country_id
     *   3. System default group (Egypt)
     */
    public function getUserCountryGroup(?User $user): ?CountryGroup
    {
        if (!$user) {
            if (session()->has('guest_country_group_id')) {
                $guestGroup = $this->findGroupById((int)session('guest_country_group_id'));
                if ($guestGroup && $guestGroup->is_active) {
                    return $guestGroup;
                }
            }
            return $this->getDefaultGroup();
        }

        if ($user->country_group_id) {
            $group = $this->findGroupById($user->country_group_id);
            if ($group) {
                return $group;
            }
        }

        if ($user->country_id) {
            $country = Country::find($user->country_id);
            if ($country && $country->country_group_id) {
                $group = $this->findGroupById($country->country_group_id);
                if ($group) {
                    return $group;
                }
            }
        }

        return $this->getDefaultGroup();
    }

    /**
     * Assign a country to a country group.
     */
    public function assignCountryToGroup($country, $group, ?int $adminId = null): Country
    {
        if (is_numeric($country)) {
            $country = Country::findOrFail((int)$country);
        }
        if (is_numeric($group)) {
            $group = CountryGroup::findOrFail((int)$group);
        }

        $oldGroupId = $country->country_group_id;
        $country->country_group_id = $group->id;
        $country->save();

        CountryGroupAdminLog::logAction(
            'country',
            $country->id,
            'group_assigned',
            ['country_group_id' => $oldGroupId],
            ['country_group_id' => $group->id],
            "Assigned to group: {$group->name_ar} ({$group->code})"
        );

        $this->clearCache();
        return $country;
    }

    /**
     * Transfer a member to a new country group.
     * Creates an immutable audit record in user_country_group_history
     * and updates the user's active group and wallet currency.
     */
    public function transferUserToGroup($user, $newGroup, string $reason, string $source = 'admin', ?int $adminId = null): User
    {
        if (is_numeric($user)) {
            $user = User::findOrFail((int)$user);
        }
        if (is_numeric($newGroup)) {
            $newGroup = CountryGroup::findOrFail((int)$newGroup);
        }

        $oldGroup = $user->country_group_id ? $this->findGroupById($user->country_group_id) : null;

        if ($oldGroup && $oldGroup->id === $newGroup->id) {
            return $user; // Already in this group
        }

        DB::transaction(function () use ($user, $oldGroup, $newGroup, $reason, $source, $adminId) {
            // Record transfer history
            UserCountryGroupHistory::create([
                'user_id' => $user->id,
                'old_country_group_id' => $oldGroup ? $oldGroup->id : null,
                'old_country_group_code' => $oldGroup ? $oldGroup->code : null,
                'old_wallet_currency_code' => $oldGroup ? $oldGroup->effective_wallet_currency_code : 'EGP',
                'new_country_group_id' => $newGroup->id,
                'new_country_group_code' => $newGroup->code,
                'new_wallet_currency_code' => $newGroup->effective_wallet_currency_code,
                'effective_from' => now(),
                'changed_by' => $adminId ?: (auth()->check() ? auth()->id() : null),
                'reason' => $reason,
                'change_source' => $source,
            ]);

            // Update user record
            $user->country_group_id = $newGroup->id;
            $user->wallet_currency_code = $newGroup->effective_wallet_currency_code;
            $user->save();

            // Log admin action
            CountryGroupAdminLog::logAction(
                'user_group',
                $user->id,
                'user_group_changed',
                [
                    'country_group_id' => $oldGroup ? $oldGroup->id : null,
                    'wallet_currency_code' => $oldGroup ? $oldGroup->effective_wallet_currency_code : null,
                ],
                [
                    'country_group_id' => $newGroup->id,
                    'wallet_currency_code' => $newGroup->effective_wallet_currency_code,
                ],
                $reason
            );
        });

        return $user->fresh();
    }

    /**
     * Create a new country group.
     */
    public function createGroup(array $data, ?int $adminId = null): CountryGroup
    {
        $group = DB::transaction(function () use ($data, $adminId) {
            $data['created_by'] = $adminId ?: (auth()->check() ? auth()->id() : null);
            $group = CountryGroup::create($data);

            CountryGroupAdminLog::logAction(
                'country_group',
                $group->id,
                'created',
                null,
                $group->toArray(),
                "Created group {$group->name_ar} ({$group->code})"
            );

            return $group;
        });

        $this->clearCache();
        return $group;
    }

    /**
     * Update an existing country group.
     */
    public function updateGroup($group, array $data, ?int $adminId = null): CountryGroup
    {
        if (is_numeric($group)) {
            $group = CountryGroup::findOrFail((int)$group);
        }

        $oldValues = $group->toArray();

        DB::transaction(function () use ($group, $data, $oldValues, $adminId) {
            $group->update($data);

            CountryGroupAdminLog::logAction(
                'country_group',
                $group->id,
                'updated',
                $oldValues,
                $group->fresh()->toArray(),
                "Updated group {$group->name_ar}"
            );
        });

        $this->clearCache();
        return $group->fresh();
    }

    /**
     * Clear cached groups.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ALL);
        Cache::forget(self::CACHE_KEY_ACTIVE);
    }
}
