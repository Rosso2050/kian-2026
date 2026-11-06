<?php

namespace App\Http\Controllers;


use App\Contracts\OldSystem;
use App\Entities\Coupon;
use App\Entities\Image;
use App\Entities\Product;
use App\Entities\Shop;
use App\Entities\UserCoupon;
use Illuminate\Http\Request;
use App;
use Illuminate\Support\Facades\Auth;

class CardController extends Controller
{
    protected $oldSystem;

    protected $statuses = [
        0 => 'Inactive',
        1 => 'Active'
    ];

    public function __construct(OldSystem $oldSystem)
    {
        $this->oldSystem = $oldSystem;
    }

    public function index(Request $request, $status = 1)
    {
        if ($status != 0)
            $cards = App\Entities\UserCard::where('status', $status)
                ->orderBy('created_at', 'desc');
        else
            $cards = App\Entities\UserCard::whereIn('status', [$status, 2])
                ->orderBy('created_at', 'desc');

        if ($request->has('ref_id')) {
            $ref_id = $request->ref_id;
            $cards = $cards->whereHas('user', function ($q) use ($ref_id) {
                $q->where('ref_id', 'LIKE', '%' . trim($ref_id) . '%');
            });

        } elseif ($request->has('product_code')) {
            $product_code = $request->get('product_code');
            $cards = $cards->whereHas('product', function ($q) use ($product_code) {
                $q->where('product_code', '=', trim($product_code));
            });
        }

        return view('backend.shop.cards.index')
            ->with('title', 'Cards')
            ->with('subtitle', $this->statuses[$status])
            ->with("menu", $this->adminMenu())
            ->with('cards', $cards->paginate()
                ->appends($request->except('page')));
    }

    public function coupons($card_id)
    {
        $card = App\Entities\UserCard::findOrFail($card_id);
        $coupons = $card->coupons;
        $states = [
            0 => 'Unused',
            1 => 'Used',
            2 => 'Delivered',
            5 => 'Delete'
        ];
        return view('backend.shop.coupons.list')
            ->with('title', $card->user->ref_id . ' Card Coupons')
            ->with('subtitle', $card->product->product_name)
            ->with('states', $states)
            ->with("menu", $this->adminMenu())
            ->with('card', $card)
            ->with('coupons', $coupons);

    }

    public function activate(Request $request, $card_id)
    {
        $card = App\Entities\UserCard::findOrFail($card_id);
        $user = $card->user;

        if ($card->status != 0)
            return redirect()
                ->back()
                ->withAlertDanger('Card Already Activated.');

        $card->status = 1;
        $card->save();

        $product = $this->oldSystem
            ->products();

        $product->addCoupons($user->id, $card->id);

        return redirect()
            ->back()
            ->withAlertSuccess('Card Activated.');
    }

    public function deactivate(Request $request, $card_id)
    {
        $card = App\Entities\UserCard::findOrFail($card_id);
        $user = $card->user;

        if ($card->status == 0)
            return redirect()
                ->back()
                ->withAlertDanger('Card Already Inactive.');

        if ($card->product->product_cashback > 0) {

            $pcTransactions = App\Entities\Transaction::where('affecting', $card->order_id)
                ->where('type', 11)
                ->where('cashAmount', $card->product->product_cashback)
                ->first();

            if ($pcTransactions)
                return redirect()
                    ->back()
                    ->withAlertDanger("Card has released {$card->product->product_cashback} purchase credit, can't deactivate.");
        }

        if (!$card->canDeactivate())
            return redirect()
                ->back()
                ->withAlertDanger("Card has delivered coupons. Please undeliver them first.");

        $card->coupons()->delete();

        $card->status = 0;
        $card->save();

        return redirect()
            ->back()
            ->withAlertSuccess('Card Deactivated.');
    }

    public function fix()
    {
        dd('done');

        ini_set('max_execution_time', 300);

        $coupons = UserCoupon::all();
        $c_count = $coupons->count();
        $ok_count = 0;
        $bad_count = 0;
        $no_order_count = 0;
        $extra_count = 0;
        foreach ($coupons as $coupon) {
            $order = $coupon->order;
            $product = $coupon->coupon->product;

            $order_item = $order->items()->where('product_id', $product->id)->get();

            if ($order_item->count() == 0) {
                echo $order->id . ' - ' . $product->id . ' - ' . $order->user->ref_id;
                //if($coupon->delete())
                echo " - has no order <br>";
                $no_order_count++;
            }

            $userCard = App\Entities\UserCard::where([
                'product_id' => $product->id,
                'order_id' => $order->id,
                'user_id' => $order->user_id
            ])->get();

            if ($userCard->count() > 1) {
                $extra_count++;
            } elseif ($userCard->count() == 1) {

                $ok_count++;
                $card = $userCard->first();
                $coupon->user_card_id = $card->id;
                $coupon->save();

            } elseif ($userCard->count() == 0) {
                echo $order->id . ' - ' . $product->id . ' - ' . $order->user->ref_id;
                //if($coupon->delete())
                echo " - has no card <br>";
                $bad_count++;
            }


        }

        dd($c_count, $ok_count, $bad_count, $extra_count);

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

        if ($request->has('ref_id')) {
            $user = App\Entities\User::where('ref_id', $request->ref_id)->first();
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

    public function add($shop_id, $product_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $product = Product::findOrFail($product_id);
        $images = Image::where('gallery_id', 1)->limit(10)->orderBy('id', 'desc')->get();
        $coupons = $product->coupons;

        return view('backend.shop.coupons.create')
            ->with("title", $product->product_name)
            ->with("subtitle", "Coupons")
            ->with("coupons", $coupons)
            ->with("images", $images)
            ->with("product", $product)
            ->with("shop", $shop)
            ->with("menu", $this->shopMenu($shop_id));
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
            'status' => 1,
            'shop_id' => $shop_id,
            'product_id' => $product_id,
            'image_id' => $image
        ]);

        if ($coupon->save())
            return redirect()
                ->to(route('shop.coupons.add',
                    ['shop_id' => $shop_id, 'product_id' => $product_id]));
        else
            return redirect()
                ->back()
                ->withInput()
                ->withErrors('Something wrong.');

    }

    public function edit($shop_id, $coupon_id)
    {
        $shop = Shop::findOrFail($shop_id);
        $coupon = Coupon::findOrFail($coupon_id);
        $product = Product::findOrFail($coupon->product_id);

        $images = Image::where('gallery_id', 1)->limit(10)->orderBy('id', 'desc')->get();

        return view('backend.shop.coupons.edit')
            ->with("title", $coupon->name)
            ->with("subtitle", "Edit")
            ->with("coupon", $coupon)
            ->with("images", $images)
            ->with("product", $product)
            ->with("shop", $shop)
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
            'count' => $request['count']
        ]);

        if ($update)
            return redirect()
                ->to(route('shop.coupons.add',
                    ['shop_id' => $shop_id, 'product_id' => $product->id]));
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
            return redirect()
                ->to(route('shop.coupons.add',
                    ['shop_id' => $shop_id, 'product_id' => $product->id]));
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

        $coupon->status = $status;

        $notes = $request->delivery_notes;

        $coupon->history()->create([
            'action' => $status,
            'shop_id' => $shop->id,
            'user_id' => $user->id,
            'notes' => $notes
        ]);

        $coupon->save();

        return redirect()->to(route('shop.coupons.search', [
            'shop_id' => $shop->id,
            'status' => 1,
            'ref_id' => $coupon->user->ref_id
        ]));
    }

}