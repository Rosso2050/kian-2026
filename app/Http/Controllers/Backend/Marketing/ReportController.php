<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/15/18
 * Time: 12:45 PM
 */

namespace App\Http\Controllers\Backend\Marketing;

use App\Entities\OrderItem;
use App\Repositories\CategoryRepository;
use App\Repositories\ShopRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $shop;
    protected $category;

    /*
     * Marketing Reports
     * - Binary Sales
     * - Retail Sales
     * */
    public function __construct(
        ShopRepository $shopRepository,
        CategoryRepository $categoryRepository
    )
    {
        parent::__construct();

        $this->shop = $shopRepository;
        $this->category = $categoryRepository;
    }

    /*
     * User should monitor selling performance.
     * With Filters:
     * - Shop
     * - Binary/Retail
     * - Category
     * - Date
     * */
    public function sales(Request $request)
    {
        # Prepare Page
        $breadcrumbs = $this->breadcrumbs();

        # Prepare Filter data
        $shops = $this->shop
            ->all()
            ->reject(function ($item) {
                return $item->id == 15;
            });

        $categories = $this->category
            ->getCategoriesList()
            ->get('subCategories')
            ->reject(function ($item) {
                return $item->products_count === 0;
            })
            ->sortByDesc('products_count');

        // Prepare Categories
        if ($request->has('categories'))
            $categories->each(function ($item) use ($request) {
                $item->selected = in_array($item->id, $request->categories);
            });
        else
            $categories->each(function ($item) {
                $item->selected = true;
            });

        // Prepare Shops
        if ($request->has('shops'))
            $shops->each(function ($item) use ($request) {
                $item->selected = in_array($item->id, $request->shops);
            });
        else
            $shops->each(function ($item) {
                $item->selected = true;
            });

        $customerTypes = [
            1 => 'Binary',
            2 => 'Retail',
            0 => 'Both'
        ];

        $selectedCustomerType = $request->has('customerType') ?
            $request->get('customerType') : 0;

        # Prepare Search

        //Prepare dates
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if ($request->has('start_date') && $request->has('end_date'))
            $dates = [
                Carbon::createFromTimestamp($request->start_date)->startOfDay(),
                Carbon::createFromTimestamp($request->end_date)->endOfDay()
            ];

        # End Prepare Search

        # Search
        $model = OrderItem::with(['product', 'variation'])
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('transactions', 'transactions.affecting', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereBetween('orders.timestamp', $dates)
            ->whereIn('transactions.type', [3])
            ->orderBy('order_items.id', 'desc');

        # Filter by Shop
        if ($request->has('shops'))
            $model->whereIn('order_items.shop_id', $request->shops);

        $admins = [1107, 7378, 8703];

        # Filter by customer type
        if ($selectedCustomerType == 2)
            $model
                ->where([['cashAmount', '>=', 0]])
                ->whereIn('orders.user_id', $admins);
        elseif ($selectedCustomerType == 1)
            $model
                ->where([['cashAmount', '>=', 0], ['bvAmount', '<=', 0]])
                ->whereNotIn('orders.user_id', $admins);

        # Filter by Categories
        if ($request->has('categories') && count($request->categories) > 0) {
            $model
                ->whereIn('products.product_cat', $request->categories);

        }


        $totals = (clone $model)
            ->selectRaw("
             Sum(`bv`  * `quantity`) as bv,
             Sum(`price` * `quantity`) as em,
             Sum(`quantity`) as quantity
             ");

        $categoriesSales = (clone $model)
            ->groupBy(['products.product_cat'])
            ->selectRaw("
             products.product_cat,
             COUNT(1) as sales,
             Sum(`bv`  * `quantity`) as bv,
             Sum(`price` * `quantity`) as em,
             Sum(`quantity`) as quantity
             ")->get()
            ->each(function ($item) {
                $category = $this->category->with('parent')->find($item->product_cat);
                $item->name = $category->name;
                $item->parent = $category->getRelation('parent');
            });

        $orderItems = $model
            ->paginate();

        return view($this->viewPrefix . 'reports.sales')
            // Page
            ->with('title', 'Sales Report')
            ->with('breadcrumbs', $breadcrumbs)
            // Filters
            ->with('shops', $shops)
            ->with('categories', $categories)
            ->with('filter_dates', $dates)
            ->with('filter_customer_type', $selectedCustomerType)
            ->with('customer_types', $customerTypes)
            // DataSet
            ->with('orderItems', $orderItems->appends($request->except('page')))
            ->with('category_sales', $categoriesSales)
            ->with('totals', $totals->first());
    }
}