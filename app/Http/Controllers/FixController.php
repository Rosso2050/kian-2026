<?php

namespace App\Http\Controllers;

use App\Entities\Coupon;
use App\Entities\NodeBvHistory;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Product;
use App\Entities\Shop;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserCard;
use App\Entities\UserNode;
use App\Entities\UserNodeDS;
use App\Entities\Week;
use App\Events\ExampleEvent;
use App\Events\OrderCreated;
use App\Presenters\Product\ProductPresenter;
use Carbon\Carbon;
use function foo\func;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Output\StreamOutput;

class FixController extends Controller
{
    protected $i = 0;

    public function __construct()
    {
//        DB::listen(function ($query) {
//            $this->i++;
//            var_dump($query->sql, $query->bindings);
//        });
    }

    public function mostafa_test()
    {

        $user = \App\Entities\User::where('ref_id', 'FNC0257')->first();

        $first_condition = $user->directs()
                ->whereHas('activeNodes', function ($q) {
                    $q->where('active', 3);
                })
                ->where('timestamp', '>=', Carbon::now()->startOfMonth()->startOfDay())
                ->count() >= 2;


        $second_condition = $user->directs()
                ->whereHas('activeNodes', function ($q) {
                    $q->where('active', 3);
                })
                ->Has('activeNodes', '>=', 2)
                ->where('timestamp', '>=', Carbon::now()->startOfMonth()->startOfDay())
                ->count() >= 1;
        dd($first_condition || $second_condition);
    }

    public function Fix_propgateBV()
    {
        $order = Order::findorfail(139810);
        $user = User::findorfail(139448);
        event(new OrderCreated($order, $user, 1));
        dd('Done');
    }

    public function networkFix()
    {
//
//        return 'done';
//        DB::transaction(function () {
//            $node = UserNode::find(93152);//93152
//            $node->updateParentsBV(30, 0, 6);
//            dump('After: ', UserNode::isValidNestedSet());
//        });
        DB::transaction(function () {
            dump('Before: ', UserNode::isValidNestedSet());

            // Move
            $node = UserNode::find(142794);
            $parentNode = UserNode::find(30286);
            $node->makeChildOf($parentNode);

            if (!UserNode::isValidNestedSet())
                throw new \Exception('Problem not solved!');

            dump('After: ', UserNode::isValidNestedSet());
        });

//        $parentNode->updateParentsBV(-7, 0, 6);

//        $newParentNode = UserNode::find(61957);
////
//        $parentNode->updateParentsBV(-127, 0, 2);
////
//        $parentNode = $parentNode->fresh();
//        $parentNode->updateParentsBV([187, 127], 0, 2);
//
//        $role = \App\Entities\Role::find(5);

//        $children = $parentNode->descendantsAndSelf()
//            ->get();
//
//        $children->each(function ($node){
////            if ($node->type == 1) {
////                $user = $node->user;
////                $user->type = 3;
////                $user->team_id = 7;
////                $user->save();
////
////                $user->roles()
////                    ->delete();
////
////                $user->fresh()->roles()
////                    ->attach($role);
////
////                $orders = $user->orders;
////                $orders->each(function ($order) {
////                    $item = $order->items->first();
////                    $item->bv = 30;
////                    $item->save();
////
////                    $transaction = $order->transactionTo;
////                    $transaction->bvAmount = -30;
////                    $transaction->save();
////                });
////            }
//
//            if ($node->active != 0) {
//                $node->fresh()
//                    ->recalculateBv();
//            }
//        });

//        dump($shop->products()
//            ->featured()
//            ->take(10)
//            ->get()
//            ->present(ProductPresenter::class)
//            ->toArray());
//        $user = User::inRandomOrder()->where('type', 3)->first();
////        dd($user->plan);
//        $product = Product::find(6431);
//
//        dd(present($product, ProductPresenter::class)
//            ->transform($user)->toArray());

//        dd($product->metaProperties()->byKey('dual_bv')->first());
//        $product->metaProperties()->create([
//            'key' => 'dual_bv',
//            'metadata' => [
//                'user_type_1' => 20,
//                'user_type_3' => 30
//            ]
//        ]);

//        dd($product->has_meta);
//        $node = UserNode::find(75752);
//        $parent = UserNode::find(75750);
//
////        $node->makeRoot();
//
////        $node = $node->fresh();
//        $node->makeChildOf($parent);
//        dd($node->fresh());

//        $user = User::find(120);
//        $nodes = $user->nodes;
//
//        $nodes->each(function ($node) {
//            $currentBv = $node->bv;
//            $actualBv = $node->simulateBvCache();
//
//            $diffLeft = $actualBv['bv_left'] - $currentBv->bv_left;
//            $diffRight = $actualBv['bv_right'] - $currentBv->bv_right;
//
//            if ($diffRight != 0 || $diffLeft != 0){
//                $node->bvMorphs()->create([
//                    'type' => 1,
//                    'bv_left' => $diffLeft * -1,
//                    'bv_right' => $diffRight * -1
//                ]);
//                $node->recalculateBv();
//            }
//        });

        return "done";
    }

