<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\CoPartner;
use App\Entities\CoPartnerCycle;
use App\Entities\Coupon;
use App\Entities\FreqQuestion;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Question;
use App\Entities\QuestionCategory;
use App\Entities\UserCard;
use App\Entities\UserCoupon;
use App\Entities\UserNode;
use Carbon\Carbon;
use Cassandra\Cluster\Builder;
use http\Client\Curl\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class CoPartnerController extends Controller
{
    public function __construct()
    {
        View::share('menu', $this->adminMenu());
    }

    public function index()
    {
        $title='Co Partner';
        $copartners=CoPartner::all();
        return view('backend.copartner.index',compact('copartners','title'));
    }

    public function create()
    {
        $title='Co Partner Create';
        return view('backend.copartner.create',compact('title'));
    }

    public function orders(Request $request,$copartner_id)
    {
        $co_partner=CoPartner::findorfail($copartner_id);
//        $all_orders=\App\Entities\Order::where('status',2)->pluck('id');
//        $all_copartner_orders=Order::where('status',2)->whereHas('products',function ($query) {
//            $query->where('copartner_id', 1);
//        })->with('items')->get();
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




        $all_copartner_order_items=OrderItem::whereHas('product',function ($query) use($copartner_id){
            $query->where('copartner_id', $copartner_id);
        })->whereHas('order',function ($query) use($dates) {
            $query->whereIn('status', [1,2])->whereBetween('timestamp',$dates);
        })->with('order')->with('product')->get();

        $all_copartner_order_price=OrderItem::whereHas('product',function ($query) use($copartner_id){
            $query->where('copartner_id', $copartner_id);
        })->whereHas('order',function ($query)use($dates) {
            $query->whereIn('status', [1,2])->whereBetween('timestamp',$dates);
        })->sum('price');

        $title=$co_partner->name.' Orders';
        return view('backend.copartner.orders',compact('title','co_partner','all_copartner_order_price','all_copartner_order_items','dates'));
    }

    //===============================================================================================
    //===============================================================================================
    public function cycle_create($copartner_id)
    {
        $co_partner=CoPartner::findorfail($copartner_id);
        $title=$co_partner->name.' Cycles';
        return view('backend.copartner.create_cycle',compact('title','co_partner'));
    }

    public function cycle_store(Request $request)
    {
        $co_partner=CoPartner::findorfail($request->copartner_id);
        $msg = new \FlashMessages();
        $validation = Validator::make($request->all(), [
            'cashAmount' => 'required|numeric|min:1',
            'created_at' => 'required|string'
        ]);
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);

            return redirect()->back();
        } else {
            $new_copartner_cycle = new CoPartnerCycle();
            $new_copartner_cycle->co_partner_id = $request->copartner_id;
            $new_copartner_cycle->cashAmount = $request->cashAmount;
            $new_copartner_cycle->created_at = Carbon::parse($request->created_at);
            $new_copartner_cycle->save();

            $msg->sticky('<i class="fa fa-check"></i>تم تسجيل الدفعة   ', null, $msg::SUCCESS);
            return redirect(route('admin.copartner.cycle.index',['id'=>$request->copartner_id]));
        }
    }
    public function cycle_index(Request $request,$copartner_id)
    {
        $co_partner=CoPartner::findorfail($copartner_id);
        $title=$co_partner->name.' Cycles';
        $all_cycles=CoPartnerCycle::where('co_partner_id',$copartner_id)->get();



        $all_copartner_order_items=OrderItem::whereHas('product',function ($query) use($copartner_id){
            $query->where('copartner_id', $copartner_id);
        })->whereHas('order',function ($query)  {
            $query->whereIn('status', [1,2]);
        })->with('order')->with('product')->get();

        return view('backend.copartner.cycles',compact('title','co_partner','all_cycles','all_copartner_order_items'));
    }
    public function store(Request $request)
    {
        $msg = new \FlashMessages();
        $validation = Validator::make($request->all(), [
            'name' => 'required|string',
            'mobile' => 'required|string',
            'email' => 'required|string|unique:co_partners',
            'commer_number' => 'required|string',
            'tax_number' => 'required|string',

        ]);
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);

            return redirect()->back();
        } else {
            $new_copartner = new CoPartner();
            $new_copartner->name = $request->name;
            $new_copartner->email = $request->email;
            $new_copartner->mobile = $request->mobile;
            $new_copartner->commer_number = $request->commer_number;
            $new_copartner->tax_number = $request->tax_number;
            $new_copartner->save();

            $msg->sticky('<i class="fa fa-check"></i>تم تسجيل المستثمر  ', null, $msg::SUCCESS);
            return redirect(route('admin.copartner.index'));
        }
    }



}