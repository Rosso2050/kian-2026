<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\TransactionTypeRepository;
use App\Entities\TransactionType;
use App\Validators\TransactionTypeValidator;

/**
 * Class TransactionTypeRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class TransactionTypeRepositoryEloquent extends BaseRepository implements TransactionTypeRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return TransactionType::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
