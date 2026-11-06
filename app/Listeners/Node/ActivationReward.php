<?php

namespace App\Listeners\Node;

use App\Entities\Transaction;
use App\Events\NodeActivated;
use App\Repositories\PromoRepository;
use App\Repositories\TransactionRepository;
use App\Models\Promo\VIP1VIP2DirectCommission;
use Carbon\Carbon;

class ActivationReward
{
    protected $type;

    protected $promoClasses = [
        1 => 'App\Models\Promo\DoubleDirectCommissionPromo',
        2 => 'App\Models\Promo\DiamondDirectCommissionPromo',
        3 => 'App\Models\Promo\FourDiamond1000Promo',
        4 => 'App\Models\Promo\DiamondPlus1000Promo',
        5 => 'App\Models\Promo\ArabesqueDirectCommissionPromo',

        // Product Specific Cashback
        6 => 'App\Models\Promo\VIP1VIP2DirectCommission',
        7 => 'App\Models\Promo\HalfDirectCommissionPromo',
        8 => 'App\Models\Promo\DoubleDirectEveryTwoPromo',
        9 => 'App\Models\Promo\VariableGiftPromo'
    ];

    // Repositories
    protected $transaction;
    protected $promo;
    public $exception_packages = [
        1050 => ['BPP', 'MHAL210', 'MHAL180'],
        900 => ['BPP2'],
        600 => ['BPP3']
    ];
    public $custom_dc = [
        300 => ['DRMI'],
        900 => ['DRMIII'],
        1500 => ['DRMV'],
        2100 => ['DRMVII'],
    ];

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
    public function handle(NodeActivated $event)
    {
        $node = $event->node;
        $user = $node->user;
        $referrer = $user->referrer;
        $package = $event->package;


        if ($event->package==6)
            return;

        if (!$this->isEligible($user))
            return;

        $amount = 0;
        if ($node->type == 1) {
            $amount = $node->activation_package['dc'];
        }
        $checkHasExceptionPackage = false;
        if ($referrer) {
            //TODO  check if has (((Exception Packages (BPP) and DC =0 ))) to Get reward
            foreach ($this->exception_packages as $key_reward => $exception_product_codes) {
                if ($this->checkHasExceptionPackage($user, $exception_product_codes)) {
                    $amount = $key_reward;
                    $checkHasExceptionPackage = true;
                }
            }
        } else {
            return;
        }

        if ($amount == 0)
            return;
        $cashback_id = $user->getTransactionIdByKey('direct_commission');
        if ($checkHasExceptionPackage == true || $node->type == 1) {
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

        if ($referrer && $amount > 0) {

            $product = $user->products()->with('product')->first()->product;

            $code = $product->product_code;
            $amount = $this->check_custom_product_dc($amount, $code);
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
//                commission_taxes($amount, $referrer->id);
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

    public function check_custom_product_dc($amount, $package)
    {
        foreach ($this->custom_dc as $key_reward => $codes) {
            if (in_array($package, $codes)) {
                return $key_reward;
            }
        }
        return $amount;
    }

    public function checkHasExceptionPackage($user, $exception_prroduct_codes)
    {
        if ($user
                ->products()
                ->where('DC', 0)
                ->with('product')
                ->groupBy(['product_id'])
                ->whereHas('product', function ($q) use ($exception_prroduct_codes) {
                    $q->whereIn('product_code', $exception_prroduct_codes);
                })
                ->count() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public
    function checkHasDC($user)
    {
        if ($user
                ->products()
                ->where('DC', 0)
                ->with('product')
                ->groupBy(['product_id'])
                ->whereHas('product', function ($q) {
                    $q->whereIn('product_type', [1,2]);
                })
                ->count() > 0) {
            return true;
        } else {
            return false;
        }
    }

    private function isEligible($user)
    {

        $products = $user->products()
            ->groupBy(['product_id'])
            ->whereHas('product', function ($q) {
                $q->hasMetaProperties();
            })
            ->get()
            ->map(function ($orderItem) {
                return $orderItem->product;
            })
            ->reject(function ($product) {
                return $product && !$product->hasMetaProperty('no_direct');
            });

        return $products->count() == 0;
    }
}