    public function morphMove($node, $bvContainer, $direction,$tc_diff)
    {
        if ($node && $node->active > 0) {
            $bv = $bvContainer->bvTotal(true, $node->activationWeekStart());

            if ($direction == 1)
                $bv = ($bv+$tc_diff) * -1;

            //morph
            return $bv;
        }
        return 0;
    }

    public function generalFix()
    {
        $run = true;
//        $request->has('move');
        //33035
        $node = User::where('ref_id', 'XBA4499')
            ->first()
            ->primaryNode;

        $newParent = User::where('ref_id', 'XAD2064')
            ->first()
            ->nodes
            ->where('name', 3)
            ->last();

        //TODO we made TC Diff to avoid misCalculate Bv because of morph of TC
        $parent_node=$node->parent->user->PrimaryNode;
        $tc_diff=abs($parent_node->bvMorphs()->where('bv_left','-30')->sum('bv_left'))+abs($parent_node->bvMorphs()->where('bv_right','-30')->sum('bv_right'));
        // to be moved

        // Start Transaction
        // P1/P2
        // foreach active parent node, calculate to be moved node's Total BV between parent node activation date and now
        // Morph (+P1, -P2)
        // Move
        // List
        // Check
        // Commit


        $output = new StreamOutput(fopen('php://output', 'w'));

        $headers = [
            'Node Id',
            'User Id',
            'IR',
            'Full Name',
            'Node Name',
            'Bv Left',
            'Bv Right',
            'Bv Change',
            'Position',
        ];

        DB::transaction(function () use ($node, $newParent, $output, $headers, $run,$tc_diff) {
            $p1 = $node
                ->ancestorsAndSelf()
                ->with('parent')
                ->get();

            $p2 = $newParent
                ->ancestorsAndSelf()
                ->with('parent')
                ->get();

//            $intersection = $p1->intersect($p2);
            $dataSets = [$p1->diff($p2)->reverse(), $p2->diff($p1)->reverse()];

            for ($i = 0; $i < count($dataSets); $i++) {
                $acceptedNodes = collect();
                $table = new Table($output);
                $table->setHeaders($headers);

                $dataSets[$i]->each(function ($diff) use ($node, $i, $table, $acceptedNodes, $run,$tc_diff) {
                    $parent = $diff->parent;
                    $bv = $this->morphMove($parent, $node, $i,$tc_diff);

                    if ($parent->active && $bv != 0 && $run) {
                        $parent->bvMorphs()->where('bv_'.($diff->position==1?'left':'right'),'-30')->delete();
                        $parent->bvMorphs()
                            ->create([
                                'type' => 3,
                                'bv_left' => $diff->position == 1 ? $bv : 0,
                                'bv_right' => $diff->position == 2 ? $bv : 0
                            ]);

                        $acceptedNodes->push([
                            'node_id' => $parent->id,
                            'position' => $node->position
                        ]);
                    }


                    $table->addRow([
                        $parent->id,
                        $parent->uid,
                        $parent->user->ref_id,
                        $parent->user->fullname,
                        sprintf("%03d", $parent->name),
                        $parent->bv->total_bv_left,
                        $parent->bv->total_bv_right,
                        $bv,
                        $diff->position == 1 ? 'LEFT' : 'RIGHT'
                    ]);
                });

                if ($run) {
                    echo "<h4>Moving...1</h4>";

                    NodeBvHistory::create([
                        'network_id' => $node->user->type,
                        'node_id' => $node->id,
                        'object_id' => 0,
                        'object_type' => 6,
                        'amount' => 0,
                        'nodes' => $acceptedNodes->toJson()]);

                }
                echo "<h3>P$i</h3>";
                echo '<pre>';
                $table->render();
                echo '</pre>';
                echo "<hr>";
            }

            if ($run)
                $node->makeChildOf($newParent);

        });


    }

