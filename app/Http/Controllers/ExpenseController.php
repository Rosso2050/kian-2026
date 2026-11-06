<?php

namespace App\Http\Controllers;

use App\Entities\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Expense::query();
        $date_from = Input::get('date_from') ?? Carbon::now()->firstOfMonth()->format('Y-m-d');
        $date_to = Input::get('date_to') ?? Carbon::now()->format('Y-m-d');
        $description = Input::get('description') ?? null;
        $data->whereBetween('created_at', [$date_from.' 00:00', $date_to.' 23:59']);
        if(!is_null($description)){
            $data->where('description','LIKE','%'.$description.'%');
        }
        $category = !is_null(Input::get('category'))?Input::get('category'):null;
        if ($category) {
            $data->where('category', $category);
        }
//        dd($category);
        $data = $data->orderBy('created_at', 'desc')->get();
        return view('system.expenses.index', compact('description','data', 'category', 'date_from', 'date_to'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('system.expenses.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $photo=null;
        $valid = ['jpg', 'jpeg', 'png', 'gif'];
        $item=Expense::create([
            'category' => $request->category,
            'description' => $request->description,
            'amount' => $request->amount,
            'file' => null,
            'created_at' => $request->created_at,
        ]);
        if ($request->has('file')) {
            $image = $request->file('file');
            if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/expenses');
                $image->move($destinationPath, $name_photo);
                $item->file = $name_photo;
                $item->save();
            }
        }

        return redirect(route('admin.expenses.index'))->with('flash_message',__('lang.data_has_been_saved'));
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Entities\Expense $expense
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $expense=Expense::findorfail($id);

        return view('system.expenses.edit',compact('expense'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Entities\Expense $expense
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $expense=Expense::findorfail($request->id);
        $photo=null;
        $valid = ['jpg', 'jpeg', 'png', 'gif'];
        $expense->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'file' => null,
            'created_at' => $request->created_at,
        ]);
        if ($request->has('file')) {
            $image = $request->file('file');
            if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/expenses');
                $image->move($destinationPath, $name_photo);
                $expense->file = $name_photo;
                $expense->save();
            }
        }

        return redirect(route('admin.expenses.index'))->with('flash_message',__('lang.data_has_been_saved'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Entities\Expense $expense
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $expense=Expense::findorfail($id);
        $file_photo = (public_path() . '/expenses/' . $expense->file);
        if (file_exists($file_photo)) {
            \File::delete($file_photo);
        }
        $expense->delete();
        return redirect(route('admin.expenses.index'))->with('flash_message',__('lang.data_has_been_saved'));
    }
}
