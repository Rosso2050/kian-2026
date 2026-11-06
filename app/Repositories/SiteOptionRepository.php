<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface SiteOptionRepository.
 *
 * @package namespace App\Repositories;
 */
interface SiteOptionRepository extends RepositoryInterface
{
    public function getOption($option);
}
