<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\NodeBvMorphRepository;
use App\Entities\NodeBvMorph;
use App\Validators\NodeBvMorphValidator;

/**
 * Class NodeBvMorphRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class NodeBvMorphRepositoryEloquent extends BaseRepository implements NodeBvMorphRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return NodeBvMorph::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
