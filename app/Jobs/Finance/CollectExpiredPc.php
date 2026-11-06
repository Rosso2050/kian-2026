<?php


namespace App\Jobs\Finance;


use App\Contracts\OldSystem;
use App\Jobs\Job;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use DebugBar\DebugBar;
use Illuminate\Support\Facades\Log;

class CollectExpiredPc extends Job
{
    protected $transactions;

    protected $cards;
    protected $users;
    protected $expiryDate;
    protected $collectedPc = 0;

    public function __construct(TransactionRepository $transactions, $expiryDate = null)
    {
        $this->transactions = $transactions;
        $this->expiryDate = $expiryDate ? $expiryDate : Carbon::now();
    }

    public function getExpiredCards()
    {
        return \App\Entities\UserCard::willExpireAt($this->expiryDate)
            ->with(['user', 'order', 'orderItems', 'product'])
            ->where('status', '!=', 2) //Active
            ->orderBy('user_id')
            ->get();
    }


    public function handle()
    {
        $this->cards = $this->getExpiredCards();

        $this->expirePC();

        Log::info("[Job][CollectExpiredPc] | Collected: {$this->collectedPc} PC");
    }


    private function expirePC()
    {
        return $this->cards
            ->groupBy('user_id')->map(function ($userCards) {

                /*
                 * Special Case -- Inactive Cards => Release and Take back (data integrity)
                 *
                 * Given:  Balance > 0
                 * Cases:
                 * 1- User who spent all PC (No Expired PC) => do nothing
                 * 2- User Total PC OUT === 0:
                 * -- Expired PC === Balance => Deduct Balance
                 * -- Expired PC < Balance => Deduct Expired
                 * 3- User Total PC OUT > 0:
                 * -- Expired PC === Total PC IN => Deduct Balance (All Packages Expired)
                 * -- Expired PC < Total In:
                 * --- IF Purchases < Expired PC: Deduct Difference
                 * --- IF Purchases  > Expired PC: do nothing
                 * View:
                 * - Deduct from expired cards amounts respectively.
                 * */

                $user = $userCards->first()->user;
                $user->pc_deduction = 0;

                $user->cards = $userCards;


//        if (!$user->balance)
//            return null;

                $user->totalPcIn = $user->purchaseCreditIn(true);
                $user->totalPcOut = $user->purchaseCreditOut(true);

                $user->spentPc = $user->pcPurchases()->where('timestamp', '>=',
                    $user->cards->first()->created_at)
                    ->sum('cashAmount');

                // Cards
                $user->cards->each(function ($card) use ($user) {
                    if(!is_null($card->getOrderItem())){
                        $card->pc = $card->getOrderItem()->pc;
                        $card->product_code = $card->product->product_code;
                        $card->status_slug = $card->getStatusSlugAttribute();
                    }

                    if ($card->status == 0)
                        $card->expired_pc = $card->pc;
                });

                // Balance
                $user->balance = $user->balance('pc');

                $activeCards = $user->cards->where('status', 1);
                $expiredPc = $activeCards->sum('pc');

                // Case: 2
                if ($user->totalPcOut == 0) {
                    if ($expiredPc == $user->balance)
                        $activeCards->each(function ($card) use ($user) {
                            $card->expired_pc = $card->pc;
                        });
                    elseif ($expiredPc < $user->balance) {
                        $activeCards->each(function ($card) use ($user) {
                            $card->expired_pc = $card->pc;
                        });
                    }

                    // Case: 3
                } else if ($user->totalPcOut > 0) {
                    if ($user->totalPcIn == $expiredPc) {
                        // Deduct Balance
                        $user->tempBalance = $user->balance;
                        $activeCards->each(function ($card) use ($user) {
                            if ($user->tempBalance > $card->pc)
                                $card->expired_pc = $card->pc;
                            else
                                $card->expired_pc = $user->tempBalance;

                            $user->tempBalance -= $card->expired_pc;
                        });

                    } elseif ($user->totalPcIn > $expiredPc) {
                        if ($user->spentPc < $expiredPc) {
                            // Deduct Diff
                            $user->tempBalance = $user->balance;
                            $activeCards->each(function ($card) use ($user) {
                                if ($user->tempBalance > $card->pc)
                                    $card->expired_pc = $card->pc;
                                else
                                    $card->expired_pc = $user->tempBalance;

                                $user->tempBalance -= $card->expired_pc;
                            });
                        }
                    }
                }

                $user->pc_deduction = $user->cards->sum('expired_pc');

                // Filter and expire
                $user->cards->each(function ($card) use ($user) {

                    if ($card->status == 0)
                        $this->releasePc($card, $user->id);

                    $this->clearPc($card->expired_pc, $user->id, $card->id);

                    $card = $card->fresh();
                    $card->status = 2;
                    $card->save();
                });


                return $user;
            });
    }

    public function releasePc($card, $userId)
    {
        if ($card->pc > 0)
            $this->transactions->addTransaction(0, $userId, $card->pc, 0, 11, $card->order->id);
    }

    public function clearPc($amount, $userId, $cardId)
    {
        if ($amount > 0){
            $this->transactions->addTransaction($userId, 0, $amount, 0, 20, $cardId);
            $this->collectedPc += $amount;
        }
    }

}