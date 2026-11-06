<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface NodeBvHistoryRepository
 * @package namespace App\Repositories;
 */
interface NodeBvHistoryRepository extends RepositoryInterface
{
    public function history($node, $limit=null);

}
