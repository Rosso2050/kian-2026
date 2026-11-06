<?php

namespace App\Http\Controllers;

use App\Entities\Order;
use App\OrderContract;
use Illuminate\Http\Request;

class OrderContractController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function index()
    {
        $orders=Order::whereHas('products',function ($q){
            $q->where('product_type','>',0);
        })->get();
        foreach ($orders as $order){
            OrderContract::updateOrCreate(['order_id'=>$order->id]);
        }
        $data = OrderContract::orderBy('updated_at','desc')
            ->whereHas('User', function ($q) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                });
            })
            ->with(['Order', 'User:users.id,fullname,ref_id'])->paginate(100);

        return view('system.shop.contracts.index', compact('data'));
    }

    public function contract_print(Request $request)
    {
        $item=OrderContract::findorfail($request->id);
        $item->update(['print'=>$request->print]);
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return back();
    }
    public function contract_send(Request $request)
    {
        $item=OrderContract::findorfail($request->id);
        $item->update(['print'=>(!is_null($item->print)?$item->print:date('Y-m-d')),'send'=>$request->send]);
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return back();
    }
    public function contract_file(Request $request)
    {
        $item=OrderContract::findorfail($request->id);
        $valid = ['jpg', 'jpeg', 'png', 'gif'];

        if ($request->has('file')) {
            if ($request->has('file')) {
                $image = $request->file('file');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/contracts');
                    $image->move($destinationPath, $name_photo);
                    $item->file = $name_photo;
                    $item->save();
                }
            }
        }else{
            $file_photo = (public_path() . '/contracts/' . $item->file);
            if (file_exists($file_photo)) {
                \File::delete($file_photo);
            }
        }
        $item->update(['print'=>(!is_null($item->print)?$item->print:date('Y-m-d')),'send'=>(!is_null($item->send)?$item->send:date('Y-m-d'))]);
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return back();
    }
}
