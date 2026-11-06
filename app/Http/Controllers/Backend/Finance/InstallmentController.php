<?php


namespace App\Http\Controllers\Backend\Finance;


use App\Repositories\InstallmentRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;

class InstallmentController extends Controller
{
    protected $repository;
    protected $userRepository;

    public function __construct(InstallmentRepository $repository,
                                UserRepository $userRepository)
    {
        parent::__construct();



        $this->repository = $repository;
        $this->userRepository = $userRepository;
    }


    public function index()
    {
        $installments = $this->repository
            ->orderBy('total', 'desc')
            ->orderBy('status', 'asc')
            ->paginate(300);

        return view('system.finance.installment.index')
            ->with('title', 'Installments')
            ->with('installments', $installments);
    }

    public function view($id)
    {
        $installment = $this->repository->find($id);
        $payments = $installment->transactions;

        return view('system.finance.installment.view')
            ->with('title', 'Payments')
            ->with('payments', $payments)
            ->with('installment', $installment);
    }

    public function add()
    {
        return view('system.finance.installment.add')
            ->with('title', 'Add Installment');
    }

    public function create(Request $request)
    {
        $this->validate($request,[
            'total'=>'required|min:1',
            'percentage'=>'required|max:100',
        ]);
        $user = $this->userRepository
            ->findByField('ref_id', $request->dox_id)
            ->first();

        if (!$user)
            return redirect()->back()
                ->withErrors('IR does\'nt exist!');

        $installment = $user->installments()->create([
            'total' => $request->total,
            'percentage' => $request->percentage,
            'status' => 0,
            'is_active' => 1,
            'description' => $request->description

        ]);

        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return redirect(route('Finance.installment.index'));
    }

    public function edit($id)
    {
        $installment = $this->repository->find($id);

        return view('system.finance.installment.edit')
            ->with('installment', $installment)
            ->with('title', 'Edit Installment');
    }

    public function update(Request $request, $id)
    {
        $installment = $this->repository->find($id);
        $installment->update($request->only(['total', 'percentage','description']));
        \Session::flash('flash_message',__('lang.data_has_been_saved'));
        return redirect(route('Finance.installment.index'));

    }
}