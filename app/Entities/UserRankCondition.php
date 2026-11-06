<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class UserRankCondition.
 *
 * @package namespace App\Entities;
 */
class UserRankCondition extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'type',
        'condition',
        'progress_type',
        'progress',
        'is_completed'
    ];

    protected $casts = [
        'progress' => 'array',
        'condition' => 'array',
        'is_completed' => 'boolean'
    ];

    protected $progressTypes = [
        1 => 'switch', //On/Off
        2 => 'counter' // x of y
    ];

    protected $supportedConditions = [
        'active_nodes' => [
            'message' => 'Activate 00%s'
        ],
        'qualified_directs' => [
            'message' => '%d Qualified Directs'
        ],
        'qualified_self' => [
            'message' => 'Qualified'
        ], 'triple_self' => [
            'message' => 'Triple'
        ],
        'activated_self' => [
            'message' => 'Activated'
        ],
        'binary' => [
            'message' => '%d Binary'
        ]
    ];

    public function userRank()
    {
        return $this->belongsTo(UserRank::class);
    }

    public function getUserAttribute()
    {
        return $this->userRank->user;
    }

    public function getRankAttribute()
    {
        return $this->userRank->rank;
    }

    public function getMessageAttribute()
    {
        return isset($this->supportedConditions[$this->name])
            ? $this->supportedConditions[$this->name]['message'] : 'N\A';
    }

    /**
     * @param bool $persist
     * @return bool
     */
    public function isCompleted($persist = false)
    {
        $condition = $this->getModel();
        $function = Str::camel($condition->name);

        $isValid = false;
        if (!method_exists($this, $function))
            return false;

        if ($condition->progress_type == 'switch')
            $isValid = call_user_func([$this, $function], $this->condition) == true;
        elseif ($condition->progress_type == 'counter')
            $isValid = call_user_func([$this, $function]) >= $this->condition;

        if ($persist) {
            $condition->is_completed = $isValid;
            $condition->save();
        }

        return $isValid;
    }

    public function updateProgress()
    {
        return $this->getProgress(true);
    }

    public function getProgress($persist = false)
    {
        $condition = $this->getModel();
        $function = Str::camel($condition->name);

        $progress = [];

        if (!method_exists($this, $function))
            return false;

        if ($condition->progress_type == 'switch')
            $progress = [call_user_func([$this, $function], $this->condition)];
        elseif ($condition->progress_type == 'counter')
            $progress = [call_user_func([$this, $function]), $this->condition];

        if ($persist) {
            $condition->progress = $progress;
            $condition->save();
        }

        return $progress;
    }


    // Conditions

    /**
     * Switch Condition
     * @param $count
     * @return bool
     */
    public function activeNodes($count)
    {
        $condition = $this->getModel();

        /** @var UserRank $userRank */
        $userRank = $condition->userRank;

        /** @var User $user */
        $user = $userRank->user;

        return $user->nodes()->active()->count() >= $count;
    }

    public function qualifiedDirects()
    {
        $condition = $this->getModel();

        /** @var UserRank $userRank */
        $userRank = $condition->userRank;

        /** @var User $user */
        $user = $userRank->user;

//        return $user->directs()
//            ->where('is_qualified', 1)
//            ->where('timestamp', '>=', $userRank->created_at)
//            ->count();
        return $user->directs()
            ->where('is_qualified', 1)
            ->binaryActiveAfter(4, $userRank->created_at)
            ->get()
            ->count();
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
        $date_to = Carbon::now()->format('Y-m-d 23:59');
        $last_6_months = $user
            ->checks()
            ->cashOnly()
            ->whereBetween('timestamp', [$date_from, $date_to])
            ->sum('cashAmount');

        return $last_6_months;
    }

    public function qualifiedSelf()
    {
        $condition = $this->getModel();

        /** @var UserRank $userRank */
        $userRank = $condition->userRank;

        /** @var User $user */
        $user = $userRank->user;

        return $user->is_qualified == 1;
    }

    public function tripleSelf()
    {
        $condition = $this->getModel();

        /** @var UserRank $userRank */
        $userRank = $condition->userRank;

        /** @var User $user */
        $user = $userRank->user;

        return $user->is_triple == 1;
    }

    public function activatedSelf()
    {
        $condition = $this->getModel();

        /** @var UserRank $userRank */
        $userRank = $condition->userRank;

        /** @var User $user */
        $user = $userRank->user;


        $first_condition = $user->directs()
                ->whereHas('activeNodes', function ($q) {
                    $q->where('active', 4);
                })
                ->where('timestamp', '>=', Carbon::now()->startOfMonth()->startOfDay())
                ->count() >= 2;


        $second_condition = $user->directs()
                ->whereHas('activeNodes', function ($q) {
                    $q->where('active', 4);
                })
                ->withCount('activeNodes as activeNodes_count')
                ->having('activeNodes_count','>=',2)
                ->where('timestamp', '>=', Carbon::now()->startOfMonth()->startOfDay())
                ->get()->count() >= 1;
        return ($first_condition || $second_condition);
    }
}
