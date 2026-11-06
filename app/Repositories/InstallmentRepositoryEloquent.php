<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\InstallmentRepository;
use App\Entities\Finance\Installment;
use App\Validators\InstallmentValidator;

/**
 * Class InstallmentRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class InstallmentRepositoryEloquent extends BaseRepository implements InstallmentRepository
{

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Installment::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
