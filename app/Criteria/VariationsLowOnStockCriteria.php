<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 10/11/18
 * Time: 7:09 PM
 */

namespace App\Criteria;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class VariationsLowOnStockCriteria implements CriteriaInterface
{
    protected $minimum;

    public function __construct($minimum = false)
    {
        $this->minimum = $minimum;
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

        $query = $model
            ->selectRaw('`product_variations`.*,`products`.*, `products`.id as product_id,`product_variations`.id as id,
            COALESCE(SUM(stock_in),0) as stock, COALESCE(SUM(quantity),0) as sold, (COALESCE(SUM(stock_in), 0) - COALESCE(SUM(quantity),0)) as remaining')
            ->leftJoin(DB::raw('(SELECT `variation_id` as stock_variation_id, SUM(`stock_in`) as stock_in FROM `product_stock` GROUP BY `stock_variation_id`) AS a')
                , function ($join) {
                    $join->on('a.stock_variation_id', '=', 'product_variations.id');
                })
            ->leftJoin(DB::raw('(SELECT `variation_id` as orders_variation_id, SUM(`quantity`) as quantity FROM `order_items` GROUP BY `orders_variation_id`)AS b')
                , function ($join) {
                    $join->on('b.orders_variation_id', '=', 'product_variations.id');
                })
            ->groupBy('product_variations.id');

        if ($this->minimum !== false)
            $query->havingRaw('(SUM(stock_in) - SUM(quantity)) = ?', [$this->minimum]);

        return $query;
        // todo add having remaining query;

    }
}