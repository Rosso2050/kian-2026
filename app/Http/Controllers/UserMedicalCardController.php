<?php

namespace App\Http\Controllers;

use App\Entities\Order;
use App\Entities\User;
use App\Entities\UserMedicalCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class UserMedicalCardController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function new_users()
    {
        $search = Input::get('search');

        $orders = Order::whereHas('products', function ($q) {
            $q->where('has_medical_card', 1);
        })->whereDoesntHave('medical_card')
            ->get(['id', 'user_id']);

        foreach ($orders as $order) {
            UserMedicalCard::firstOrCreate(['user_id' => $order->user->id, 'order_id' => $order->id]);
        }
        $data = null;
        if (!is_null($search)) {
            $data = UserMedicalCard::query();
            $data->where('status', 0);
            $data->whereHas('user', function ($q) use ($search) {
                $q->where('fullname', 'LIKE', '%' . $search . '%');
                $q->orwhere('national_id', 'LIKE', '%' . $search . '%');
                $q->orwhere('ref_id', 'LIKE', '%' . $search . '%');
            });
            $data = $data->orderBy('updated_at', 'desc')->with(['order', 'user:users.id,fullname,ref_id'])->paginate(100);
        } else {
            $data = UserMedicalCard::where('status', 0)->orderBy('updated_at', 'desc')->with(['order', 'user:users.id,fullname,ref_id'])->paginate(100);
        }

        return view('system.med_card.new_users', compact('data'));
    }

    public function activated_users()
    {
        $search = Input::get('search');

        $data = null;
        if (!is_null($search)) {
            $data = UserMedicalCard::query();
            $data->where('status','>', 0);
            $data->whereHas('user', function ($q) use ($search) {
                $q->where('fullname', 'LIKE', '%' . $search . '%');
                $q->orwhere('national_id', 'LIKE', '%' . $search . '%');
                $q->orwhere('ref_id', 'LIKE', '%' . $search . '%');
            });
            $data = $data->orderBy('updated_at', 'desc')->with(['order', 'user:users.id,fullname,ref_id'])->paginate(100);
        } else {
            $data = UserMedicalCard::where('status','>', 0)->orderBy('updated_at', 'desc')->with(['order', 'user:users.id,fullname,ref_id'])->paginate(100);
        }

        return view('system.med_card.activated_users', compact('data'));
    }

    public function activate_store(Request $request)
    {
        $this->validate($request, [
            'fullname' => 'required|string',
            'file' => 'required|file',
            'id' => 'required|exists:user_medical_cards',
        ]);

        $item = UserMedicalCard::findorfail($request->id);
        $valid = ['jpg', 'jpeg', 'png', 'gif'];
        if ($request->has('file')) {
            $image = $request->file('file');
            if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {

                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/medical_cards');
                $image->move($destinationPath, $name_photo);
                $request->merge(['photo' => $name_photo]);
            }
        }

        $request->merge(['status' => 1]);
        $item->update($request->all());
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function activate_draw($id)
    {
        $item = UserMedicalCard::findorfail($id);
        $html = '<div class="modal-header" style="justify-content: unset;">
                <button type="button" class="btn btn-danger pull-right" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true" class="btn btn-danger" >&times;</span></button>
                <h4 id="general_modal_title">' . __('lang.activate_medical_card') . '[ ' . $item->user->fullname . ']   ' . $item->user->ref_id . '</h4>
            </div>
           <form action="' . route('admin.med_card.activate') . '" method="post" enctype="multipart/form-data">
            <div id="general_modal_body" class="modal-body"><input type="hidden" name="id" value="' . $id . '">
            ' . csrf_field() . '
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="fullname">' . __('lang.fullname') . '</label>
                            <input type="text" class="form-control" 
                                   name="fullname" id="fullname"  placeholder="اسم المستفيد بالكامل باللغة العربية" 
                                   required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="photo">' . __('lang.photo') . '</label>
                            <input type="file" id="file" class="form-control" 
                                   name="file" required>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" id="pinCode_submit" class="btn btn-danger">' . __('lang.submit') . '</button>
            </div>
            </form>';
        return json_encode($html);

    }

    public function change_status(Request $request)
    {
        $item=UserMedicalCard::findorfail($request->id);
        $item->status=$request->status;$item->save();
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Entities\UserMedicalCard $userMedicalCard
     * @return \Illuminate\Http\Response
     */
    public function show(UserMedicalCard $userMedicalCard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Entities\UserMedicalCard $userMedicalCard
     * @return \Illuminate\Http\Response
     */
    public function edit(UserMedicalCard $userMedicalCard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Entities\UserMedicalCard $userMedicalCard
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, UserMedicalCard $userMedicalCard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Entities\UserMedicalCard $userMedicalCard
     * @return \Illuminate\Http\Response
     */
    public function destroy(UserMedicalCard $userMedicalCard)
    {
        //
    }
}
