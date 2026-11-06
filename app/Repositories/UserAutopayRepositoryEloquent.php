<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\UserAutopayRepository;
use App\Entities\UserAutopay;
use App\Validators\UserAutopayValidator;

/**
 * Class UserAutopayRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class UserAutopayRepositoryEloquent extends BaseRepository implements UserAutopayRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return UserAutopay::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
