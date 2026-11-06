<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 8/18/18
 * Time: 1:54 AM
 */

namespace App\Contracts;


interface OldSystem
{
    public function acl($userId);

    public function login($user, $old_id = false);

    /**
     * @return \Product
     */
    public function products();

    /**
     * @return \Transactions
     */
    public function transactions();

    public function logEvent($userId, $eventId, $affecting = "");

    public function getActiveTeams();

    /**
     * @return \FlashMessages
     */
    public function flashMessages();

    /**
     * @return  \Cart
     * */
    public function cart();

    /**
     * @return  \mysqli
     * */
    public function dbLink();

}