    public function fixUnreleasedCards(Request $request)
    {
        //Order Items with multiple cards
        $order = Order::whereHas('items', function ($q) {
            $q->whereHas('product', function ($q) {
                $q->where('product_type', '>',0);
            })->where('quantity', '>', 1);
        })
            ->where('timestamp', '>', '2018-10-01 16:00:57')
            ->whereHas('cards')
            ->with(['cards', 'items', 'items.product', 'items.product.coupons', 'products'])
            ->get();


        $faultyOrderItems = $order->map(function ($order) {
            $quantity = $order->items->sum(function ($item) {
                return
                    $item->product->product_type > 0
                        ? $item->quantity : 0;
            });

            $productCashback = $order->items->sum(function ($item) {
                return $item->product->product_cashback;
            });

            $productCoupons = $order->items->sum(function ($item) {
                return $item->product->coupons->count();
            });

            $products = $order
                ->products
                ->pluck('product_name')
                ->implode(', ');

            $ProductIds = $order
                ->products
                ->pluck('id');

            $cards = $order->cards;
            $valid = $cards->count() == $quantity;

            return [
                'order' => $order,
                'user' => $order->user,
                'products' => $products,
                'product_ids' => $ProductIds,
                'coupons' => $productCoupons,
                'cashback' => $productCashback,
                'quantity' => $quantity,
                'cards' => $cards->count(),
                'diff' => $quantity - $cards->count(),
                'valid' => $valid
            ];

        })->reject(function ($item) {
            return $item['valid'] || $item['coupons'] == 0;
        });

        $output = new StreamOutput(fopen('php://output', 'w'));
        $table = new Table($output);

        $table->setHeaders([
            'User',
            'OrderID',
            'Products',
            'Coupons',
            'Quantity',
            'Diff',
            'Cashback'
        ]);
        $faultyOrderItems->each(function ($orderItem) use ($table, $request) {
            $table->addRow([
                $orderItem['user']->ref_id,
                $orderItem['order']->id,
                $orderItem['products'],
                $orderItem['coupons'],
                $orderItem['quantity'],
                $orderItem['diff'],
                $orderItem['cashback']
            ]);

            if ($request->has('fix')) {
                foreach ($orderItem['product_ids'] as $product_id)
                    $orderItem['user']->cards()->create([
                        'product_id' => $product_id,
                        'order_id' => $orderItem['order']->id,
                        'status' => 0
                    ]);
            }

        });


        echo '<pre>';
        $table->render();
        echo '</pre>';
    }

