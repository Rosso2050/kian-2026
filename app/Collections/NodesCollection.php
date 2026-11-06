<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/27/18
 * Time: 12:29 AM
 */

namespace App\Collections;

use App\Entities\FwUserNode;
use App\Entities\UserNode;

use Baum\Extensions\Eloquent\Collection;

class NodesCollection extends Collection
{

    public function isValidNetwork()
    {
        return $this->toHierarchy()->count() == 1;
    }

    public function isTriple()
    {

    }

    public function toEffectMap($activeOnly = false)
    {
        if (!$this->isValidNetwork())
            return null;

        return $this->map(function ($node) {
            return $this->mapPositions($node);
        })->reject(function ($value) use ($activeOnly) {
            if ($value == null)
                return true;

            if ($activeOnly)
                return !$value['active'];

            return false;
        });
    }

    public function mapPositions($node)
    {
        $parent = $node->parent;
        if ($parent) {
            $active = $parent->active != 0;

            $column = $node->position == 1 ? 'bv_left' : 'bv_right';

            if ($active)
                $bv = $parent->bv->{$column};
            else
                $bv = 0;

            return [
                'id' => $parent->id,
                'node' => $parent,
                'position' => $node->position,
                'bv' => $bv,
                'active' => $active
            ];
        }
    }
}