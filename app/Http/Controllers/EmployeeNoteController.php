<?php

namespace App\Http\Controllers;

use App\Entities\EmployeeNote;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;

class EmployeeNoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::now()->format('Y-m-d');
        if (!EmployeeNote::where('user_id', $user->id)->where('day', $today)->exists()) {
            EmployeeNote::create(['user_id' => $user->id, 'day' => $today]);
        }
        $date_from = !is_null(Input::get('date_from')) ? Input::get('date_from') : Carbon::now()->firstOfMonth()->format('Y-m-d');
        $date_to = !is_null(Input::get('date_to')) ? Input::get('date_to') : Carbon::now()->format('Y-m-d');
        $data = EmployeeNote::where('user_id', $user->id)->whereBetween('day', [$date_from, $date_to])->orderBy('day', 'desc')->get();
        return view('system.employee.reports', compact('data', 'date_from', 'date_to'));
    }


    public function initial_popup($id)
    {
        $user = Auth::user();
        $item = EmployeeNote::findorfail($id);
        if ($item->user_id != $user->id) {
            return json_encode(0);
        }


        $html = '
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">' . $item->day . '</h4>
            </div>
            
            <div class="modal-body">
            <form method="post" action="' . route('emp_reports.store') . '">
            ' . csrf_field() . '    
                    <textarea style="font-size: 16px;" placeholder="' . __('lang.Daily Report') . '" rows="15" class="form-control" name="report">' . $item->report . '</textarea>
                    <input type="hidden" name="id" value="' . $id . '">
                <button  type="submit" class="btn btn-dark text-white btn-block"><i class="fa fa-save"></i> ' . __('lang.save') . '</button>
                </form>
                
            </div>
            <div class="modal-footer">
                
            </div>
            ';
        return ['html' => $html];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $item = EmployeeNote::findorfail($request->id);
		if ($item->day != Carbon::now()->format('Y-m-d')) {
        return back()->withErrors(['لا يمكن تعديل التقرير اليومى ليوم سابق']);
        }
        $item->update(['report' => $request->report]);
        return back()->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function admin()
    {
        $users = User::where('type', 3)->where('id', '!=', 1)->get(['id', 'fullname']);
        if ($users->count() == 0) {
            return back()->withErrors([__('lang.No Data')]);
        }
        $user_id = !is_null(Input::get('user_id')) ? Input::get('user_id') : $users->first()->id;
        $date_from = !is_null(Input::get('date_from')) ? Input::get('date_from') : Carbon::now()->firstOfMonth()->format('Y-m-d');
        $date_to = !is_null(Input::get('date_to')) ? Input::get('date_to') : Carbon::now()->format('Y-m-d');
        $data = EmployeeNote::where('user_id', $user_id)->whereBetween('day', [$date_from, $date_to])->orderBy('day', 'desc')->get();
        return view('system.reports.emp_daily_reports', compact('data', 'users', 'user_id', 'date_from', 'date_to'));
    }


}
