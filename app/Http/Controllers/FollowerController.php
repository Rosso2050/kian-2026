<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;

use App\Entities\City;
use App\Entities\Country;
use App\Entities\Follower;
use App\Entities\Govern;
use App\Entities\State;
use App\Entities\FollowerDist;
use App\Entities\FollowerStatus;
use App\Entities\User;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;


class FollowerController extends Controller
{
    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->middleware('auth');
        $this->transaction = $transactionRepository;
    }

    public function buy_pros_create()
    {
        $user = Auth::user();
        $totals = Follower::
        select('country_id', 'governorate_id', 'city_id', 'buyed', DB::raw('count(*) as total'))
            ->where('buyed', 0)
            ->with(['Country', 'Governorate', 'City'])
            ->groupBy('country_id', 'governorate_id', 'city_id')
            ->get();


        return view('site.expected_member.create')
            ->with('title', __('lang.followers'))
            ->with('user', $user)
            ->with('totals', $totals);
    }


    public function buy_pros_store(Request $request)
    {

        $this->validate($request, [
            'count' => 'required|numeric|min:1|max:500',
            'city_id' => 'required|numeric',
            'country_id' => 'required|numeric',
            'governorate_id' => 'nullable|numeric',
        ]);
        $user = Auth::user();
        if (is_null(City::find($request->city_id)) || is_null(Country::find($request->country_id))) {
            return back()->withErrors([__('lang.error')]);
        }

        $governorate_id = $request->governorate_id;
        if (!$governorate_id) {
            $governorate_id = City::where('id', $request->city_id)->value('state_id')
                ?: State::where('country_id', $request->country_id)->value('id');
        }

        $cost = FollowerPrice;


        $balance_em = $this->transaction->balance($user, 'ec');
        $balance_pc = $this->transaction->balance($user, 'pc');


        $res = available_followers($request->city_id, $governorate_id);
        if ($res < $request->count) {
            return back()->withErrors(['العدد المطلوب غير متوفر']);
        }

        $fees = $request->count * $cost;
//todo pc should be used here
        if ($balance_em < $fees && $user->id != ADMINUID) {
            return back()->withErrors([' رصيد حسابك لا يسمح']);
        }

        //=================================================================
        try {
            ini_set('max_execution_time', 90);
            DB::transaction(function () use (
                $request, $fees, $user, $res, $balance_em, $balance_pc, $governorate_id
            ) {

                if ($fees <= $balance_em) {
                    $this->transaction->addTransaction(
                        $user->id,
                        0,
                        $fees,
                        0,
                        1,
                        'Followers ' . $request->amount
                    );
                }
//                elseif ($fees <= $balance_pc) {
//                    $this->transaction->addTransaction(
//                        $user->id,
//                        0,
//                        $fees,
//                        0,
//                        12,
//                        'Followers ' . $request->amount
//                    );
//                }

                $followerQuery = Follower::where('buyed', 0)
                    ->where('country_id', $request->country_id)
                    ->where('city_id', $request->city_id);
                if ($governorate_id) {
                    $followerQuery->where('governorate_id', $governorate_id);
                }
                $to_be_transfered = $followerQuery->orderBy('created_at', 'ASC')->limit($request->count)->get();
                foreach ($to_be_transfered as $to_be_trans_item) {
                    FollowerDist::create(['owner_id' => $user->id, 'follower_id' => $to_be_trans_item->id]);
                    $to_be_trans_item->update(['buyed' => 1]);
                }

            });
        } catch (\Exception $e) {
            return back()->withErrors([__('lang.general_error')]);
        }

        \Session::flash('flash_message', 'تم انهاء العملية بنجاح يرجي سرعة الاتصال بالمرشحين   ');
        return redirect()->back();

    }

    public function change_status($dist_id, $status)
    {
        $ref_id = Input::get('ref_id');
        $bulk = Input::get('bulk');
        if (!is_null($bulk)) {
            $dist_ids = json_decode($dist_id);
            foreach ($dist_ids as $dist_id) {
                $pros = FollowerDist::find($dist_id);
                $pros->status = $status;
                $pros->save();
            }
            return json_encode('done');
        } else {
            if ($status == 4 && !is_null($ref_id)) {
                if (User::where('ref_id', $ref_id)->count() == 0) {
                    return json_encode('error');
                }
            }

            $pros = FollowerDist::find($dist_id);
            $pros->status = $status;
            if ($status == 4 && !is_null($ref_id)) {
                $pros->new_user_id = $ref_id;
            } else {
                $pros->new_user_id = null;
            }
            $pros->save();
            if ($pros->save()) {
                return json_encode('done');
            }
        }

    }

    public function forward($dist_id, $ref_id)
    {
        if (!is_null($ref_id)) {
            if (User::where('ref_id', $ref_id)->count() == 0) {
                return json_encode('error');
            }
            if (strtolower(Auth::user()->ref_id) == strtolower($ref_id)) {
                return json_encode('self');
            }
        }
        $pros = FollowerDist::find($dist_id);
        $pros->forward_id = $ref_id;
        $pros->save();
        if ($pros->save()) {
            return json_encode('done');
        }
    }

    public function transfer_data($ref_id, $amount)
    {
//        $buyed = ProspectDist::pluck('pros_id')->toArray();
        $user = User::where('ref_id', $ref_id)->first();
        if (is_null($user) || Follower::where('buyed', 0)->count() < $amount) {
            dump('Something Wrong');
            return;
        }


        foreach (Follower::where('buyed', 0)->where('created_at', '>', '2020-05-10')->get() as $item) {
            $new_ProspectDist = new FollowerDist();
            $new_ProspectDist->pros_id = $item->id;
            $new_ProspectDist->owner_id = $user->id;
            $new_ProspectDist->save();
            $ex = Follower::find($item->id);
            $ex->buyed = 1;
            $ex->save();
            dump($item->id);
        }


//        foreach (ExpectedMember::whereNotIn('id', $buyed)->where('created_at','<','2020-05-02')->orderBy('id','desc')->limit($amount/2)->get() as $item) {
//            $new_ProspectDist = new ProspectDist();
//            $new_ProspectDist->pros_id = $item->id;
//            $new_ProspectDist->owner_id = $user->id;
//            $new_ProspectDist->save();
//            dump($item->id);
//        }
//        foreach (ExpectedMember::whereNotIn('id', $buyed)->where('created_at','<','2020-05-02')->orderBy('id','asc')->limit($amount/2)->get() as $item) {
//            $new_ProspectDist = new ProspectDist();
//            $new_ProspectDist->pros_id = $item->id;
//            $new_ProspectDist->owner_id = $user->id;
//            $new_ProspectDist->save();
//            dump($item->id);
//        }
        dump('Success');
    }


    public function expected_admin_index()
    {
        ini_set('max_execution_time', 90);
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if (!is_null(Input::get('start_date')) && !is_null(Input::get('end_date')))
            $dates = [
                Carbon::createFromTimestamp(Input::get('start_date'))->startOfDay(),
                Carbon::createFromTimestamp(Input::get('end_date'))->endOfDay()
            ];
        //=======================================================================================
//        $buyed = ProspectDist::pluck('pros_id')->toArray();
//        $expected_members = \DB::table('expected_members')
//            ->leftJoin('prospect_dists','expected_members.id','=','prospect_dists.pros_id')
//            ->whereNull('prospect_dists.pros_id')
//            ->get();
        $expected_members = Follower::where('buyed', 0)->whereBetween('created_at', $dates)->orderby('govern', 'desc')->get();
//        $expected_members = ExpectedMember::whereNotIn('id', function($query) {
//            $query->select('pros_id')->from('prospect_dists');
//        })->whereBetween('created_at', $dates)->orderby('govern', 'desc')->get();
        return view('backend.expected_members.index')
            ->with('title', 'New Prospects From: ' . $dates[0]->format('d-m-Y ') . ' To    :' . $dates[1]->format('d-m-Y ') . ' Count >>> ' . count($expected_members))
            ->with('used', 0)
            ->with('dates', $dates)

            ->with('expected_members', $expected_members)
            ->with('menu', $this->adminMenu());
    }

    public function expected_admin_index_used()
    {
        ini_set('max_execution_time', 90);
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if (!is_null(Input::get('start_date')) && !is_null(Input::get('end_date')))
            $dates = [
                Carbon::createFromTimestamp(Input::get('start_date'))->startOfDay(),
                Carbon::createFromTimestamp(Input::get('end_date'))->endOfDay()
            ];
        $querystringArray = ['start_date' => strtotime($dates[0]), 'end_date' => strtotime($dates[0])];
        //=======================================================================================
//        $buyed = ProspectDist::pluck('pros_id')->toArray();
        $expected_members = Follower::where('buyed', 1)->whereBetween('created_at', $dates)->orderby('govern', 'desc')->paginate(100)->appends($querystringArray);
        return view('backend.expected_members.index')
            ->with('title', 'All Used Prospects From: ' . $dates[0]->format('d-m-Y ') . ' To    :' . $dates[1]->format('d-m-Y '))
            ->with('used', 1)
            ->with('dates', $dates)
            ->with('expected_members', $expected_members)
            ->with('menu', $this->adminMenu());
    }

    public function expected_admin_index_used_status($status)
    {
        ini_set('max_execution_time', 90);
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if (!is_null(Input::get('start_date')) && !is_null(Input::get('end_date')))
            $dates = [
                Carbon::createFromTimestamp(Input::get('start_date'))->startOfDay(),
                Carbon::createFromTimestamp(Input::get('end_date'))->endOfDay()
            ];
        $querystringArray = ['start_date' => strtotime($dates[0]), 'end_date' => strtotime($dates[0])];
        //=======================================================================================
//        $buyed = ProspectDist::where('status', $status)->pluck('pros_id')->toArray();
        $expected_members = Follower::where('buyed', 1)->orderby('updated_at', 'desc')->paginate(100)->appends($querystringArray);
        return view('backend.expected_members.index')
            ->with('title', 'Used Prospects (' . FollowerStatus::find($status)->name . ' ) ' . count($expected_members))
            ->with('used', 1)
            ->with('expected_members', $expected_members)
            ->with('menu', $this->adminMenu());
    }

    public function expected_admin_test()
    {
        for ($i = 1; $i < 1707; $i++) {
            if (!is_null(Follower::find($i)) && FollowerDist::where('pros_id', $i)->count() == 0) {
                $new_ProspectDist = new FollowerDist();
                $new_ProspectDist->pros_id = $i;
                $new_ProspectDist->owner_id = 1107;
                $new_ProspectDist->save();
                dump($i);
            }
        }
    }

    public function user_list()
    {
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $totals = Follower::
        select('country_id', 'governorate_id', 'city_id', 'buyed', DB::raw('count(*) as total'))
            ->where('buyed', 0)
            ->with(['Country', 'Governorate', 'City'])
            ->groupBy('country_id', 'governorate_id', 'city_id')
            ->get();
        $followers = FollowerDist::
        where('owner_id', $user->id)
            ->with(['Follower.Country', 'Follower.Governorate', 'Follower.City'])->get();
//        $followers = FollowerDist::
//        where(function ($q) use ($user) {
//            $q->where('owner_id', $user->id)
//                ->whereNull('forward_id');
//        })
//            ->orWhere('forward_id', $user->id)
//            ->with('Follower')->get();

        return view('site.expected_member.index', compact('followers','totals', 'user'));
    }


    public function send(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'ref_id' => 'required|string',
            'amount' => 'required|string',
            'selected_pros' => 'required|string'
        ]);
        $pros_ids = json_decode($request->selected_pros);
        $user = User::where('ref_id', $request->ref_id)->first();
        if (!is_null($user)) {
            $count = 0;
            if (count($pros_ids) > 0) {
                foreach ($pros_ids as $pros_id) {
                    if (!is_null(Follower::find($pros_id)) && FollowerDist::where('pros_id', $pros_id)->count() == 0) {
                        $new_ProspectDist = new FollowerDist();
                        $new_ProspectDist->pros_id = $pros_id;
                        $new_ProspectDist->owner_id = $user->id;
                        $new_ProspectDist->save();
                        $ex = Follower::find($pros_id);
                        $ex->buyed = 1;
                        $ex->save();
                        $count++;
                    }
                }
            }
            $msg = new \FlashMessages();
            $msg->sticky('' . $count . ' Prospects Sent to ' . $user->fullname, null, $msg::SUCCESS);
            return redirect()->back();
        }
    }

    public function buyer_actions(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'selected_pros' => 'required|string',
            'prospect_action' => 'required|string'
        ]);
        $msg = new \FlashMessages();
        if ($validation->fails()) {
            $msg->sticky(' هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        $pros_ids = json_decode($request->selected_pros);
        $user = null;
        if (!is_null($request->actions_ref_id)) {
            $user = User::where('ref_id', $request->actions_ref_id)->first();
        }
        $count = 0;
        if (count($pros_ids) > 0) {
            foreach ($pros_ids as $pros_id) {

                if (!is_null(FollowerDist::find($pros_id))) {
                    $new_ProspectDist = FollowerDist::find($pros_id);
                    if (!is_null($user)) {
                        $new_ProspectDist->forward_id = $user->ref_id;
                    } else {
                        $new_ProspectDist->status = $request->prospect_action;
                    }
                    $new_ProspectDist->save();
                    $count++;
                }
            }
        }
        if ($count == 0) {
            $msg->sticky(' هناك خطأ عام  ', null, $msg::ERROR);
            return redirect()->back();
        }

        $msg->sticky('' . $count . ' Prospects Has Been affected by action', null, $msg::SUCCESS);
        return redirect()->back();
    }

    public function send_older_prospects($count, $ref_id)
    {
//dd($count,$ref_id);

        $user = User::where('ref_id', $ref_id)->first();
        if (!is_null($user)) {
//dd(ExpectedMember::where('buyed',0)->orderBy('created_at','asc')->limit($count)->get(['created_at']));

            foreach (Follower::where('buyed', 0)->where('created_at', '<', '2021-06-14')->orderBy('created_at', 'desc')->limit($count)->get() as $expectedMember) {
                $new_ProspectDist = new FollowerDist();
                $new_ProspectDist->pros_id = $expectedMember->id;
                $new_ProspectDist->owner_id = $user->id;
                $new_ProspectDist->save();
                $expectedMember->buyed = 1;
                $expectedMember->save();
                dump($expectedMember->id);
            }


        }
    }

}
