<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/19/18
 * Time: 5:41 PM
 */

namespace App\Traits\User;


trait hasNodes
{
    public function nodes()
    {
        return $this->hasMany($this->networkClass, 'uid');
    }

    public function activeNodes()
    {
        return $this->hasMany($this->networkClass, 'uid')
            ->where('active', '>', 0);
    }

    public function primaryNode()
    {
        return $this->hasOne($this->networkClass, 'uid')
            ->where('type', 1);
    }

    public function getHasNetworkAttribute()
    {
        $user = $this->getModel();

        $node = $user->primaryNode;

        $admins = [ADMINUID, FFADMINUID];

        return !$node->isRoot() || in_array($user->id, $admins);
    }

    public function isQualified($persist = false)
    {
        $user = $this->getModel();

        $plan = $user->primaryNode->plan;

        $diamond = collect($plan['activation_types'])
            ->where('name', '=', 'Star')
            ->first();

        // Triple Diamond: Active
        if ($user->nodes()->where('active', '>=',4)->count() >= 3) {
            $user->is_qualified = 1;
            $user->is_triple = 1;

            if ($persist)
                $user->save();

            return true;
        }

        // 2 Single

        if ($user->primaryNode->active == $diamond['id']) {
            $userRank = $user->userRanks()
                ->current()
                ->first();
        ### number 2 was 3  and edited by mostafa
            $directs = $user->directs()
                ->binaryActiveAfter(4, $userRank->created_at)
                ->get()
                ->count();


            if ($directs >= 2) {
                $user->is_qualified = 1;

                if ($persist)
                    $user->save();

                return true;
            }

        }

        $user->is_qualified = 0;

        if ($persist)
            $user->save();

        return false;
    }
    public function isTriple($persist = false)
    {
        $user = $this->getModel();

        $plan = $user->primaryNode->plan;

        $diamond = collect($plan['activation_types'])
            ->where('name', '=', 'Star')
            ->first();

        // Triple Diamond: Active
        if ($user->nodes()->where('active', '>=',4)->count() >= 3) {
            $user->is_triple = 1;

            if ($persist)
                $user->save();

            return true;
        }



        $user->is_triple = 0;

        if ($persist)
            $user->save();

        return false;
    }
}