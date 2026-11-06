<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 12/18/18
 * Time: 1:48 AM
 */

namespace App\Traits\User;


use App\Entities\UserNode;

trait hasPlans
{
    public function getPlanAttribute()
    {
//        $user = $this->getModel();
//        $plans = UserNode::$plans;
//
//        return $plans[$user->type];
    }
}