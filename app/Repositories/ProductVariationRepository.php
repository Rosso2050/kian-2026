<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface ProductVariationRepository.
 *
 * @package namespace App\Repositories;
 */
interface ProductVariationRepository extends RepositoryInterface
{
    public function setSearchable($searchable);
}
