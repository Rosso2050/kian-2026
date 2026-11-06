<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-18
 * Time: 19:50
 */

namespace App\Http\Controllers\Backend\Finance;


use App\Entities\Follower;
use App\Entities\Govern;
use App\Entities\OrderItem;
use App\Entities\Payment;
use App\Entities\FollowerDist;
use App\Repositories\OrderItemRepository;
use App\Repositories\ProductRepository;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CreditController extends Controller
{

    protected $products;

    protected $orderItem;

    protected $bvTimeFrames = [
        'duxp' => [
            750 => [
                'start_date' => null,
                'end_date' => '2019-02-05 00:00:00',
            ],
            1000 => [
                'start_date' => '2019-02-05 00:00:00',
                'end_date' => null
            ]
        ],
        'brvp' => [
            2000 => [
                'start_date' => null,
                'end_date' => '2018-10-29 00:00:00',
            ],
            1000 => [
                'start_date' => '2018-10-29 00:00:00',
                'end_date' => null,
            ]
        ],
        'fmb' => [
            8000 => [
                'start_date' => null,
                'end_date' => '2019-06-18 00:00:00',
            ],
            6000 => [
                'start_date' => '2019-06-18 00:00:00',
                'end_date' => null,
            ]
        ]
    ];

    protected $creditTypes = [
        'Purchase Credit from Packages'
    ];

    protected $packages = [
        'BPP',
        'BPP2',
        'BPP3',
        'pop',
        'duxp',
        'brvp',
        'ultp',
        'mxp',
        'fmb',
        'tri',
//        'mini-arb',
//        'arb-p',
        'UDEP',
        'ddep',
        'duxp 2',
        'ultp 2',
        'DRMV',
        'DRMIII',
        'DRMVII'
    ];

    public function __construct(
        ProductRepository $productRepository,
        OrderItemRepository $orderItemRepository
    )
    {
        parent::__construct();

        $this->breadcrumbs(
            [
                'title' => 'Credit',
                'url' => '#'
            ]
        );

        $this->orderItem = $orderItemRepository;
        $this->products = $productRepository;

        // self help
        $this->bvTimeFrames = collect($this->bvTimeFrames);
    }

    public function purchaseCredit()
    {

        ini_set('max_execution_time',300);
        // Required Repository when it shouldn't due to lack of structure in Product Model
        /** @var TransactionRepository $transactions */
        $transactions = app()
            ->make('App\Repositories\TransactionRepository');

        $lang = [
            'sales' => 'Sales',
            'purchase_credit' => 'Total Purchase Credit',
            'purchase_credit_idle' => 'Inactive Purchase Credit', // In active purchase credit
            'purchase_credit_in' => 'Active Purchase Credit',
            'purchase_credit_out' => 'Spent',
            'purchase_credit_expired' => 'Expired',
            'purchase_credit_remaining' => 'Remaining'
        ];
        // Prototype
        $totals = [
            'sales' => null,

//            'purchase_credit_idle' => null, // In active purchase credit
//            'purchase_credit_in' => null,

            'purchase_credit' => null,
            'purchase_credit_expired' => null,
            'purchase_credit_out' => null,
            'purchase_credit_remaining' => null
        ];

        // Packages
        $products = $this->orderItem
            ->scopeQuery(function ($model) {
                return $model
                    ->join('products', 'products.id', '=', 'order_items.product_id')
                    ->where('product_cashback', '>', 0)
                    ->whereIn('product_code', $this->packages)
                    ->groupBy('product_code');
            })
            ->orderBy('product_code', 'asc')
            ->findWhere([['pc', '>', 0]], [
                'product_code',
                'product_name',
                'product_cashback',
                'pc',
                DB::raw('SUM(quantity) as sales'),
                DB::raw('SUM(quantity * pc) as total_pc'),

//                DB::raw('GROUP_CONCAT(DISTINCT(products.id)) as product_ids')
            ]);
        // Calculate spent
        $products->each(function ($product) {
            $product->product_code = strtoupper($product->product_code);
            $product->spent = $this->packagePcSpent($product);
            $product->merged = false;
        });

        $merge = collect([
//            'FMB' => ['ARB-P'],
//            'DUXP' => [ 'DUXP 2'],
//            'MXP' => ['MINI-ARB']
        ]);

        $merge->each(function ($codes, $key) use ($products) {
            $product = $products->where('product_code', $key)
                ->first();

            $toMerge = $products->whereIn('product_code', $codes);

            $product->sales += $toMerge->sum('sales');
            $product->spent += $toMerge->sum('spent');
            $product->total_pc += $toMerge->sum('total_pc');
            $product->merged = true;
            $product->merged_with = $toMerge->pluck('product_code')->implode(', ');

            return $product;
        });

        $products = $products->reject(function ($product) use ($merge) {
            return in_array($product->product_code, $merge->values()->flatten()->toArray());
        });
        $prospects_summary=[];
        foreach (Govern::all() as $govern) {
            //---------------------------
            $govern_total=Follower::where('govern',$govern->id)->pluck('id');
            $govern_used=Follower::where('buyed',1)->where('govern',$govern->id)->count();
            $govern_avail=$govern_total->count()-$govern_used;
            $prospects_summary[]=['gov_name'=>$govern->name,'total'=>$govern_total->count(),'used'=>$govern_used,'avail'=>$govern_avail];
        }
        //=============================================================
        $prospects_New_Sold=[];
        for ($i=0 ;$i<30;$i++){
            $date= date('Y-m-d', strtotime('today - '.$i.' days'));
            $new_pros=Follower::whereBetween('created_at',[$date.' 00:00:00',$date.' 23:59:59'])->pluck('id')->toArray();
            $new_sold=FollowerDist::whereBetween('created_at',[$date.' 00:00:00',$date.' 23:59:59'])->whereIn('pros_id',$new_pros)->count();
            $total_sold=FollowerDist::whereBetween('created_at',[$date.' 00:00:00',$date.' 23:59:59'])->count();
            $prospects_New_Sold[]=['date'=>$date,'New'=>count($new_pros),'New_Sold'=>$new_sold,'Total_Sold'=>$total_sold];
        }


        //=============================================================

        $totals['purchase_credit'] = $products->sum(function ($product) {
            return $product->total_pc;
        });

        $totals['sales'] = $products->sum('sales');

        $totals['purchase_credit_in'] = $transactions
            ->total(['type' => '11'], 'cashAmount');

        $totals['purchase_credit_out'] = $transactions
            ->total(['type' => '12'], 'cashAmount');

        $totals['purchase_credit_expired'] = $transactions
            ->total(['type' => '20'], 'cashAmount');

//        $totals['purchase_credit_idle'] = $totals['purchase_credit'] - $totals['purchase_credit_in'];

        $totals['purchase_credit_remaining'] = $totals['purchase_credit'] - ($totals['purchase_credit_out'] + $totals['purchase_credit_expired']);


        $totals_ESMC_Course = OrderItem::whereHas('product', function ($q) {
            $q->where('product_code', 'ESMC');
        })->sum('quantity');

        $totals_BPP = OrderItem::whereHas('product', function ($q) {
            $q->whereIn('product_code', ['BPP','MHAL210','MHALVIP','MHAL180', 'BPP2', 'BPP3','DRMI','DRMIII','DRMV','DRMVII','VIPN']);
        })->sum('quantity');
        $totals_VIP = OrderItem::whereHas('product', function ($q) {
            $q->where('product_code', ['UDEP', 'DDEP']);
        })->sum('quantity');
        $all_payments=Payment::where('status',2)->get();

        return view($this->viewPrefix . '.credit.purchase_credit.table')
            ->with('packages', $products)
            ->with('all_payments', $all_payments)
            ->with('lang', $lang)
            ->with('totals', $totals)
            ->with('breadcrumbs', $this->breadcrumbs)
            ->with('title', 'Purchase Credit')
            ->with('totals_ESMC_Course', $totals_ESMC_Course)
            ->with('totals_BPP', $totals_BPP)
            ->with('prospects_summary', $prospects_summary)
            ->with('prospects_New_Sold', $prospects_New_Sold)
            ->with('totals_VIP', $totals_VIP);
    }

    public function packagePcSpent($product)
    {
        /** @var TransactionRepository $transactions */
        $transactions = app()
            ->make('App\Repositories\TransactionRepository');

        $code = strtolower($product->product_code);
        $pc = $product->pc;

        $spent = $transactions
            ->scopeQuery(function ($model) use ($code, $pc) {
                $query = $model->whereIn('fromId', function ($q) use ($code, $pc) {
                    $q->from('user_cards')
                        ->select('user_id')
                        ->whereNull('deleted_at')
                        ->whereIn('product_id', function ($q) use ($code) {
                            $q->from('products')
                                ->select('id')
                                ->where('product_code', $code);
                        });

                    if ($this->bvTimeFrames->has($code) && false) {
                        $pc_entry = collect($this->bvTimeFrames
                            ->get($code))
                            ->get($pc);

                        if (!$pc_entry['start_date'])
                            $q->where('user_cards.created_at', '<', Carbon::parse($pc_entry['end_date']));

                        if (!$pc_entry['end_date'])
                            $q->where('user_cards.created_at', '>=', Carbon::parse($pc_entry['start_date']));
                    }

                });

                return $query;
            });

        return $spent->findWhere([['type', '=', 12]], [
            DB::raw('SUM(cashAmount) as total')
        ])->first()
            ->total ?: 0;

    }
}