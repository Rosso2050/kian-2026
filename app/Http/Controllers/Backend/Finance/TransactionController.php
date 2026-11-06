<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-11
 * Time: 21:48
 */

namespace App\Http\Controllers\Backend\Finance;


use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use App\Repositories\TransactionRepository;
use App\Repositories\TransactionTypeRepository;
use Prettus\Repository\Criteria\RequestCriteria;

class TransactionController extends Controller
{
    protected $repository;
    protected $type;
    protected $users;

    public function __construct(
        TransactionTypeRepository $transactionTypeRepository,
        TransactionRepository $transactionRepository,
        UserRepository $userRepository
    )
    {
        parent::__construct();

        $this->breadcrumbs(
            [
                'title' => 'Transactions',
                'url' => route('Finance.transactions.index')
            ]
        );

        $this->repository = $transactionRepository;
        $this->type = $transactionTypeRepository;
        $this->users = $userRepository;

        // Make it searchable
        $this->repository->pushCriteria(app(RequestCriteria::class));
    }

    public function dashboard()
    {

    }

    public function index()
    {
        $transactions = $this->repository
            ->orderBy('id', 'desc')
            ->paginate();

        $data = [
            'breadcrumbs' => $this->breadcrumbs,
            'title' => 'Transactions',
            'transactions' => $transactions,
        ];

        return view($this->viewPrefix . 'transactions.index', $data);
    }

    public function add()
    {
        $types = $this->type->all();

        $data = [
            'breadcrumbs' => $this->breadcrumbs,
            'title' => 'New Transaction',
            'transactionTypes' => $types
        ];

        return view($this->viewPrefix . 'transactions.add', $data);

    }

    public function create(Request $request)
    {
        $supportedTypes = [1, 7];

        $type = $request->get('transaction_type');

        if (!in_array($type, $supportedTypes))
            return redirect()->back()->withAlertWarning('Type is not supported.');

        $from = $this->users
            ->findByField('ref_id', $request->get('from_id'))
            ->first();

        $to = $this->users
            ->findByField('ref_id', $request->get('to_id'))
            ->first();

        if (!$from || !$to)
            return redirect()->back()
                ->withAlertDanger('Invalid DOX-ID provided.');


        if ($type == 1)
            $transaction = $this->repository->makeDirectTransfer(
                $from->id,
                $to->id,
                $request->get('ec'));
        else if ($type == 7)
            $transaction = $this->repository->createBonus(
                3,
                $to->id,
                $request->get('ec'));

        if (!isset($transaction) || !$transaction)
            return redirect()->back()
                ->withAlertDanger('Failed.');

        return redirect()->back()
            ->withInput()
            ->withAlertSuccess('Transaction added!');
    }

    public function edit()
    {

    }

    public function update()
    {

    }

}