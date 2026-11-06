<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class UserRank.
 *
 * @package namespace App\Entities;
 */
class UserRank extends Model implements Transformable
{
    use TransformableTrait, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'rank_id',
        'is_active',
        'rank_expiry'
    ];

    public function scopeCurrent($q)
    {
        $q->where('is_active', 1);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function conditions()
    {
        return $this->hasMany(UserRankCondition::class);
    }

    public function updateCaches($all = false)
    {
        $userRank = $this->getModel();

        // Get Conditions
        $conditions = $userRank->conditions;

        //todo LIMIT to Module -- Add Module Field to UserCondition and Filter using it.
        if (!$all)
            $conditions = $conditions->filter(function ($condition) {
                return !$condition->is_completed;
            });

        $conditions->each(function ($condition) {
            // Validate & Persist
            // Update Progress

            $condition->updateProgress();
            $condition->isCompleted(true);
        });
        $userRank->upgradeRank();

    }

    public function fulfill_binary($user, $next_rank)
    {
        $target_binary = $next_rank->fulfill_binary;
        $last_rank_date=Carbon::parse($user->userRank->created_at);
        $date_from = Carbon::now()->subMonth(6);

        $date_from=$date_from->gt($last_rank_date)?$date_from:$last_rank_date;
        $date_to = Carbon::now();
        $last_6_months = $user
            ->checks()
            ->cashOnly()
            ->whereBetween('timestamp', [$date_from, $date_to])
            ->sum('cashAmount');
        if ($last_6_months >= $target_binary) {
            return true;
        }
        return false;
    }

    public function canUpgrade($skipCache = false)
    {
        $userRank = $this->getModel();

        // Get Conditions
        $conditions = $userRank->conditions;

        // Filter for completed conditions
        $completedConditions = $conditions->filter(function ($condition) use ($skipCache) {

            if ($skipCache)
                return $condition->isCompleted() == true;

            return $condition->is_completed == true;
        });

        // check completion
        if ($conditions->count() === $completedConditions->count())
            return true;

        return false;
    }

    public function upgradeRank($force = false)
    {
        $userRank = $this->getModel();
        $rank = $userRank->rank;
        $user = $userRank->user;

        // Shouldn't Upgrade
        if (!$force && !$this->canUpgrade())
            return false;

        // Attempt to upgrade to next Rank
        if ($nextRank = $rank->next) {
            if ($this->fulfill_binary($user, $nextRank)) {
                $user->addRank($nextRank, true);
                return true;
            }
        }

        // No upgrades: Reached Dead end
        return false;
    }
    public function binary()
    {
        $condition = $this->getModel();
        $userRank = $condition->userRank;

        /** @var User $user */
        $user = $userRank->user;
//        $target_binary = $next_rank->fulfill_binary;
        $last_rank_date=Carbon::parse($user->userRank->created_at);
        $date_from = Carbon::now()->subMonth(6);

        $date_from=$date_from->gt($last_rank_date)?$date_from:$last_rank_date;
        $date_to = Carbon::now()->format('Y-m-d 23:59:59');
        $last_6_months = $user
            ->checks()
            ->cashOnly()
            ->whereBetween('timestamp', [$date_from, $date_to])
            ->sum('cashAmount');

        return $last_6_months;
    }
}
