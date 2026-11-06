<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\ProductVariationRepository;
use App\Entities\ProductVariation;
use App\Validators\ProductVariationValidator;

/**
 * Class ProductVariationRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ProductVariationRepositoryEloquent extends BaseRepository implements ProductVariationRepository
{

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return ProductVariation::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

    public function setSearchable($searchable)
    {
        $this->fieldSearchable = $searchable;
    }
}
