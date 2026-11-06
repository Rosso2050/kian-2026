<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 17:45
 */

namespace App\Http\Controllers\Backend\Cms;


use App\Contracts\Cms\Contacts\ContactRepository;
use App\Criteria\Finance\Customer\ValidPhone;
use App\Criteria\RequestCriteria;
use App\Traits\Exportable;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    use Exportable;

    protected $repository;

    public function __construct(
        ContactRepository $contactRepository
    )
    {
        parent::__construct();
        $this->repository = $contactRepository;
    }

    public function index(Request $request)
    {
        $this->repository->pushCriteria(new RequestCriteria($request));

        $contacts = $this->repository
            ->pushCriteria(ValidPhone::class)
            ->orderBy('timestamp', 'desc');

        $filters =  $this->applyFilters($request->get('filters'));

        if ($request->has('export'))
            $this->export();

        return view($this->viewPrefix . 'contacts.index')
            ->with('title', 'Contacts')
            ->with('appliedFilters', $filters)
            ->with('contacts', $contacts->paginate(30));
    }

}