<?php

namespace App\Listeners\Node;

use App\Entities\Rank;
use App\Events\NodeActivated;

class RankUpgradeListener
{

    protected $user;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param NodeActivated $event
     * @return void
     */
    public function handle(NodeActivated $event)
    {
        $node = $event->node;
        $user = $node->user;

        $ancestors = $this->getAncestorsAndSelf($user, 2);

        collect($ancestors)->each(function ($ancestor) {
            $this->updateConditions($ancestor);
        });
    }

    /**
     * @param $direct
     * @param $maxLevels
     * @param int $level
     * @param array $directs
     * @return array
     */
    public function getAncestorsAndSelf($direct, $maxLevels, $level = -1, $directs = [])
    {
        if ($maxLevels == $level)
            return $directs;

        if ($direct)
            array_push($directs, $direct);

        if ($direct)
            return $this->getAncestorsAndSelf($direct->referrer, $maxLevels,
                $level + 1, $directs);
        else
            return $directs;
    }

    /**
     * @param $user
     */
    public function updateConditions($user)
    {
//        try {


            $userRank = $user->userRank;
//        if(!$userRank)


            $rank = $userRank->rank;

            if (!$userRank || !$rank || !$rank->next)
                return;

            $conditions = $userRank->conditions;

            if (!$conditions)
                return;

            $userRank->updateCaches();

            if ($userRank->upgradeRank()) {
                $user->fresh()->userRank->updateCaches();
            }

//        } catch (\Exception $e) {
//
//        }
    }
}