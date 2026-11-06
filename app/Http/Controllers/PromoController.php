<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Promo;
use App\Entities\Transaction;
use App\Entities\UserNode;
use App\Repositories\PromoRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class PromoController extends Controller
{
    protected $promo;

    public function __construct(PromoRepository $promoRepository)
    {
    }

    public function index()
    {
		promo_stations();
        $promos = Promo::all();
        return view('system.super_admin.promos.index')
            ->with('promos', $promos)
            ->with('title', 'Manage Promos');
    }

    public function edit($id)
    {
        $title='Promo`s';
        $promo = Promo::findorfail($id);
        return \view('system.super_admin.promos.edit', compact('promo', 'title'));
    }
    public function show_history($id)
    {
        $title='Promo`s';
        $promo = Promo::findorfail($id);
        $total=Transaction::where('affecting','LIKE','%'.'Station-'.'%')->where('type',7)->sum('cashAmount');
        $transactions=Transaction::where('affecting','LIKE','%'.'Station-'.'%')
            ->where('type',7)
            ->with(['to:id,fullname,ref_id'])
            ->orderBy('timestamp','desc')
            ->get()
            ->groupBy(['affecting']);

        return \view('system.super_admin.promos.history_show', compact('promo', 'title','transactions','total'));
    }

    public function update(Request $request)
    {
        $item=Promo::find($request->id);
        $item->update(['attributes'=>json_encode($request->data)]);
        return redirect(route('admin.promo.index'))->with('flash_message',__('lang.data_has_been_saved'));
    }

    public function togglePromo(Request $request)
    {

        $promo = Promo::find($request->promoId);
        $promo->status = $promo->status ? 0 : 1;
        if ($promo->save())
            return redirect()->back()->with('flash_message', 'Promo status updated.');
        else
            return redirect()->back()->withErrors('Something went wrong!');

    }
}