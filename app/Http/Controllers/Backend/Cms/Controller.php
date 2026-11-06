<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 17:06
 */

namespace App\Http\Controllers\Backend\Cms;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Support\Facades\View;

class Controller extends BaseController
{
    protected $repository;
    protected $breadcrumbs = [];
    protected $viewPrefix = 'backend.cms.';

    protected $filters = [
        'with_purchase_credit' => 'App\Criteria\Finance\Customer\BalanceCriteria',
        'with_product_code' => 'App\Criteria\Finance\Customer\PurchasedProductCriteria',
        'ESMC_course_takers' => 'App\Criteria\Finance\Customer\BoughtProductCodeESMC',
//        'with_inactive_ultp_package' => 'App\Criteria\Finance\Customer\InactiveCardsCriteria'
    ];

    public function __construct()
    {
        $this->breadcrumbs([
            'title' => 'Customer Management',
            'url' => route('be.cms.index')
        ]);

        View::share('menu', $this->makeMenu('cms.menu.build'));
        View::share('search_filters', $this->filters);

        View::share('navbarTitle', 'Customer Management');
    }

    public function breadcrumbs($breadcrumbs = [])
    {
        array_push($this->breadcrumbs, $breadcrumbs);
        return $this->breadcrumbs;
    }

    protected function parseFilters($filterSlugs)
    {
        $filters = [];

        foreach ($filterSlugs as $filterSlug) {
            if ($filterSlug == 'with_purchase_credit')
                array_push($filters, new $this->filters[$filterSlug]('pc', ['>', 0]));
            elseif ($filterSlug == 'with_product_code')
                array_push($filters, new $this->filters[$filterSlug]('ultp'));
            else
                array_push($filters, new $this->filters[$filterSlug]);
        }

        return $filters;
    }

    protected function applyFilters($filters)
    {
        if (!$filters)
            return [];

        $criteria = $this->parseFilters($filters);

        if (count($criteria) == 0)
            return [];

        foreach ($criteria as $criterion)
            $this->repository->pushCriteria($criterion);

        return $filters;
    }

}