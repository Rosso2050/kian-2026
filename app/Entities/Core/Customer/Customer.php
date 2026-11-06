<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 18:17
 */

namespace App\Entities\Core\Customer;


use App\Contracts\Core\Customer\Customer as CoreCustomer;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model implements CoreCustomer
{

    protected $table = "users";

    public function getId()
    {
        return $this->id;
    }

    /**
     * All we have about him including our interactions with him everywhere.
     * @return mixed
     */
    public function getProfile()
    {
        return collect($this->getAttributes())->only([
            'fullname',
            'email',
            'mobile',
            'gender',
            'national_id'
        ]);
    }

    public function getContactDetails()
    {
        return [
            'phone' => $this->mobile,
            'email' => $this->email
        ];
    }

}