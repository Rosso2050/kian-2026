<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\ProspectDistRepository;
use App\Entities\FollowerDist;
use App\Validators\ProspectDistValidator;

/**
 * Class ProspectDistRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ProspectDistRepositoryEloquent extends BaseRepository implements ProspectDistRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return FollowerDist::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
