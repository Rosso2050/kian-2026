<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 12/17/18
 * Time: 8:29 AM
 */

namespace App\Traits\Node;


use Illuminate\Support\Facades\DB;

trait hasBvMorphs
{
    public function bvMorphs()
    {
        return $this->hasMany('App\Entities\NodeBvMorph', 'node_id');
    }

    public function getHasMorphedBvAttribute()
    {
        $node = $this
            ->getModel();

        return $node->bvMorphs()->count() > 0;
    }

    public function getMorphedBvAttribute()
    {
        $node = $this->getModel();

        return $node->bvMorphs()
            ->selectRaw("SUM(bv_left) as bv_left, SUM(bv_right) as bv_right")
            ->first();
    }
}