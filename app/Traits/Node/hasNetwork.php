<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/25/18
 * Time: 4:15 PM
 */

namespace App\Traits\Node;


use App\Entities\FwUserNode;
use App\Entities\UserNode;
use App\Exceptions\NetworkException;

trait hasNetwork
{
    public function getClassName()
    {
        return get_class($this);
    }

    public function benefactorsLine()
    {
        return $this->ancestorsAndSelf()
            ->with(['parent', 'parent.bv']);
    }


    // Network Stats
    public function networkChecks($dates = null, $sum = true)
    {
        $node = $this->getModel();
        $table = $this->getTable();

        $query = $node
            ->descendantsAndSelf()
            ->join('transactions', $table . '.uid', 'toId')
            ->whereIN('transactions.type', [$this->transactionIds['checks']])
            ->where('transactions.cashAmount', '>', 0)
            ->where($table . '.active', '>', 0)
            ->where($table . '.type', 1);

        if ($dates) {
            if (is_array($dates))
                $query->whereBetween('transactions.timestamp', $dates);
            else
                $query->where('transactions.timestamp', '>=', $dates);
        }

        if ($sum)
            $query->selectRaw("
             Sum(cashAmount) as total_cash,
             Sum(1) as total_count
             ");
        return $query;
    }

    public function networkPurchases($dates = null, $sum = true)
    {
        $node = $this->getModel();
        $table = $this->getTable();

        $query = $node
            ->descendantsAndSelf()
            ->join('transactions', $table . '.uid', 'fromId')
            ->whereIN('transactions.type', [$this->transactionIds['purchase']])
            ->where($table . '.type', 1);

        if ($dates) {
            if (is_array($dates))
                $query->whereBetween('transactions.timestamp', $dates);
            else
                $query->where('transactions.timestamp', '>=', $dates);
        }

        if ($sum)
            $query->selectRaw("
             Sum(cashAmount) as total_cash,
             Sum(BvAmount) as total_bv,
             Sum(1) as total_count
             ");

        return $query;
    }

    public function networkUsers($dates = null, $sum = true)
    {
        $node = $this->getModel();
        $table = $this->getTable();

        $query = $node
            ->descendantsAndSelf()
            ->join('transactions', $table . '.uid', 'toId')
            ->whereIN('transactions.type', [$this->transactionIds['add_to_network']])
            ->where($table . '.type', 1);

        if ($dates) {
            if (is_array($dates))
                $query->whereBetween('transactions.timestamp', $dates);
            else
                $query->where('transactions.timestamp', '>=', $dates);
        }
        if ($sum)
            $query->selectRaw("
             Sum(1) as total_users
             ");

        return $query;
    }

    // Network Actions

    /**
     * @param $parentNode
     * @param $position
     * @return FwUserNode|UserNode
     * @throws NetworkException
     */
    public function addToNetwork($parentNode, $position)
    {
        $node = $this->getModel();

        if (!$node->isRoot())
            throw new NetworkException('User is already in a network.');

        $node->position = $position;
        $node->save();

        return $node->makeChildOf($parentNode);
    }

    public function activate($package_id)
    {
        $node = $this->getModel();
        $node->active = $package_id;

        return $node->save();
    }
}