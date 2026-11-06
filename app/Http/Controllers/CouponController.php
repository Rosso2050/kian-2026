<?php

namespace App\Http\Controllers;


use App\Entities\Coupon;
use App\Entities\Image;
use App\Entities\Product;
use App\Entities\Shop;
use App\Entities\UserCoupon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CouponController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function index($product_id)
    {
        $product = Product::findorfail($product_id);

        $coupons = $product->allCoupons;
        return view('system.shop.coupons.index')
            ->with("coupons", $coupons)
            ->with("product", $product);
    }

    public function change_status($id,$status){
        $coupon=Coupon::findorfail($id);
        $coupon->update(['status'=>($status==0?1:0)]);
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return back();
    }
    public function store(Request $request)
    {
        $this->validate($request,[
            'product_id'=>'required|exists:products,id',
            'count'=>'required|numeric|min:1|max:30',
            'coupon_condition'=>'required|numeric|min:1',
            'coupon_discount'=>'required|numeric|min:1',
            'description'=>'required|array'
        ]);
        $new_item=Coupon::create(array_merge($request->all(),['description'=>json_encode($request->description)]));
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return back();
    }

    public function lookup(Request $request, $shop_id, $status = 1)
    {
        $shop = Shop::findOrFail($shop_id);

        if ($status == 1)
            $subtitle = "Pending";
        elseif ($status == 2)
            $subtitle = "Delivered";
        else
            $subtitle = "?";

        $user = false;
        $search = collect();
        $search->ref_id = '';
        $search->old_id = '';

        if ($request->has('ref_id')) {
            $search->ref_id = trim($request->ref_id);
            $user = App\Entities\User::where('ref_id', $search->ref_id)->first();
        }

        if ($request->has('old_id')) {
            $search->old_id = trim($request->old_id);
            $user = App\Entities\User::whereHas('old', function ($q) use ($search) {
                $q->where('ref_id', $search->old_id);
            })->first();
        }

        if ($user) {
            $coupons = $user->coupons()
                ->having('pivot_status', '=', 1)
                ->orderBy('pivot_updated_at', 'desc')
                ->get();
        } else {
            $coupons = collect();
        }

        return view('backend.shop.coupons.search')
            ->with("title", $subtitle . " Coupons")
            ->with("subtitle", $subtitle)
            ->with("shop", $shop)
            ->with("breadcrumbs", $this->shopBreadcrumbs($shop))
            ->with("search", $search)
            ->with("status", $status)
            ->with("user", $user)
            ->with("coupons", $coupons)
            ->with("menu", $this->shopMenu($shop_id));
    }


    public function search($shop_id, $status)
    {
        $shop = Shop::findOrFail($shop_id);

        if ($status == 1)
            $subtitle = "Pending";
        elseif ($status == 2)
            $subtitle = "Delivered";
        else
            $subtitle = "?";

        $ref_id = $request->ref_id;

        $user = App\Entities\User::where('ref_id', $ref_id);

        $coupons = [];

        if ($user) {
            $coupons = $user->coupons()
                ->having('pivot_status', '=', 1)
                ->orderBy('pivot_updated_at', 'desc')
                ->get();
        }

        return view('backend.shop.coupons.search')
            ->with("title", $subtitle . " Coupons")
            ->with("subtitle", $subtitle)
            ->with("coupons", $coupons)
            ->with("shop", $shop)
            ->with("menu", $this->shopMenu($shop_id));
    }

    public function add($product_id)
    {

        $product = Product::findOrFail($product_id);
        $coupons = $product->allCoupons;


        return view('backend.shop.coupons.create')
            ->with("coupons", $coupons)
            ->with("product", $product);
    }

    public function create(Request $request, $shop_id, $product_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $product = Product::findOrFail($product_id);

        if (isset($request['images'][0]))
            $image = $request['images'][0];
        else
            $image = 0;


        $coupon = new Coupon([
            'name' => $request['name'],
            'description' => $request['description'],
            'count' => $request['count'],
            'status' => $request['coupon_status'],
            'product_id' => $product_id,
            'image_id' => $image
        ]);

        if ($coupon->save())
            return redirect()
                ->back()
                ->withAlertSuccess('Coupon Added.');
        else
            return redirect()->back()->withInput()->withErrors('Something wrong.');

    }

    public function edit($shop_id, $coupon_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $coupon = Coupon::findOrFail($coupon_id);
        $product = Product::findOrFail($coupon->product_id);

        $images = Image::where('gallery_id', 2)->limit(10)->orderBy('id', 'desc')->get();

        $breadcrumbs = $this->productBreadcrumbs($shop, $product);

        $breadcrumbs[] = [
            'title' => 'Coupons',
            'url' => route('shop.coupons.add', ['shop_id' => $shop->id, 'product_id' => $product->id])
        ];

        return view('backend.shop.coupons.edit')
            ->with("title", $coupon->name)
            ->with("subtitle", "Edit")
            ->with("coupon", $coupon)
            ->with("images", $images)
            ->with("product", $product)
            ->with("shop", $shop)
            ->with("breadcrumbs", $breadcrumbs)
            ->with("menu", $this->shopMenu($shop_id));
    }

    public function update(Request $request, $shop_id, $coupon_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $coupon = Coupon::findOrFail($coupon_id);
        $product = Product::findOrFail($coupon->product_id);

        if (isset($request['images'][0]))
            $image = $request['images'][0];
        else
            $image = 0;

        $update = $coupon->update([
            'name' => $request['name'],
            'description' => $request['description'],
            'image_id' => $image,
            'count' => $request['count'],
            'status' => $request['coupon_status']
        ]);

        if ($update)
            return redirect()
                ->back()
                ->withAlertSuccess('Saved Changes');
        else
            return redirect()->back()->withInput()->withErrors('Something wrong.');
    }

    public function destroy(Request $request, $shop_id, $coupon_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $coupon = Coupon::findOrFail($coupon_id);
        $product = Product::findOrFail($coupon->product_id);

        $delete = $coupon->delete();

        if ($delete)
            return redirect()->back()->withAlertInfo('Coupon Deleted.');
        else
            return redirect()->back()->withInput()->withErrors('Something wrong.');
    }


    public function changeStatus(Request $request, $shop_id, $status)
    {
        $coupon_id = $request->coupon_id;

        if (!$coupon_id)
            return abort(400, 'No coupon supplied');

        $user = Auth::user();
        $shop = Shop::findOrFail($shop_id);
        $coupon = UserCoupon::findOrFail($coupon_id);
        $coupon_status = $coupon->status;

        if ($status == 0)
            $coupon->status = $request->get('coupon_status');
        else
            $coupon->status = $status;

        if ($coupon->status == null)
            return "Can't do this.";

        if ($coupon->status == 2) {
            $notes = $request->delivery_notes;
            if ($coupon->history->count() > 0 && $coupon->history->last()->status == $coupon->status) {
            } else
                $coupon->history()->create([
                    'action' => $status,
                    'shop_id' => $shop->id,
                    'user_id' => $user->id,
                    'notes' => $notes
                ]);
        }

        if ($request->has('coupon_status') && $request->coupon_status == 5) {
            if (Gate::allows('view_report')) {
                $coupon->history()->delete();
                $coupon->delete();
            }

        } else {

            if ($coupon_status == 2 && $coupon->status != 2) {
                if (Gate::allows('view_report')) {
                    $coupon->history()->delete();
                }
            }

            $coupon->save();
        }

        if (!$request->has('return_url'))
            return redirect()->to(route('shop.coupons.search', [
                'shop_id' => $shop->id,
                'status' => 1,
                'ref_id' => $coupon->user->ref_id
            ]));
        else
            return redirect()->to($request->return_url);
    }

    private function shopBreadcrumbs($shop)
    {
        return [
            [
                'title' => 'Shop: ' . $shop->name,
                'url' => route('shop_admin.index', ['shop_id' => $shop->id])
            ]
        ];
    }

    private function productBreadcrumbs($shop, $product)
    {
        return [
            [
                'title' => 'Shop: ' . $shop->name,
                'url' => route('shop_admin.index', ['shop_id' => $shop->id])
            ],
            [
                'title' => 'Products',
                'url' => route('shop_admin.products', ['shop_id' => $shop->id])
            ],
            [
                'title' => $product->product_name,
                'url' => route('shop_admin.product.show', ['shop_id' => $shop->id, 'id' => $product->id])
            ]
        ];
    }

}