    public function fixPromo(Request $request)
    {
        global $dbLink;
        $dbLink = new \mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $transaction = new \Transactions($dbLink);
        $bonus = \App\Entities\Bonus::find(1);


        $users = DB::select(DB::raw('(select referrer_id, COUNT(1)as total_count from `transactions` inner join `users` on `users`.`id` = `transactions`.`fromId` where `transactions`.`timestamp` between \'2018-11-06 00:01:03\' and \'2018-11-13 00:00:00\' and exists (select * from `tree` where `transactions`.`affecting` = `tree`.`id` and `type` = \'1\' and `active` = \'4\') and exists (select * from `users` where `transactions`.`fromId` = `users`.`id` and exists (select * from `orders` where `users`.`id` = `orders`.`user_id` and `orders`.`timestamp` between \'2018-11-06 00:01:03\' and \'2018-11-13 00:00:00\' and exists (select * from `order_items` where `orders`.`id` = `order_items`.`order_id` and `product_id` in (\'6122\', \'6123\', \'6124\', \'6125\', \'6126\', \'6127\', \'6128\', \'6129\', \'6130\', \'6131\', \'6132\', \'6133\', \'6134\')))) and `transactions`.`type` = \'4\' GROUP BY users.`referrer_id` HAVING total_count >= 4)')
        );

        foreach ($users as $key => $user)
            $users[$key]->user = User::find($user->referrer_id);

        $output = new StreamOutput(fopen('php://output', 'w'));
        $table = new Table($output);

        $table->setHeaders([
            'User ID',
            'Ref ID',
            'Name',
            'Count',
        ]);

        foreach ($users as $user) {
            $table->addRow([
                $user->user->id,
                $user->user->ref_id,
                $user->user->fullname,
                $user->total_count
            ]);

            if ($request->has('release') && $request->release == true) {
                $bonus_transactionId = $transaction->addTransaction(25, $user->user->id, $user->total_count * 250, 0, 7, 0);
                $bonus_transaction = \App\Entities\Transaction::find($bonus_transactionId);
                $bonus_transaction
                    ->bonus()
                    ->attach($bonus, ['user_id' => $user->user->id]);
            }

        }


//        echo '<pre>';
//        echo "NODES: " . $nodes->count();
//        echo '</pre>';

        echo '<pre>';
        $table->render();
        echo '</pre>';

    }


    public function networkFixTestNativeAscii()
    {
        $users = User::take(13)
            ->latest('id')
            ->get();

        // Format
        $mask = "| %-5.5s | %-4.4s | %-20.20s |\n";

        echo '<pre>';
        printf($mask, 'ID', 'Type', 'Timestamp');

        foreach ($users as $user)
            printf($mask,
                '*****',
                $user->type,
                $user->timestamp);

        echo '</pre>';
    }

    public function networkFixTestAsciiTable()
    {
        $users = User::take(13)
            ->latest('id')
            ->get();

        $output = new StreamOutput(fopen('php://output', 'w'));
        $table = new Table($output);

        $table->setHeaders([
            'ID',
            'Type',
            'Timestamp',
        ]);

        foreach ($users as $user)
            $table->addRow([
                '****',
                $user->type,
                $user->timestamp,
            ]);

        echo '<pre>';
        $table->render();
        echo '</pre>';
    }

