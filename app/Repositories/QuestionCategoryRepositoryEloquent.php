<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\QuestionCategoryRepository;
use App\Entities\QuestionCategory;
use App\Validators\QuestionCategoryValidator;

/**
 * Class QuestionCategoryRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class QuestionCategoryRepositoryEloquent extends BaseRepository implements QuestionCategoryRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return QuestionCategory::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
