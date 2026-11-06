<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\OrderItem;
use App\Entities\Shop;
use App\Entities\User;
use App\Entities\UserNode;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use App\Repositories\ShopRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class ShopController extends Controller
{
    protected $shop;
    protected $perms;
    protected $role;

    public function __construct(
        ShopRepository $shopRepository,
        PermissionRepository $permissionRepository,
        RoleRepository $roleRepository
    )
    {
        $this->shop = $shopRepository;
        $this->perms = $permissionRepository;
        $this->role = $roleRepository;
    }

    public function index()
    {
        View::share('menu', $this->alphaAdminMenu());

        $shops = $this->shop
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->all();
        $perms = $this->perms->with('users')->findWhere([
            ['permKey', 'LIKE', 'access_shop_%']
        ]);


        $shops->each(function ($item) use ($perms) {
            $row = $perms
                ->where('permKey', 'access_shop_' . $item->id);
            if ($row->count() > 0)
                $item->users = $row->first()->users;
        });


        return view('system.shops.index')
            ->with('title', 'Shops')
            ->with('shops', $shops);

    }

    public function add()
    {
        View::share('menu', $this->alphaAdminMenu());

        return view('system.shops.add')
            ->with('title', 'Add Shop');
    }

    public function create(Request $request)
    {
        $perm_prefix = 'access_shop_';
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_ar' => 'required'
        ]);

        if ($validator->fails())
            return redirect()->back()->withErrors($validator);

        $slug = str_slug($request->name, '_');

        $shop = $this->shop->create([
            'name' => $request->name,
            'slug' => $slug,
            'status' => $request->status,
            'order' => 99
        ]);

        if ($shop) {
            // Add Translation
            $shop->{'name:ar'} = $request->name_ar;
            $shop->save();

            $this->perms->create([
                'permKey' => $perm_prefix . $shop->id,
                'permName' => 'Access ' . $shop->name . 'Shop'
            ]);

            return redirect()->to(route('super_admin.shops.index'))
                ->withAlertSuccess('Shop Created!');

        } else
            return redirect()->back()->withAlertDanger('Error creating shop!');
    }

    public function addShopAdmin($shop_id)
    {
        View::share('menu', $this->alphaAdminMenu());

        $shop = $this->shop->find($shop_id);

        return view('system.shops.add_admin')
            ->with('shop', $shop)
            ->with('title', 'Create Admin for ' . $shop->name);
    }

    public function createShopAdmin(Request $request, $shop_id)
    {

        $perm_prefix = 'access_shop_';
        $userRepo = app(UserRepository::class);

        $shop = $this->shop->find($shop_id);
        $role = $this->role->find(3);

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|min:5',
            'email' => 'required|email|unique:users',
            'ref_id' => 'required|unique:users|min:5',
            'mobile' => 'required',
            'password' => 'required|confirmed'
        ]);

        if ($validator->fails())
            return redirect()->back()->withErrors($validator);

        // Check perms
        $perm = $this->perms->with('users')->findWhere([
            ['permKey', '=', 'access_shop_' . $shop->id]
        ])
            ->first();

        if (!$perm)
            $perm = $this->perms->create([
                'permKey' => $perm_prefix . $shop->id,
                'permName' => 'Access ' . $shop->name . 'Shop'
            ]);

        $user = $userRepo->create($request->except('password') + [
                'password' => bcrypt($request->password),
                'pin' => '-',
                'referrer_id' => 0,
                'cash' => 0,
                'products' => '',
                'gender' => 1,
                'national_id' => '0000',
                'heir_name' => '',
                'heir_relationship' => '',
                'type' => 1,
                'team_id' => 1,
                'timestamp' => Carbon::now()
            ]);

        if ($user) {

            $user->roles()->attach($role);
            $user->specialPermissions()->attach($perm, ['value' => 1]);

            return redirect()->to(route('super_admin.shops.index'))
                ->withAlertSuccess('Admin added.');

        } else
            return redirect()->back()->withAlertDanger('Error adding admin.');

    }

    public function edit($shop_id)
    {
        View::share('menu', $this->alphaAdminMenu());
        $shop = $this->shop->find($shop_id);

        return view('system.shops.edit')
            ->with('shop', $shop)
            ->with('title', 'Edit ' . $shop->name);
    }

    public function update(Request $request, $shop_id)
    {
        $shop = $this->shop->find($shop_id);

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_ar' => 'required',
            'status' => 'required'
        ]);

        if ($validator->fails())
            return redirect()->back()->withErrors($validator);

        $shop->name = $request->name;
        $shop->{'name:ar'} = $request->name_ar;
        $shop->status = $request->status;

        if ($shop->save())
            return redirect()->to(route('super_admin.shops.index'))
                ->withAlertSuccess('Shop Updated.');
        else
            return redirect()->back()
                ->withAlertDanger('Error updating.');
    }

    public function salesReport(Request $request, $shop_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $breadcrumbs = $this->breadcrumbs($shop);
        $without_admins = true;

        $admins = [1107, 7378, 8703];

//        debug($request->all());

        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if ($request->has('start_date') && !$request->has('without_admins'))
            $without_admins = false;

        if ($request->has('start_date') && $request->has('end_date'))
            $dates = [
                Carbon::createFromTimestamp($request->start_date)->startOfDay(),
                Carbon::createFromTimestamp($request->end_date)->endOfDay()
            ];


        $breadcrumbs[] = [
            'title' => 'Reports',
            'url' => '#'
        ];

        /*
         * todo fix the order_items table with timestamps and orders with order_type to speed up query a little bit..
         * */

        $model = OrderItem::with(['product', 'variation'])
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('transactions', 'transactions.affecting', '=', 'order_items.order_id')
            ->where('order_items.shop_id', $shop->id)
            ->whereBetween('orders.timestamp', $dates)
            ->whereIn('transactions.type', [3])
            ->orderBy('order_items.id', 'desc');


        if ($without_admins)
            $model
                ->where([['cashAmount', '>', 0], ['bvAmount', '<=', 0]])
                ->whereNotIn('orders.user_id', $admins);

        $totals = (clone $model)
            ->selectRaw("
             Sum(`bv`  * `quantity`) as bv,
             Sum(`price` * `quantity`) as em,
             Sum(`quantity`) as quantity
             ");

        $orderItems = $model
            ->paginate(100);


        return view('backend.shop.reports.sales')
            ->with('orderItems', $orderItems->appends($request->except('page')))
            ->with('totals', $totals->first())
            ->with('queryDates', $dates)
            ->with('without_admins', $without_admins)
            ->with('shop', $shop)
            ->with('breadcrumbs', $breadcrumbs)
            ->with('menu', $this->shopMenu($shop_id))
            ->with('title', 'Sales Report');
    }

    public function costReport(Request $request, $shop_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $breadcrumbs = $this->breadcrumbs($shop);

        $breadcrumbs[] = [
            'title' => 'Reports',
            'url' => '#'
        ];

        $model = $shop->products()
            ->with(['stock', 'orders'])
            ->where('hide', 0);

        $sum = clone($model);
        $products = $model->paginate();

        return view('backend.shop.reports.cost')
            ->with('products', $products)
            ->with('model', $sum)
            ->with('shop', $shop)
            ->with('breadcrumbs', $breadcrumbs)
            ->with('menu', $this->shopMenu($shop_id))
            ->with('title', 'Cost Report');
    }

    private function breadcrumbs($shop)
    {
        return [
            [
                'title' => 'Shop: ' . $shop->name,
                'url' => route('shop_admin.index', ['shop_id' => $shop->id])
            ]
        ];
    }


}