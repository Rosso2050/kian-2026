<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 17:54
 */

namespace App\Repositories\Cms\Contacts;


use App\Contracts\Cms\Contacts\ContactRepository as ContactRepositoryContract;
use App\Entities\Cms\Contacts\Contact;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\RepositoryInterface;
use Prettus\Repository\Eloquent\BaseRepository;

class ContactRepository extends BaseRepository implements RepositoryInterface, ContactRepositoryContract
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
        return Contact::class;
    }

    public function applyFilter($filter)
    {
        return $this->scopeQuery($filter);
    }

}