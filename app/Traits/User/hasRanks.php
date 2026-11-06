<?php


namespace App\Traits\User;


use App\Entities\Rank;
use App\Entities\UserRank;

trait hasRanks
{

    public function userRanks()
    {
        return $this->hasMany(UserRank::class, 'user_id');
    }

    public function userRank()
    {
        return $this->hasOne(UserRank::class, 'user_id')
            ->current();
    }

    public function ranks()
    {
        return $this
            ->belongsToMany(Rank::class, 'user_ranks', 'user_id')
            ->withTimestamps();
    }

    public function getRankAttribute()
    {
        return $this->ranks()
            ->wherePivot('is_active', 1)->first();
    }

    /**
     * @param $rank
     * @param bool $as_active
     */
    public function addRank($rank, $as_active = false)
    {
        $user = $this->getModel();

        if ($as_active)
            $user->userRanks()->update([
                'is_active' => 0
            ]);

        // Attach User Rank
        $userRank = $user->userRanks()
            ->create([
                'rank_id' => $rank->id,
                'is_active' => 1,
                'rank_expiry' => new \Carbon\Carbon('last day of next month'),
            ]);

        // Create Conditions

        if ($rank->next && $conditions = $rank->next->conditions)
            foreach ($conditions as $name => $body)
                $userRank->conditions()->create([
                    'name' => $name,
                    'progress_type' => $body['progress_type'],
                    'condition' => $body['condition'],
                    // Cache Template
                    'progress' => $this->progressTemplate($body['progress_type'], $body['condition'])
                ]);
    }

    private function progressTemplate($progressType, $condition)
    {
        if ($progressType == 'switch')
            return null;
        elseif ($progressType == 'counter') {
            if ($condition == 1)
                return [
                    0,
                    $condition
                ];
        }
        return null;
    }

    public function upgradeRank()
    {
        return $this->userRank()->first()->upgradeRank();
    }


}