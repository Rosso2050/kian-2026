<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\VlfRepository;
use App\Entities\Vlf;
use App\Validators\VlfValidator;

/**
 * Class VlfRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class VlfRepositoryEloquent extends BaseRepository implements VlfRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Vlf::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
