<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 22:10
 */

namespace App\Http\Controllers\Backend\Cms;


use App\Contracts\Cms\CustomerRepository;
use App\Criteria\RequestCriteria;
use App\Traits\Exportable;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use Exportable;

    protected $repository;

    public function __construct(CustomerRepository $customerRepository)
    {
        parent::__construct();
        $this->viewPrefix .= 'customers.';

        $this->repository = $customerRepository;
    }

    public function index(Request $request)
    {
        $this->repository->pushCriteria(new RequestCriteria($request));

        $filters = $this->applyFilters($request->get('filters'));

        if ($request->has('export'))
            $this->export();

        $customers = $this->repository
            ->orderBy('timestamp', 'desc')
            ->with(['user', 'contact']);

        return view($this->viewPrefix . 'index')
            ->with('title', 'Customers')
            ->with('appliedFilters', $filters)
            ->with('customers', $customers->paginate(30));
    }
}