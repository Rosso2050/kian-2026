<?php

namespace App\Repositories;

use App\Entities\Product;
use App\Entities\Transaction;
use App\Entities\UserAutopay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\OrderRepository;
use App\Entities\Order;
use App\Validators\OrderValidator;

/**
 * Class OrderRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class OrderRepositoryEloquent extends BaseRepository implements OrderRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Order::class;
    }

    /**
     * @param Model $user
     * @param Collection $items
     * @param string $address
     * @param int $state_id
     * @param int $status
     * @param int $type
     * @return Order
     */
    public function createUserOrder($user, $items, $address,$country_id,$city_id, $status , $type ,$mobile,$other_person_name,$other_person_mobile,$suit_hours)
    {
        $publicId = rand(1000000, 9999999);

        // Resolve buyer country group, currency, and commission plan snapshot
        $countryGroupService = app(\App\Services\CountryGroupService::class);
        $currencyService = app(\App\Services\CurrencyService::class);
        $commissionPlanService = app(\App\Services\CommissionPlanService::class);

        $userGroup = $countryGroupService->getUserCountryGroup($user);
        $currencyCode = $userGroup ? $userGroup->effective_wallet_currency_code : 'EGP';
        $plan = $commissionPlanService->getActivePlanForGroup($userGroup);

        $rateToEgp = 1.0;
        $currencyModel = $currencyService->findByCode($currencyCode);
        if ($currencyModel && (float)$currencyModel->exchange_rate_to_egp > 0) {
            $rateToEgp = (float)$currencyModel->exchange_rate_to_egp;
        }

        $orderTotal = (float) $items->sum(function ($it) {
            return $it['total_price'] ?? ($it['price'] * $it['quantity']);
        });

        $order = $user
            ->orders()->create([
                'public_id' => $publicId,
                'address' => $address,
                'country_id' => $country_id,
                'city_id' => $city_id,
                'status' => $status,
                'type' => $type,
                'mobile' => $mobile,
                'other_person_name' => $other_person_name,
                'other_person_mobile' => $other_person_mobile,
                'suit_hours' => $suit_hours,
                'buyer_country_group_id' => $userGroup ? $userGroup->id : null,
                'order_currency_code' => $currencyCode,
                'commission_plan_id' => $plan ? $plan->id : null,
                'exchange_rate_to_egp' => $rateToEgp,
                'order_total' => $orderTotal,
                'order_total_egp' => round($orderTotal * $rateToEgp, 4),
            ]);

        $regionalPricingService = app(\App\Services\RegionalPricingService::class);

        $items->each(function ($item) use ($order,$user,$address,$country_id,$city_id,$type,$mobile,$other_person_name,$other_person_mobile,$suit_hours, $currencyCode, $rateToEgp, $userGroup, $regionalPricingService) {
            $pricing = $regionalPricingService->getPricing($item['product'], $userGroup);
            $price = (float) $item['price'];

            $order->items()->create([
                'product_id' => $item['product']->id,
                'variation_id' => $item['variation']->id,
                'quantity' => $item['quantity'],
                'price' => $price,
                'bv' => $item['bv'],
                'pc' => $item['product']->product_cashback,
                'currency_code' => $currencyCode,
                'price_egp' => round($price * $rateToEgp, 4),
                'group_pricing_id' => $pricing ? $pricing->id : null,
                'bv_earned' => $item['bv'],
            ]);
        });

        return $order;

    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

}
