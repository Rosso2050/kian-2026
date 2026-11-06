<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\UserRankConditionRepository;
use App\Entities\UserRankCondition;
use App\Validators\UserRankConditionValidator;

/**
 * Class UserRankConditionRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class UserRankConditionRepositoryEloquent extends BaseRepository implements UserRankConditionRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return UserRankCondition::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
