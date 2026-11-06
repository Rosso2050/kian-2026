<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\ExpectedMemberRepository;
use App\Entities\Follower;
use App\Validators\ExpectedMemberValidator;

/**
 * Class ExpectedMemberRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ExpectedMemberRepositoryEloquent extends BaseRepository implements ExpectedMemberRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Follower::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
