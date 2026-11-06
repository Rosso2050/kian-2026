<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 7/19/18
 * Time: 9:16 PM
 */

namespace App\Http\Controllers\Backend;


use App\Criteria\TransactionTypeCriteria;
use App\Http\Controllers\Controller;
use App\Repositories\TransactionRepository;
use App\Repositories\TransactionTypeRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class TransactionController extends Controller
{
    protected $transType;
    protected $transaction;

    public function __construct(
        TransactionRepository $transactionRepository,
        TransactionTypeRepository $transactionTypeRepository
    )
    {
        $this->transType = $transactionTypeRepository;
        $this->transaction = $transactionRepository;

        View::share('navbarTitle', 'Transactions Admin');
        View::share('menu', $this->makeMenu('transactions.menu.build', ['types' => $this->transType->all()]));
    }

    public function index()
    {
        $breadcrumbs = $this->breadcrumbs();
        array_pop($breadcrumbs);

        return view('backend.transactions.index')
            ->with('breadcrumbs', $breadcrumbs)
            ->with('title', 'Transactions Admin');
    }

    public function transactionsList($type)
    {
        $transType = $this->transType->find($type);

        $this->transaction
            ->pushCriteria(app('Prettus\Repository\Criteria\RequestCriteria'));

        $this->transaction
            ->pushCriteria(new TransactionTypeCriteria($transType->id));

        $transactions = $this->transaction
            ->orderBy('timestamp', 'desc')
            ->paginate(30);


        return view('backend.transactions.list')
            ->with('title', str_plural($transType->name))
            ->with('breadcrumbs', $this->breadcrumbs())
            ->with('transactions', $transactions);
    }

    public function edit($id)
    {
        $transaction = $this->transaction->find($id);

        return view('backend.transactions.edit')
            ->with('title', 'Edit Transaction: ' . $transaction->id)
            ->with('breadcrumbs', $this->breadcrumbs())
            ->with('transaction', $transaction);
    }

    public function update(Request $request, $id)
    {
        $transaction = $this->transaction->find($id);

        if ($request->cashAmount < 0)
            return redirect()->back()->withAlertDanger("Cash Amount shouldn't be a negative number.");

        $transaction->cashAmount = $request->cashAmount;

        if ($transaction->save())
            return redirect()->back()->withAlertSuccess('Saved.');
        else
            return redirect()->back()->withAlertWarning('Nothing Happened.');

    }

    private function breadcrumbs()
    {
        return [
            [
                'title' => 'Super Admin',
                'url' => route('super_admin.index')
            ],
            [
                'title' => 'Transactions',
                'url' => route('super_admin.transactions.index')
            ]
        ];
    }

}