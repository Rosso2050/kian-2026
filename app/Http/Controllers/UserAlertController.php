<?php

namespace App\Http\Controllers;

use App\Entities\User;
use App\Entities\UserAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAlertController extends Controller
{
    public function initial_popup($user_id)
    {
        $user = User::findorfail($user_id);
        $alert = UserAlert::where('user_id', $user_id)->first();

        $html = '
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title ">' . $user->fullname . ' ' . $user->ref_id . '</h4>
            </div>
            
            <div class="modal-body">
            <strong class="text-danger">هذا الاشعار سيظهر دائما للعميل داخل حسابه حتى يتم حذفه من خلالكم عن طريق مسح الرسالة من هنا والضغط على حفظ</strong>
            <form method="post" action="' . route('admin.user-alerts.store') . '">
            ' . csrf_field() . '    
                <input type="hidden" name="user_id" id="user_id" value="'.$user_id.'">
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <label style="font-size: 16px;font-weight: 700;" class="form-label"> Alert الاشعار</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                        <textarea rows="5" style="font-size: 16px" class="form-control" name="note" id="note" >'.($alert->note??'').'</textarea>
                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <button class="btn btn-primary" type="submit">Save حفظ</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                
            </div>
            ';
        return ['html' => $html];
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|numeric|exists:users,id'
        ]);
        $user = User::findorfail($request->user_id);
        $alert = UserAlert::where('user_id', $request->user_id)->first();
        if (is_null($request->note) || $request->note == "") {
            $alert->delete();
            return back()->with('flash_message', __('lang.data_has_been_saved'));
        }

        UserAlert::updateOrCreate(['user_id' => $user->id], ['note' => $request->note, 'created_by' => Auth::id()]);
        return back()->with('flash_message', __('lang.data_has_been_saved'));

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Entities\UserAlert $userAlert
     * @return \Illuminate\Http\Response
     */
    public function show(UserAlert $userAlert)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Entities\UserAlert $userAlert
     * @return \Illuminate\Http\Response
     */
    public function edit(UserAlert $userAlert)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Entities\UserAlert $userAlert
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, UserAlert $userAlert)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Entities\UserAlert $userAlert
     * @return \Illuminate\Http\Response
     */
    public function destroy(UserAlert $userAlert)
    {
        //
    }
}
