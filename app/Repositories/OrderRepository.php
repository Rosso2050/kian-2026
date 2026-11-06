<?php

namespace App\Repositories;

use App\Entities\Order;
use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface OrderRepository.
 *
 * @package namespace App\Repositories;
 */
interface OrderRepository extends RepositoryInterface
{
    /**
     * @param $user
     * @param $items
     * @param string $address
     * @param int $state_id
     * @param int $status
     * @param int $type
     * @return Order
     */
    public function createUserOrder($user,
                                    $items,
                                    $address,
                                    $country_id,
                                    $city_id,
                                    $status ,
                                    $type ,
                                    $mobile,
                                    $other_person_name,
                                    $other_person_mobile,
                                    $suit_hours
    );
}
