<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\FwNodeBvRepository;
use App\Entities\FwNodeBv;
use App\Validators\FwNodeBvValidator;

/**
 * Class FwNodeBvRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class FwNodeBvRepositoryEloquent extends BaseRepository implements FwNodeBvRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return FwNodeBv::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
