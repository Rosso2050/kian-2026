<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\ShopRepository;
use App\Entities\Shop;
use App\Validators\ShopValidator;

/**
 * Class ShopRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ShopRepositoryEloquent extends BaseRepository implements ShopRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Shop::class;
    }


    public function getCategoriesList($shop, $withHidden = false)
    {
        $variations = collect();

        $variations->put('subCategories', $shop
            ->categories()
            ->with('parent')
            ->subCategories()
            ->get());

        $roots = collect();
        $variations->get('subCategories')->each(function ($value) use ($roots) {
           $parent = $value->getRelation('parent');
            if (!$roots->has($parent->id))
                $roots->put($parent->id, $parent);
        });
        $variations->put('roots', $roots);

        if ($withHidden)
            $variations->put('hidden', $shop
                ->categories()
                ->hidden()
                ->get());
        else
            $variations->put('hidden', collect());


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
