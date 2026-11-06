<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\SiteOptionRepository;
use App\Entities\SiteOption;
use App\Validators\SiteOptionValidator;

/**
 * Class SiteOptionRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class SiteOptionRepositoryEloquent extends BaseRepository implements SiteOptionRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return SiteOption::class;
    }

    public function getOption($option)
    {
        return $this->findByField('option', $option)
            ->first();
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

}
