<?php

namespace App\Http\Controllers;

use App\Entities\User;
use App\Entities\UserGroup;
use Illuminate\Http\Request;

class UserGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=UserGroup::orderBy('updated_at','desc')->get();

        return view('system.user_groups.index',compact('data'));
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
            'title'=>'required|string|unique:user_groups,title',
            'user_ids'=>'required|array',
        ]);
        if(count($request->user_ids)<1){
            return back()->withErrors([__('lang.error')]);
        }
        UserGroup::create(['title'=>$request->title,'user_ids'=>json_encode($request->user_ids)]);
        return back()->with('flash_message',__('lang.data_has_been_saved'));
    }

    public function send_sms($id)
    {
        $user_group=UserGroup::findorfail($id);
        return view('system.user_groups.send_sms',compact('user_group'));
    }
    public function edit($id)
    {
        $user_group=UserGroup::findorfail($id);
        $selected=$user_group->Users;
        return view('system.user_groups.edit',compact('user_group','selected'));
    }
    public function update(Request $request)
    {
        $this->validate($request,[
            'title'=>'required|unique:user_groups,title,'.$request->id,
            'user_ids'=>'required|array',
        ]);
        if(count($request->user_ids)<1){
            return back()->withErrors([__('lang.error')]);
        }
        UserGroup::find($request->id)->update(['title'=>$request->title,'user_ids'=>json_encode($request->user_ids)]);
        return back()->with('flash_message',__('lang.data_has_been_saved'));
    }
    public function send_sms_execute(Request $request)
    {
        $user_group=UserGroup::findorfail($request->id);
        $users=User::whereIntegerInRaw('id',$user_group->Users)->pluck('mobile')->toArray();
        send_sms(intval($request->language),$users,$request->message);
        return redirect(route('admin.user.groups.index'))->with('flash_message','تم ارسال الرسالة بنجاح');
    }

    public function send_notification(Request $request)
    {

    }
}
