<?php

namespace App\Listeners\Node;

use App\Entities\Transaction;
use App\Events\AddedTrackingCenter;
use App\Models\Promo\VIP1VIP2DirectCommission;
use App\Repositories\PromoRepository;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;

class TCActivationReward extends ActivationReward
{
    protected $type;

    protected $promoClasses = [
        1 => 'App\Models\Promo\DoubleDirectCommissionPromo',
        2 => 'App\Models\Promo\DiamondDirectCommissionPromo',
        3 => 'App\Models\Promo\FourDiamond1000Promo',
        4 => 'App\Models\Promo\DiamondPlus1000Promo',
//        5 => 'App\Models\Promo\ArabesqueDirectCommissionPromo',

        // Product Specific Cashback
        6 => 'App\Models\Promo\VIP1VIP2DirectCommission',
        7 => 'App\Models\Promo\HalfDirectCommissionPromo'
    ];

    // Repositories
    protected $transaction;
    protected $promo;

    /**
     * Create the event listener.
     *
     * @param TransactionRepository $transactionRepository
     * @param PromoRepository $promoRepository
     */
    public function __construct(
        TransactionRepository $transactionRepository,
        PromoRepository       $promoRepository
    )
    {
        $this->transaction = $transactionRepository;
        $this->promo = $promoRepository;
    }

    /**
     * Handle the event.
     *
     * @param NodeActivated $event
     * @return void
     */
    public $exception_packages = [
        1050 => ['BPP', 'MHAL210', 'MHAL180'],
        900 => ['BPP2'],
        600 => ['BPP3']
    ];

    public function handle(AddedTrackingCenter $event)
    {
        $node = $event->node;
        $user = $node->user;
        $referrer = $user->referrer;
        $package = $event->package;

        if (!$this->isEligible($user))
            return;
        //TODO Amount = 0 because TC would  get DC from BPP ONLY
        $amount = 0;
        $checkHasExceptionPackage = false;
        if ($referrer) {
            //TODO  check if has (((Exception Packages (BPP) and DC =0 ))) to Get reward
            foreach ($this->exception_packages as $key_reward => $exception_product_codes) {
                if ($this->checkHasExceptionPackage($user, $exception_product_codes)) {
                    $amount = $key_reward;
                    $checkHasExceptionPackage = true;
                }
            }

            if ($checkHasExceptionPackage == true) {
                foreach ($this->promoClasses as $promoClass) {
                    $promo = app()
                        ->makeWith($promoClass, [
                            'user' => $referrer,
                            'directCommission' => $amount,
                            'payload' => ['package' => $package, 'user' => $user]
                        ]);
                    if ($promo->verify()) {
                        if ($amount < $promo->reward()) {
                            $amount = $promo->reward();
                        }
                    }
                }
            }
            if ($amount == 0)
                return;
            $cashback_id = $user->getTransactionIdByKey('direct_commission');
            if ($referrer && $amount > 0) {


//                $referrer_DC = Transaction::where('toId', $referrer->id)->where('type', 8)->whereBetween('timestamp', ['2020-05-23 14:30:00', '2020-05-25 16:00:00'])->where('cashAmount', '>=', 300)->count();
//                $user_order_count = Transaction::where('fromId', $user->id)->where('type', 3)->whereBetween('timestamp', ['2020-11-28 15:00:00', '2020-12-01 16:00:00'])->count();
//                if ($user_order_count > 0) {
//                    if ($referrer_DC < 1) {
//                        $amount = $amount * 1.5;
//                    } elseif ($referrer_DC == 1) {
//                        $this_DC = Transaction::where('toId', $referrer->id)->where('type', 8)->whereBetween('timestamp', ['2020-05-23 14:30:00', '2020-05-25 16:00:00'])->where('cashAmount', '>=', 300)->first();
//                        $amount = ($amount * 2) + $this_DC->cashAmount/3;
//                    }else{
//                        $amount =$amount * 2;
//                    }
//                }
                $product = $user->products()->with('product')->first()->product;
                if ($amount == 300 && $product->product_code != 'DRMI') {
                    $amount = ($product->product_bv * 5);
                }
                $check = Transaction::where('type', 8)->where('fromId', $user->id)->where('toId', $referrer->id)->count();
                if ($check == 0) {
                    if (!in_array($amount, [300, 500, 1500, 2100])) {
                        $recent = Transaction::where('type', 8)->where('timestamp', '>', '2022-02-22')->where('toId', $referrer->id)->count();

                        $this->transaction->addTransaction(0, $user->id, $this->get_cash_back($amount), 0, 7, 'PromoTwince_1');
                        $this->transaction->addTransaction( $user->id,0, $this->get_cash_back($amount), 0, 1, 'PromoTwince_2');
                        $this->transaction->addTransaction( 0,$user->id, $this->get_cash_back($amount), 0, 11, 'PromoTwince_3');
                        if ($recent > 0) {
                            if ($recent == 1) {
                                $amount = $amount * 2;
                            } elseif ($recent == 2) {
                                $amount = $amount * 2.5;
                            } elseif ($recent == 3) {
                                $amount = $amount * 3;
                            }
                        } else {
                            $amount = $amount * 1.5;
                        }
                    }
                    $this->transaction
                        ->addTransaction($user->id, $referrer->id, $amount, 0, $cashback_id, $node->id);
                    $this->transaction->addTransaction(
                        $referrer->id,
                        -3,
                        $amount,
                        0,
                        1,
                        Carbon::now()->addDays(14)->toDateString()
                    );
                    VIP1VIP2DirectCommission::assign_as_had_DC($user);
                    commission_taxes($amount, $referrer->id);
                }
            }
        }
    }

    public function get_cash_back($amount)
    {
        $cash_back = 0;
        switch ($amount) {
            case 150:
            {
                $cash_back = 150;
                break;
            }
            case 1050:
            {
                $cash_back = 1500;
                break;
            }
            case 450:
            {
                $cash_back = 300;
                break;
            }
        }
        return $cash_back;
    }
    private
    function isEligible($user)
    {
        $products = $user->products()

            ->whereHas('product', function ($q) {
                $q->hasMetaProperties();
            })
            ->get()
            ->groupBy(['product_id'])
            ->map(function ($orderItem) {
                return $orderItem->product;
            })
            ->reject(function ($product) {
                return $product && !$product->hasMetaProperty('no_direct');
            });

        return $products->count() == 0;
    }
}
