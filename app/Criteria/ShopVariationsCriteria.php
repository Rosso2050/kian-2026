<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 10/11/18
 * Time: 7:09 PM
 */

namespace App\Criteria;


use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ShopVariationsCriteria implements CriteriaInterface
{
    protected $shop;
    protected $category_id;
    protected $featured_only;

    public function __construct($shop, $category_id=false, $featured_only=false)
    {
        $this->shop = $shop;
        $this->category_id= $category_id;
        $this->featured_only= $featured_only;
    }

    /**
     * Apply criteria in query repository
     *
     * @param Model $model
     * @param RepositoryInterface $repository
     *
     * @return mixed
     */
    public function apply($model, RepositoryInterface $repository)
    {
         $model->join('products', 'products.id', '=', 'product_variations.product_id')
            ->where('products.hide', 0)
            ->where('products.shop_id', $this->shop->id);

         if($this->category_id)
             $model->where('products.product_cat', $this->category_id);

        if($this->featured_only)
            $model->whereHas('featured');

         return $model;
    }
}