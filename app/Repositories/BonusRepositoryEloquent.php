<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\BonusRepository;
use App\Entities\Bonus;
use App\Validators\BonusValidator;

/**
 * Class BonusRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class BonusRepositoryEloquent extends BaseRepository implements BonusRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Bonus::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
