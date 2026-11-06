<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\FwUserNodeRepository;
use App\Entities\FwUserNode;
use App\Validators\FwUserNodeValidator;

/**
 * Class FwUserNodeRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class FwUserNodeRepositoryEloquent extends BaseRepository implements FwUserNodeRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return FwUserNode::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
