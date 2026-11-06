<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\ProductMetaPropertyRepository;
use App\Entities\ProductMetaProperty;
use App\Validators\ProductMetaPropertyValidator;

/**
 * Class ProductMetaPropertyRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ProductMetaPropertyRepositoryEloquent extends BaseRepository implements ProductMetaPropertyRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return ProductMetaProperty::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
