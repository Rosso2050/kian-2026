<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface UserNodeRepository
 * @package namespace App\Repositories;
 */
interface UserNodeRepository extends RepositoryInterface
{
    # Node Bv
    public function simulateBvCache($node, $actualBv = null);

    public function bvLeftRight($node, $all = false, $with_spent = true);

    public function bvTotal($node, $all = false);

    public function bvSpent($node);

    # Node
    public function activationWeekStart($node, $to_timezone);

    public function positionIsEmpty($node, $position);

    public function updateParentsBV($user_id, $bv, $object_id, $object_type);

    public function addBvToNode($node, $position, $bv);
    # Network
    public function networkTransactions($node, $date = null, $types = null, $query_only = true);


}
