<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Contracts\OldSystem;
use App\Entities\EventLog;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\Shop;
use App\Entities\UserCard;
use App\Entities\UserNode;
use App\Entities\NodeBvHistory;
use App\Jobs\MigrateOrdersJob;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{

    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function migrate()
    {
        if (false) {
            $job = (new MigrateOrdersJob())->onConnection('database');
            dispatch($job);
        }
    }

    public function index($status)
    {
        $user_id = Auth::id();

        if ($status != 4) {
            $consum_orders = Order::where([
                'status' => $status
            ])->whereHas('products', function ($q) {
                $q->whereNotIn('product_type', [1, 2]);
            })
                ->with(['items', 'user', 'state'])
                ->orderBy('timestamp', 'desc')
                ->get();
        }
        $consum_orders = [];
        $total_items = 0;
        $total_prices = 0;
        $copartner_total_items = 0;
        $copartner_total_prices = 0;
        $total_users = 0;
        if ($status != 4) {
//            $consum_orders = Order::where(
//                'status' , $status)->whereHas('items', function ($q) use ($shop_id) {
//                $q->where('shop_id', $shop_id)->whereHas('product', function ($qq) {
//                    $qq->whereNotIn('product_cat', [6, 10]);
//                });
//            })
//                ->with('items')
//                ->get();
//            dd($consum_orders);
            $orders_user_ids = [];
//            if (count($consum_orders) > 0) {
//                foreach ($consum_orders as $consum_order) {
//                    $orders_user_ids[] = $consum_order->user_id;
//                    foreach ($consum_order->items as $consum_order_item) {
//                        if (is_null($consum_order_item->product->copartner_id)) {
//                            $total_items += $consum_order_item->quantity;
//                            $total_prices += $consum_order_item->quantity * $consum_order_item->price;
//                        } else {
//                            $copartner_total_items += $consum_order_item->quantity;
//                            $copartner_total_prices += $consum_order_item->quantity * $consum_order_item->price;
//                        }
//                    }
//                }
//                $orders_user_ids = array_unique($orders_user_ids);
//                $total_users = count($orders_user_ids);
//            }
        }
        $orders = Order::where([
            'status' => $status
        ])->whereHas('items', function ($q) {
            $q->whereHas('product', function ($qq) {
                $qq->whereNotIn('product_type', [1, 2]);
            });
        })
            ->whereHas('user', function ($q) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                });
            })
            ->with(['items', 'user', 'state'])
            ->orderBy('timestamp', 'desc')
            ->paginate();

        return view('system.shop.orders.index')
            ->with('orders', $orders)
