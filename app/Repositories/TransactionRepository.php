<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface TransactionRepository.
 *
 * @package namespace App\Repositories;
 */
interface TransactionRepository extends RepositoryInterface
{
    public function total($where, $aggregate);

    public function balance($user, $bank);

    public function addTransaction($fromId, $toId, $cash, $BV = 0, $type = 0, $affecting = null, $hide = 0,$cat_id=null);

    public function makeDirectTransfer($fromId, $toId, $cash);

    public function createBonus($bonusId, $toId, $cash);

}
