<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/27/18
 * Time: 7:50 PM
 */

namespace App\Models\Promo;

use App\Entities\Week;
use App\Repositories\BonusRepository;
use App\Repositories\ProductRepository;
use App\Repositories\PromoRepository;
use App\Repositories\TransactionRepository;

class DeluxeBonusPromo extends Promo
{
    protected $user;
    protected $payload;
    protected $promoId = 3;
    protected $reward;
    protected $product;
    protected $transaction;
    protected $bonus;

    public function __construct(
        PromoRepository $promoRepository,
        ProductRepository $productRepository,
        TransactionRepository $transactionRepository,
        BonusRepository $bonusRepository,
        $user,
        $payload = []
    )
    {
        parent::__construct($promoRepository);

        $this->product = $productRepository;
        $this->transaction = $transactionRepository;
        $this->bonus = $bonusRepository;

        $this->user = $user;
        $this->payload = $payload;
    }

    public function verify()
    {
        if (!$this->user)
            return false;

        if (!$this->payload['node'])
            return false;

        $promo = $this->promo
            ->find($this->promoId);

        if ($promo->status == 0)
            return false;

        // Not Primary Node
        if ($this->payload['node']->type != 1)
            return false;

        // Not Diamond
        if ($this->payload['package'] != 4)
            return false;

        if (!$this->conditions())
            return false;

        return true;
    }

    public function conditions()
    {
        $week = Week::thisWeek();
        $start_date = $week->start_date;
        $end_date = $week->end_date;

        $referrer = $this->user
            ->referrer;

        if (!$referrer)
            return false;

        $qualifyingProductIds = $this->product
            ->findWhere(['product_code' => 'Duxp'], ['id'])
            ->pluck('id');

        $qualifyingOrders = $this->user
            ->orders()
            ->whereBetween('orders.timestamp', [$start_date, $end_date])
            ->whereHas('items', function ($q) use ($qualifyingProductIds) {
                $q->whereIn('product_id', $qualifyingProductIds);
            })
            ->get();

        if ($qualifyingOrders->count() == 0)
            return false;

        $referrerOrders = $referrer
            ->directActivations()
            ->with('fromUser')
            ->whereHas('node', function ($q) {
                $q
                    ->primary()
                    ->where('active', 4); // Diamond
            })
            ->whereHas('fromUser', function ($q) use ($start_date, $end_date, $qualifyingProductIds) {
                $q->whereHas('orders', function ($q) use ($start_date, $end_date, $qualifyingProductIds) {
                    $q
                        ->whereBetween('orders.timestamp', [$start_date, $end_date])
                        ->whereHas('items', function ($q) use ($qualifyingProductIds) {
                            $q->whereIn('product_id', $qualifyingProductIds);
                        });
                });
            })
            ->whereBetween('transactions.timestamp', [$start_date, $end_date])
            ->get();

        $this->reward = $this->calculate($referrerOrders->count());

        if ($this->reward > 0)
            return true;
        else
            return false;
    }

    protected function calculate($count)
    {
        if ($count > 4)
            return 250;
        elseif ($count == 4)
            return 1000;
        else
            return 0;
    }

    public function reward()
    {
        if ($this->reward && $this->reward > 0) {
            $bonus = $this->bonus->find(1);

            $transaction = $this->transaction
                ->addTransaction(
                    $this->user->id, $this->user->referrer_id,
                    $this->reward, 0, 7,
                    $this->payload['node']->id);

            $transaction
                ->bonus()
                ->attach($bonus, ['user_id' => $this->user->id]);
        }
    }

    /**
     * @return mixed
     */
    public function getReward()
    {
        return $this->reward;
    }


}