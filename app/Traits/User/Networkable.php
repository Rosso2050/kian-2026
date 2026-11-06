<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 8/16/18
 * Time: 2:48 PM
 */

namespace App\Traits\User;

/*
 * Rule: no logic in relations.
 * */
use App\Collections\NodesCollection;
use App\Entities\FwUserNode;
use App\Entities\UserNode;
use App\Entities\UserNodeDS;

trait Networkable
{

    /**
     * @return mixed
     * @throws \Exception
     */
    public function userType()
    {
        if ($this->type)
            return $this->type;
        else
            throw new \Exception("No Type specified");
    }

    /**
     * @return string
     * @throws \Exception
     */
    public function networkClass()
    {
        if ($this->userType() == 1)
            return UserNode::class;
        elseif ($this->userType() == 2)
            return UserNodeDS::class;
        elseif ($this->userType() == 3)
            return UserNode::class;
        else {
            throw new \Exception("Usertype:{$this->type} is not supported");
        }
    }

    /**
     * @return bool
     * @throws \Exception
     */
    public function hasNodes()
    {
        if ($this->userType() == 1)
            return $this->nodes()->count() >= 3;
        elseif ($this->userType() == 2)
            return $this->nodeDS()->count() >= 1;
        elseif ($this->userType() == 2)
            return $this->nodes()->count() >= 3;

        return false;
    }

    /**
     * @param int $number
     * @return NodesCollection
     * @throws \Exception
     */
    public function createBinaryNodes($number = 3)
    {
        $nodes = collect_nodes();
        $class = $this->networkClass();

        if ($this->userType() != 1 && $this->userType() != 3)
            throw new \Exception('Not a valid user type. Needs to be 1 or 3.');

        $topNode = $class::create([
            'uid' => $this->id,
            'type' => 1,
            'active' => 0,
            'position' => 0,
            'name' => 1
        ]);

        $topNode->bv()->create([
            'bv_left' => 0,
            'bv_right' => 0,
            'total_bv_left' => 0,
            'total_bv_right' => 0
        ]);

        $nodes->push($topNode);

        for ($i = $number - 1; $i <= $number; $i++) {
            $node = $topNode->children()->create([
                'uid' => $this->id,
                'type' => 2,
                'active' => 0,
                'position' => $i - 1,
                'name' => $i
            ]);

            $node->bv()->create([
                'bv_left' => 0,
                'bv_right' => 0,
                'total_bv_left' => 0,
                'total_bv_right' => 0
            ]);

            $nodes->push($node);
        }

        return $nodes;
    }

    /**
     * @param $parent
     * @return mixed
     * @throws \Exception
     */
    public function createDsNodes($parent)
    {
        $class = $this->networkClass();

        if ($this->userType() != 2)
            throw new \Exception('Not a valid user type. Needs to be 2.');

        $parent_node = $parent->nodeDS;

        $node = new $class();
        $node->uid = $this->id;
        $node->save();

        $node->makeChildOf($parent_node);

        return $node;
    }
}