    public function networkFixNodeNames()
    {
        ini_set("memory_limit", "-1");
        ini_set('max_execution_time', 300);

//        $debugbar = app('debugbar');
//        $debugbar->disable();
//        debug(0);
        $date = Carbon::parse('2018-06-31 07:19:00', 'America/Denver')
            ->setTimezone(TIMEZONE);

        $nodes = User::whereDoesntHave('nodes', function ($q) {
            $q->where('name', 3);
        })
            ->where('ref_id', 'NOT LIKE', '%SM%')
            ->where('ref_id', 'NOT LIKE', '%ADMIN%')
            ->where('type', '!=', 2)
            ->with('nodes')
            ->get();

        dump($nodes->count());

//        dump($nodes->filter(function ($item) {
//            return !$item->nodes->where('name', 3)->count() > 0;
//        })->toArray());

//        dump($nodes->toArray());
        print "<pre>";
        $mask = "|%5.5s |%-10.10s |%-1.1s |%-30.30s |%-1.1s |%-3.3s |\n";
        printf($mask, 'ID', 'Ref ID', 'Type', 'Timestamp', 'Nodes', 'Status');

        foreach ($nodes as $node) {
            $status = 'REN';
            $nodes_count = $node->nodes->count();

            if ($node->type == 0 || $nodes_count == 0) {
                $status = 'DEL';

                $node->roles()
                    ->detach();

                $node->delete();

                print 'D';
            }

            if ($nodes_count == 3) {

                $affected_nodes = $node->nodes()
                    ->where('type', 2)
                    ->orderBy('id', 'asc')->get();

                foreach ($affected_nodes as $item) {
                    if ($item->position == 1 && $item->type == 2) {
                        $item->name = 2;
//                            $item->save();
                        if ($item->update(['name' => $item->name]))
                            print 'S';
                    }

                    if ($item->position == 2 && $item->type == 2) {
                        $item->name = 3;

                        if ($item->save())
                            print 'S';
                    }
                }

            }


            printf($mask,
                $node->id,
                $node->ref_id,
                $node->type,
                $node->timestamp,
                $nodes_count,
                $status
            );
        }


        echo "</pre>";
    }

    public function networkFixPositionLessNodes()
    {
        $nodes = UserNode::where('pid', '!=', NULL)
            ->where('position', 0)
            ->with('user', 'parent', 'parent.user', 'parent.children')
            ->get();

        dump('count', $nodes->count());

        foreach ($nodes as $node) {
            if ($node->parent->children->count() > 1) {
                $siblings = $node->siblings()->get();

                if ($siblings->count() > 1) {
                    dump('LOL', $node->id);
                    continue;
                }
                $sibling = $siblings->first();

                if ($sibling->position == 0) {
                    dump('LOLZ', $node->id);
                    continue;
                }

                if ($sibling->position == 1)
                    $node->position = 2;
                else
                    $node->position = 1;

                $node->save();

                dump('Two nodes', $node->parent->user->ref_id, 'Active:' . $node->parent->active > 0 ? 'YES' : 'NO');

            } else {

                if ($node->parent->active > 0) {
                    dump('LOLAT', $node->id);
                    continue;
                }

                if ($node->parent->name == 2)
                    $node->position = 2;
                else
                    $node->position = 1;

                $node->save();

                dump('one node', $node->parent->user->ref_id, 'Active:' . $node->parent->active > 0 ? 'YES' : 'NO');
            }
        }

        return 'You are ready to run the tree rebuild.';
    }

    public function diamondDirects()
    {
        $start_date = Carbon::create(2018, 5, 22, 0, 0, 0, TIMEZONE);
        $end_date = Carbon::now(TIMEZONE);

        $users = User::whereHas('directs', function ($q) use ($start_date, $end_date) {
            $q->whereBetween('timestamp', [$start_date, $end_date])
                ->whereHas('primaryNode', function ($q2) {
                    $q2->where('active', 4);
                })->groupBy('referrer_id')->havingRaw('COUNT(*) >= 10');
        })->get();

        $refs = collect();

        dump($users->toArray());
    }

    public function inspectDiamond()
    {
        $ref_ids = [
            'XBA1777',
            'FAT7035',
            'XBA9412',
            'FGD9645',
            'XNC8201',
            'FBA5074',
            'XHA4877',
            'XNC0698',
            'FAT9192',
            'XAT5231',
            'FHA0674',
            'FHA6719',
            'FBA5074',
            'XBA7837',
            'FAT9792',
            'XGD4696',
            'XHA8862',
            'XBA5743'
        ];

        $users = User::whereIn('ref_id', $ref_ids)->with(['directs' => function ($q) {
            $start_date = Carbon::create(2018, 5, 22, 0, 0, 0, TIMEZONE);
            $end_date = Carbon::now(TIMEZONE);
            $q->whereBetween('timestamp', [$start_date, $end_date])
                ->whereHas('primaryNode', function ($q2) {
                    $q2->where('active', 4);
                });
        }, 'directs.primaryNode'])->get();

        dump($users->toArray());

    }

