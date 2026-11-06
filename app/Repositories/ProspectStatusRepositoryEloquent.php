<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\ProspectStatusRepository;
use App\Entities\FollowerStatus;
use App\Validators\ProspectStatusValidator;

/**
 * Class ProspectStatusRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ProspectStatusRepositoryEloquent extends BaseRepository implements ProspectStatusRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return FollowerStatus::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
