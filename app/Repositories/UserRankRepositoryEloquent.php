<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\UserRankRepository;
use App\Entities\UserRank;
use App\Validators\UserRankValidator;

/**
 * Class UserRankRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class UserRankRepositoryEloquent extends BaseRepository implements UserRankRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return UserRank::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
