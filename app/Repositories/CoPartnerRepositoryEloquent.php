<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\CoPartnerRepository;
use App\Entities\CoPartner;
use App\Validators\CoPartnerValidator;

/**
 * Class CoPartnerRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class CoPartnerRepositoryEloquent extends BaseRepository implements CoPartnerRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return CoPartner::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