    public function listCards()
    {
        $cards = collect();
        $shops = Shop::where('status', 1)
            ->with(['products' => function ($q) {
                $q
                    ->whereHas('coupons')
                    ->where('product_type', '>',0)
                    ->where('hide', 0);
            }])
            ->get();
        $shops->each(function ($item) use ($cards) {
            $item->products->each(function ($product) use ($cards) {
                $product->product_code_g = strtoupper(str_replace(' ', '', trim($product->product_code)));
                $cards->push($product);
            });
        });


        return view('backend.fixes.list_cards')
            ->with('groups', $cards->groupBy('product_code_g'));
    }

    /*
     * Fix users who purchased a coupon between dates
     * Date1: todo
     * */
    public function fix1(Request $request)
    {

        $result = collect();

        $timezone = 'America/Denver';
        $date_start = Carbon::create(2018, 4, 10, 0, 0, 0, $timezone)
            ->setTimezone('Africa/Cairo');
        $date_end = Carbon::create(2018, 4, 30, 0, 0, 0, $timezone)
            ->setTimezone('Africa/Cairo');

        $cards = UserCard::where(function ($q) use ($date_start, $date_end) {
            $q->whereBetween('created_at',
                [$date_start->toDateTimeString(), $date_end->toDateTimeString()])
                ->orWhereBetween('updated_at',
                    [$date_start->toDateTimeString(), $date_end->toDateTimeString()]);
        })
            ->with('product', 'coupons', 'user')
            ->where('status', 1)
            ->get();

        $i = 0;
        foreach ($cards as $card) {
            $product = $card->product;
            $p_coupons = $product->coupons;
            $p_coupons_count = $product->coupons->sum('count');
            $c_coupons = $card->coupons;


            if ($p_coupons_count != $c_coupons->count()) {
                $i++;
                $product_ids = $p_coupons->pluck('id');
                $card_ids = $c_coupons->pluck('coupon_id');
                $diff_ids = $product_ids->diff($card_ids);
                $diff_count = $p_coupons_count - $c_coupons->count();

                if ($diff_count > 0) {
                    $up_count = $p_coupons
                        ->where('count', '>', 1)
                        ->pluck('count', 'id');
                    $u_count = $c_coupons->groupBy('coupon_id')->map(function ($item, $key) {
                        return $item->count();
                    });
                    $last_diff = $up_count->diff($u_count);

                    if ($last_diff->count() > 0)
                        $diff_ids->push($last_diff->keys());


                    $the_coupons = Coupon::whereIn('id', $diff_ids)->get();

                    $result->push([
                        'card' => $card,
                        'coupons' => $c_coupons,
                        'user' => $card->user,
                        'product' => $product,
                        'shop' => $product->shop,
                        'product_coupons' => $p_coupons_count,
                        'system_diff_count' => $diff_count,
                        'diff_coupons' => $the_coupons
                    ]);

                    if ($request->has('do_add') && $request->do_add == 'do') {
                        if ($diff_count > 0 && $diff_ids->count() > 0)
                            foreach ($diff_ids as $c_id) {
                                $card->user->coupons()->attach($c_id, [
                                    'coupon_id' => $c_id,
                                    'order_id' => $card->order_id,
                                    'user_card_id' => $card->id,
                                    'status' => 0
                                ]);
                            }
                    }

                }


            } else {
//                dump(implode(
//                    ' | ',
//                    [
//                        $product->id,
//                        $product->product_name,
//                        $product->shop->name,
//                        $card->created_at
//                    ]
//                ));

            }
        }

        $data = [
            'cards' => $cards->count(),
            'i' => $i,
            'diff' => $cards->count() - $i
        ];

        return view('backend.fixes.uneven_coupons')
            ->with('result', $result->sortBy(function ($item) {
                return $item['product']->product_code;
            }));
    }
}