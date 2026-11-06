<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\UserNodeDSRepository;
use App\Entities\UserNodeDS;
use App\Validators\UserNodeDSValidator;

/**
 * Class UserNodeDSRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class UserNodeDSRepositoryEloquent extends BaseRepository implements UserNodeDSRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return UserNodeDS::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
