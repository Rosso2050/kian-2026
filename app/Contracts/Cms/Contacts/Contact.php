<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 17:47
 */

namespace App\Contracts\Cms\Contacts;


interface Contact
{
    public function getName();

    public function getType();

    public function getCredentials();

    // Contact Methods
    public function getContactMethods();


}