<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface ShopRepository.
 *
 * @package namespace App\Repositories;
 */
interface ShopRepository extends RepositoryInterface
{
    public function getCategoriesList($shop, $withHidden=true);
}
