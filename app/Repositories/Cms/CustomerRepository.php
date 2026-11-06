<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 22:18
 */

namespace App\Repositories\Cms;


use App\Contracts\Cms\CustomerRepository as CustomerRepositoryContract;
use App\Entities\Cms\Customer;
use Prettus\Repository\Contracts\RepositoryInterface;
use Prettus\Repository\Eloquent\BaseRepository;

class CustomerRepository extends BaseRepository implements RepositoryInterface, CustomerRepositoryContract
{

    protected $fieldSearchable = [
        'id',

        //Profile
        'user.fullname' => 'LIKE',
        'user.mobile' => 'LIKE',
        'user.email' => 'LIKE',

        //System User
        'user.id',
        'user.ref_id' => 'LIKE'
    ];

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Customer::class;
    }

    /**
     * @param $filter
     * @return CustomerRepositoryContract
     */
    public function applyFilter($filter)
    {
        return $this->scopeQuery($filter);
    }
}