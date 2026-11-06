<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 22:16
 */

namespace App\Entities\Cms;


use App\Contracts\Cms\Customer as CustomerContract;
use App\Entities\Core\Customer\Customer as CoreCustomer;

class Customer extends CoreCustomer implements CustomerContract
{
    protected $table = 'users';

    public function user()
    {
        return $this->belongsTo('App\Entities\User',
            'id', 'id');
    }

    public function contact()
    {
        return $this->belongsTo('App\Entities\Cms\Contacts\Contact',
            'id', 'id');
    }

    public function getUser()
    {
        return $this->user;
    }

    public function getContact()
    {
        return $this->contact;
    }

    public function setContact($contact)
    {
        // TODO: Implement setContact() method.
    }

    public function orderItems()
    {
        return $this->hasManyThrough(
            'App\Entities\OrderItem',
            'App\Entities\Order',
            'user_id',
            'order_id'
        );
    }

    public function packages()
    {
        return $this->hasMany('App\Entities\UserCard', 'user_id');
    }
}