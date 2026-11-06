<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 18:04
 */

namespace App\Entities\Cms\Contacts;


use App\Contracts\Cms\Contacts\Customer as CustomerContract;
use App\Entities\Cms\Customer;
use Illuminate\Database\Eloquent\Model;

class Contact extends Customer implements CustomerContract
{
    protected $table = 'users';

    protected $dates = ['timestamp'];

    protected $types = [
        1 => 'Binary: Plan 1',
        2 => 'Direct Selling',
        3 => 'Binary: Plan 2',
    ];

    public function getName()
    {
        return $this->fullname;
    }

    public function getCredentials()
    {
        if ($this->gender == 1)
            return 'Mr.';
        else
            return 'Ms.';
    }

    public function getContactMethods()
    {
        return [
            'phone' => $this->mobile,
            'email' => $this->email
        ];
    }

    public function getType()
    {
        return $this->types[$this->type];
    }

    public function getCreationDate()
    {
        return $this->timestamp;
    }

    // Belongs to core for now
    public function customer()
    {
        return $this->belongsTo('App\Entities\Core\Customer\Customer');
    }
}