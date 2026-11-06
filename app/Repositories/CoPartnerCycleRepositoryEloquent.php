<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\CoPartnerCycleRepository;
use App\Entities\CoPartnerCycle;
use App\Validators\CoPartnerCycleValidator;

/**
 * Class CoPartnerCycleRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class CoPartnerCycleRepositoryEloquent extends BaseRepository implements CoPartnerCycleRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return CoPartnerCycle::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