//            ->with('total_prices', $total_prices)
//            ->with('total_items', $total_items)
//            ->with('copartner_total_prices', $copartner_total_prices)
//            ->with('copartner_total_items', $copartner_total_items)
//            ->with('total_users', $total_users)
            ->with('order_status', $status)
            ->with('user_id', $user_id);
    }

    public function contract_order($order_id)
    {
        $order = Order::find($order_id);
        $user = $order->user;

        return view('system.shop.orders.contract', compact('user', 'order'));


        ////////////////////////////////////////////////////////
        $options = new  Options();
        $options->setIsRemoteEnabled(true);
        $dompdf = new Dompdf();

//        return view('system.visits.labs_pdf', compact('visit'));
        $view = view::make('system.shop.orders.contract_pdf', compact('order'))->render();
        $dompdf->load_html($view, "UTF-8");
        $dompdf->render();
        $dompdf->setPaper('A4', 'portrait');
//        dd($dompdf);
        $download = !is_null(Input::get('download')) ? Input::get('download') : false;
        $dompdf->stream('contract', array("Attachment" => $download));
        return new JsonResponse($dompdf);
    }

    public function print_order($order_id)
    {
        $order = Order::find($order_id);
        return view('system.shop.orders.print')
            ->with('order', $order);

    }

    public function change_status($order_id, $status)
    {
        $order = Order::find($order_id);
        $user = $order->user;
        $order->status = $status;
        $order->save();
        $order->statuses()->create([
            'status' => $status,
            'notes' => 0
        ]);
        $eventLog = new EventLog();
        $eventLog->user_id = Auth::user()->ref_id;
        $eventLog->affecting = $order_id;
        $eventLog->event_id = 41;
        $eventLog->save();
//        $eventLog->addEvent($_SESSION["ref_id"], 41, $order_id);
        if ($order->save()) {
            return json_encode('done');
        }

    }

    public function show($order_id)
    {


        $order = Order::find($order_id);

        $changes_history = EventLog::where([
            'affecting' => $order_id
        ])
            ->whereIn('event_id', [40, 41, 42, 43, 44])
            ->orderBy('id', 'desc')
            ->get();

        $shop_products = Product::
        where('hide', 0)
            ->get();


        $totals = collect();

        $totals->price = $order->total('price')['price'];
        $totals->bv = $order->total('bv')['bv'];

        // Refund Box
        $refund = $this->refund($order, $totals);

        return view('system.shop.orders.items.index')
            ->with('order', $order)
            ->with('totals', $totals)
            ->with('refund', $refund)
            ->with('title', 'Order: ' . $order->public_id)
            ->with('changes_history', $changes_history)
            ->with('shop_products', $shop_products);
    }

    private function refund($order, $totals)
    {

        $refund = collect();
        $refund->has_refund = false;
        $transaction = $order->transactionTo;
        // Disable for admin order for now
        if ($transaction) {
            if (
                $transaction->cashAmount != $totals->price
                ||
                $transaction->BvAmount != ($totals->bv * -1)
            ) {
                $refund->has_refund = true;

                $refund->type = $order->payment_method;

                $refund->price = $transaction->cashAmount - $totals->price;

                if ($order->payment_method == 'E-money')
                    $refund->bv = $totals->bv + $transaction->BvAmount;
                else
                    $refund->bv = 0;
            }
        }

        return $refund;
    }

    public function search(Request $request, $status)
    {
        $user_id = Auth::id();


        $orders = Order::where([
            'status' => $status
        ])
            ->whereHas('user', function ($q) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                });
            })
            ->with(['items', 'user', 'state'])
            ->orderBy('id', 'desc');

        if ($request->has('id') && !is_null($request->id))
            $orders->where('id', trim($request->id));

        if ($request->has('pid') && !is_null($request->pid))
            $orders->where('public_id', trim($request->pid));

        if ($request->has('ref_id') && !is_null($request->ref_id))
            $orders->whereHas('user', function ($q) use ($request) {
                $ref_id = trim($request->ref_id);
                $q->where('ref_id', 'like', "%$ref_id%");
            });


        if ($request->has('full_name') && !is_null($request->full_name))
            $orders->whereHas('user', function ($q) use ($request) {
                $fullname = trim($request->full_name);
                $q->where('fullname', 'like', "%$fullname%");
            });

        if ($request->has('address') && !is_null($request->address))
            $orders->where('address', 'LIKE', '%' . trim($request->address) . '%');


        return view('system.shop.orders.index')
            ->with('orders', $orders->paginate()->appends($request->except('page')))
            ->with('order_status', $status)
            ->with('title', 'Orders: ' . $this->title($status))
            ->with('user_id', $user_id);
    }

    public function addItemToOrder(Request $request, $shop_id, $order_id)
    {
        $order = Order::find($order_id);
        $variation = ProductVariation::findOrFail($request->variation_id);
        $product = $variation->product;

        $stock_in = $variation->stock()->sum('stock_in');
        $stock_out = $variation->orderItems()->sum('quantity');
        $stock = $stock_in - $stock_out;

        if ($request->quantity > $stock)
            return redirect()->back()->withAlertDanger("Not enough stock. (Max: $stock)");

        $success = $order->items()->create([
            'variation_id' => $variation->id,
            'quantity' => $request->quantity,
            'price' => $product->product_price,
            'bv' => $product->product_bv,
            'product_id' => $product->id,
            'shop_id' => $product->shop_id
        ]);

        if ($order->type == "1") {
            $order->type = 2;
            $order->save();
        }

        if ($product->product_type > 0) {
            $productClass = $this->oldSystem->products();
            $product_array = $product->toArray();
            $product_array['product_id'] = $product->id;
            $product_array['quantity'] = $request->quantity;
            $products[] = $product_array;
            $productClass->addCards($order->user->id, $order->id, $products);
        }

        $this->oldSystem
            ->logEvent($_SESSION["ref_id"], 42, $order_id);

        if ($success)
            return redirect()->back()->withAlertSuccess("Product Added to Order");

        return redirect()->back()->withAlertDanger("Unknown Error");
    }

    public function confirmUpdate(Request $request, $order_id)
    {
        $order = Order::find($order_id);
        $transaction = $order->transactionTo;
        $user = $order->user;

        if (!$transaction)
            return redirect()->back()
                ->withAlertDanger('No Transaction!');


        $totals = collect();
        $totals->price = $order->total('price')['price'];
        $totals->bv = $order->total('bv')['bv'];

        $trans_em = $transaction->cashAmount;
        $trans_bv = $transaction->BvAmount;

        $diff_em = $trans_em - $totals->price;
        $diff_bv = $totals->bv - abs($trans_bv);

        $transaction->cashAmount -= $diff_em;
        $transaction->BvAmount -= $diff_bv;

        if ($order->payment_method == 'E-money') {
            $balance = $user->balance('ec');
        } elseif ($order->payment_method == 'Purchase Credit') {
            $balance = $user->balance('pc');
        } else
            return redirect()->back()->withAlertDanger('Unknown Wallet');


        if ($balance + $diff_em < 0) {
            return redirect()
                ->back()
                ->withAlertDanger("User Doesn't have enough {$order->payment_method}. Operation Terminated.");
        }

        $transaction->save();

        // Update Network
        if ($diff_bv != 0 && $order->payment_method == 'E-money') {
            //Do Network Magic
            $node = $user->primaryNode;
            $node->updateParentsBV($diff_bv, $order->id, 4);
        }

        $this->oldSystem
            ->logEvent($_SESSION["ref_id"], 44, $order_id);

        return redirect()->back()
            ->withAlertSuccess("Order updated successfully.");
    }

    public function order_description(Request $request, $shop_id, $order_id)
    {
        $order = Order::find($order_id);
        if ($request->order_description != "") {
            $order->description = $request->order_description;
            $order->save();
            return redirect()->back()
                ->withAlertSuccess("Order updated successfully.");
        } else {
            return redirect()->back()->withAlertWarning("You Did not Enter any Description.");
        }
    }

    public function changeOrderStatus(Request $request, $order_id)
    {
        $order = Order::find($order_id);
        $user = $order->user;
        if ($order->status == $request->delivery_status)
            return redirect()->back()->withAlertWarning("It's already the current status.");

        $order->statuses()->create([
            'status' => $request->delivery_status,
            'notes' => 0
        ]);

        $order->status = $request->delivery_status;
        $order->save();
        if ($request->delivery_status == 1) {
            $message = 'طلبك رقم ' . $order->public_id . ' تم ارساله الى شركة الشحن لتوصيله لك ';
            send_sms(2, [$user->mobile], $message);
            send_notification($message, $user);
        }

        return redirect()->back()->withAlertSuccess("Order Status Changed.");
    }

    public function deleteOrderItem(Request $request, $order_id)
    {
        $order = Order::findOrFail($order_id);

//        if ($order->timestamp->diffInDays(Carbon::now()) > 14) {
//            return redirect()->back()->withAlertDanger('Cannot delete item from order older than 14 days.');
//        }

        $orderItem = OrderItem::findOrFail($request->item_id);
        $transactions = $order->transactions;

        $totals = collect();
        $amount_to_refund=$orderItem->quantity*$orderItem->price;
        foreach ($transactions->where('category_id',$orderItem->product->product_cat) as $transaction){
            if($transaction->cashAmount>=$amount_to_refund){
                $transaction->cashAmount -= $amount_to_refund;
                $transaction->save();
                $amount_to_refund=0;
            }else{
                $amount_to_refund-=$transaction->cashAmount;
                $transaction->cashAmount =0;
                $transaction->save();
            }
        }


        if($amount_to_refund>0){
            foreach ($transactions->where('category_id','!=',$orderItem->product->product_cat) as $transaction){
                if($transaction->cashAmount>=$amount_to_refund){
                    $transaction->cashAmount -= $amount_to_refund;
                    $transaction->save();
                    $amount_to_refund=0;
                }else{
                    $amount_to_refund-=$transaction->cashAmount;
                    $transaction->cashAmount =0;
                    $transaction->save();
                }

            }
        }

        if ($orderItem->product->product_type > 0) {

            $bv_to_refund = $orderItem->quantity * $orderItem->bv;

            foreach ($transactions as $transaction) {

                if ($bv_to_refund <= 0) {
                    break;
                }

                // BvAmount دايمًا بالسالب
                if ($transaction->BvAmount < 0) {

                    $transaction_bv_abs = abs($transaction->BvAmount);

                    // لو الترانزاكشن يكفى يغطي كل ال refund
                    if ($transaction_bv_abs >= $bv_to_refund) {

                        // نقلل السالب (نقربه للصفر)
                        $transaction->BvAmount += $bv_to_refund;
                        $bv_to_refund = 0;

                    } else {

                        // نرجّع كل BV الموجود في الترانزاكشن
                        $bv_to_refund -= $transaction_bv_abs;
                        $transaction->BvAmount = 0;
                    }

                    $transaction->save();
                }
            }
        }

        if ($orderItem->product->product_type > 0) {
            // 2. Remove direct commission
            $directTransactions = \App\Entities\Transaction::where('type', 8)
                ->where('affecting', $order->id)
                ->get();

            foreach ($directTransactions as $directTransaction) {
                if (!$directTransaction->toId) {
                    continue;
                }

                $commissionUser = \App\Entities\User::find(
                    $directTransaction->toId,
                    ['id', 'type', 'ref_id', 'block']
                );
                if (should_exclude_user_from_commission_clawback($commissionUser, $order->timestamp)) {
                    continue;
                }

                \App\Entities\Refund::create([
                    'order_id' => $order->id,
                    'user_id' => $directTransaction->toId,
                    'node_id' => null,
                    'product_id' => $orderItem->product_id,
                    'amount' => $directTransaction->cashAmount,
                    'refund_type' => 8,
                    'refund_date' => \Carbon\Carbon::now(),
                ]);

                // Maintain immutable financial audit trail and link reversal
                try {
                    app(\App\Services\FinancialAuditService::class)->reverseOrderFinancials($order, auth()->id(), 'استرداد وإلغاء الطلب #' . $order->id);
                } catch (\Throwable $e) {}

                $directTransaction->delete();
                settle_negative_ec_from_holding_balance($commissionUser, $order->id);
            }

            // 1. Handle uplines
            // Handle uplines for PrimaryNode only (ONLY product_type > 0)

            $primaryNode = $order->user->PrimaryNode;

            if ($primaryNode) {

                // Deduct BV from all uplines manually before recalculation
                $bvToDeduct = $orderItem->quantity * $orderItem->bv;
                $currentNode = $primaryNode;

                while ($currentNode->parent) {
                    $parent = $currentNode->parent;
                    $position = $currentNode->position;

                    $nodeBv = $parent->bv;
                    if ($nodeBv) {
                        if ($position == 1) {
                            $nodeBv->bv_left -= $bvToDeduct;
                            $nodeBv->total_bv_left -= $bvToDeduct;
                        } else {
                            $nodeBv->bv_right -= $bvToDeduct;
                            $nodeBv->total_bv_right -= $bvToDeduct;
                        }
                        $nodeBv->save();
                    }
                    $currentNode = $parent;
                }

                $uplines = $primaryNode->ancestors()->get();

                foreach ($uplines as $upline) {

                    $maxRetries = 5;
                    $attempts   = 0;

                    while ($attempts < $maxRetries) {

                        $upline->recalculateBv();
                        $upline = $upline->fresh();

                        if (
                            $upline->bv->bv_left >= 0 &&
                            $upline->bv->bv_right >= 0
                        ) {
                            break;
                        }

                        $check = $upline->checks()
                            ->where('type', 5)
                            ->orderByDesc('id')
                            ->first();

                        if (!$check) {
                            break;
                        }

                        $commissionUser = \App\Entities\User::find(
                            $upline->uid,
                            ['id', 'type', 'ref_id', 'block']
                        );
                        if (should_exclude_user_from_commission_clawback($commissionUser, $order->timestamp)) {
                            break;
                        }

                        \App\Entities\Refund::create([
                            'order_id' => $order->id,
                            'user_id' => $upline->uid,
                            'node_id' => $upline->id,
                            'product_id' => $orderItem->product_id,
                            'amount' => $check->cashAmount,
                            'refund_type' => 5,
                            'refund_date' => \Carbon\Carbon::now(),
                        ]);

                        $check->delete();
                        settle_negative_ec_from_holding_balance($commissionUser, $order->id);
                        $upline->recalculateBv();
                        $attempts++;
                    }
                }
            }
        }

        if ($orderItem->product->product_type > 0) {
            // Deduct Refund Fee
            $feePercent = RefundFeePercent;
            $refundAmount = $orderItem->quantity * $orderItem->price;
            $feeAmount = $refundAmount * ($feePercent / 100);

            if ($feeAmount > 0) {
                addTransaction($order->user->id, 0, $feeAmount, 0, 1, null, $order->id);

                \App\Entities\Refund::create([
                    'order_id' => $order->id,
                    'user_id' => $order->user->id,
                    'node_id' => null,
                    'product_id' => $orderItem->product_id,
                    'amount' => $feeAmount,
                    'refund_type' => 10,
                    'refund_date' => \Carbon\Carbon::now(),
                ]);
            }

            // 3. Delete User Cards and related PC Give transactions (Type 11)
            $userCards = \App\Entities\UserCard::where('order_id', $order->id)
                ->where('product_id', $orderItem->product_id)
                ->get();

            foreach ($userCards as $card) {
                $card->releasedPc()->delete(); // Delete type 11 transactions
                $card->delete();
            }

            // Block buyer, move leftover EC to admin (id=1), reset password & pin.
            finalize_refunded_buyer($order->user, $order->id);
        }

        NodeBvHistory::where('object_id', $order_id)->delete();

        $orderItem->delete();

        return redirect()->back()->withAlertSuccess('Product Deleted.');

    }

    public function deleteOrderPackage(Request $request, $shop_id, $order_id)
    {
        $order = Order::findOrFail($order_id);
        $orderItem = OrderItem::findOrFail($request->item_id);

        $card_ids = json_decode($request->card_ids);
        $action_id = $request->action_id;

        UserCard::whereIn('id', $card_ids)->delete();

        if ($action_id == 2)
            $orderItem->delete();
        elseif ($action_id == 3) {
            $qty = $orderItem->quantity - count($card_ids);
            $orderItem->quantity = $qty;
            $orderItem->save();
        }

        $this->oldSystem
            ->logEvent($_SESSION["ref_id"], 43, $order_id);

        return redirect()->back()->withAlertSuccess('Package Deleted.');
    }

    private function title($status_id)
    {
        switch ($status_id) {
            case 0:
                return 'Not Delivered';
                break;
            case 1:
                return 'Pending';
                break;
            case 2:
                return 'Delivered';
                break;
            case 3:
                return 'Mistakes';
                break;
            case 4:
                return 'Archive';
                break;
            case 5:
                return 'NoAnswer';
                break;
            default:
                return '?';
        }
    }

    private function breadcrumbs($shop)
    {
        return [
            [
                'title' => 'Shop: ' . $shop->name,
                'url' => route('shop_admin.index', ['shop_id' => $shop->id])
            ],
            [
                'title' => 'Orders',
                'url' => '#'
            ]
        ];
    }
}
