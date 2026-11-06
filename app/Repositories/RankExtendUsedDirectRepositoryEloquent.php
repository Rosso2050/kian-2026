<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\RankExtendUsedDirectRepository;
use App\Entities\RankExtendUsedDirect;
use App\Validators\RankExtendUsedDirectValidator;

/**
 * Class RankExtendUsedDirectRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class RankExtendUsedDirectRepositoryEloquent extends BaseRepository implements RankExtendUsedDirectRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return RankExtendUsedDirect::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
