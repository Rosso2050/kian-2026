<?php

namespace App\Http\Controllers;

use App\Entities\BulkGroup;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BulkGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=BulkGroup::orderBy('updated_at','desc')->get();

        $default_start_date = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $default_end_date = Carbon::now()->toDateString();

        return view('system.group_bulks.index',compact('data'))
            ->with('default_start_date', $default_start_date)
            ->with('default_end_date', $default_end_date);
    }

    public function preview(Request $request)
    {
        $this->validate($request, [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'filter_mode' => 'required|in:created,orders,checks',
        ]);

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->endOfDay();

        $filterMode = $request->input('filter_mode');

        $preview_users = User::query()
            ->select(['id', 'ref_id', 'fullname', 'mobile', 'created_at'])
            ->where(function ($q) use ($start, $end, $filterMode) {
                if ($filterMode === 'created') {
                    $q->whereBetween('created_at', [$start, $end]);
                } elseif ($filterMode === 'orders') {
                    $q->whereExists(function ($t) use ($start, $end) {
                        $t->select(DB::raw(1))
                            ->from('transactions')
                            ->whereColumn('transactions.fromId', 'users.id')
                            ->where('transactions.type', 3)
                            ->whereBetween('transactions.timestamp', [$start, $end]);
                    });
                } elseif ($filterMode === 'checks') {
                    $q->whereExists(function ($t) use ($start, $end) {
                        $t->select(DB::raw(1))
                            ->from('transactions')
                            ->whereColumn('transactions.toId', 'users.id')
                            ->where('transactions.type', 5)
                            ->whereBetween('transactions.timestamp', [$start, $end]);
                    });
                }
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $preview_mobiles = $preview_users
            ->pluck('mobile')
            ->filter(function ($mobile) {
                return !is_null($mobile) && trim($mobile) !== '';
            })
            ->map(function ($mobile) {
                return trim($mobile);
            })
            ->unique()
            ->values()
            ->implode(',');

        $data = BulkGroup::orderBy('updated_at', 'desc')->get();

        $titlePrefix = $filterMode === 'created' ? 'Created' : ($filterMode === 'orders' ? 'Orders' : 'Checks');
        $preview_title = "Mobiles {$titlePrefix} {$start->toDateString()} to {$end->toDateString()}";

        return view('system.group_bulks.index', compact('data'))
            ->with('preview_users', $preview_users)
            ->with('preview_mobiles', $preview_mobiles)
            ->with('preview_start_date', $start->toDateString())
            ->with('preview_end_date', $end->toDateString())
            ->with('preview_filter_mode', $filterMode)
            ->with('preview_title', $preview_title);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'title'=>'required|string|unique:bulk_groups,title',
            'mobiles'=>'required|string|min:12',
        ]);

        BulkGroup::create(['title'=>$request->title,'mobiles'=>json_encode($request->mobiles)]);
        return redirect(route('admin.bulk.groups.index'))->with('flash_message',__('lang.data_has_been_saved'));
    }

    public function send_sms($id)
    {
        $user_group=BulkGroup::findorfail($id);
        return view('system.group_bulks.send_sms',compact('user_group'));
    }
    public function edit($id)
    {
        $user_group=BulkGroup::findorfail($id);
        $selected=$user_group->Users;
        return view('system.group_bulks.edit',compact('user_group','selected'));
    }
    public function update(Request $request)
    {
        $this->validate($request,[
            'title'=>'required|unique:bulk_groups,title,'.$request->id,
            'mobiles'=>'required|string|min:1',
        ]);

        BulkGroup::find($request->id)->update(['title'=>$request->title,'mobiles'=>json_encode($request->mobiles)]);
        return back()->with('flash_message',__('lang.data_has_been_saved'));
    }
    public function send_sms_execute(Request $request)
    {
        $user_group=BulkGroup::findorfail($request->id);

        bulk_send_sms(intval($request->language),json_decode($user_group->mobiles),$request->message);
        return redirect(route('admin.bulk.groups.index'))->with('flash_message','تم ارسال الرسالة بنجاح');
    }
}
