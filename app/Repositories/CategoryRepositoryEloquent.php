<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\CategoryRepository;
use App\Entities\Category;
use App\Validators\CategoryValidator;

/**
 * Class CategoryRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class CategoryRepositoryEloquent extends BaseRepository implements CategoryRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Category::class;
    }

    public function getShopCategoriesList($shop, $withHidden = false)
    {
        $variations = collect();

        $variations->put('roots', $shop
            ->categories()
            ->roots()
            ->get());

        $variations->put('hidden', $shop
            ->categories()
            ->hidden()
            ->get());

        $variations->put('subCategories', $shop
            ->categories()
            ->subCategories()
            ->with('parent')
            ->withCount('products')
            ->get());

        return $variations;
    }

    public function getCategoriesList($withHidden = false, $shop = false)
    {
        $variations = collect();

        $variations->put('roots', $this
            ->model
            ->roots()
            ->get());

        $variations->put('hidden', $this
            ->model
            ->hidden()
            ->get());

        $variations->put('subCategories', $this
            ->model
            ->subCategories()
            ->with('parent')
            ->withCount('products')
            ->get());

        return $variations;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

}
