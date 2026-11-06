<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 8/18/18
 * Time: 1:48 AM
 */

namespace App\Models;

use App\Contracts\OldSystem as Contract;

class OldSystem implements Contract
{
    protected $dbLink;

    public function __construct()
    {
        try {
            $this->dbLink = @new \mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        } catch (\Throwable $e) {
            $this->dbLink = null;
        }
    }

    public function login($user, $old_id = false)
    {
        $oldUserClass = new \User($this->dbLink);
        $this->logEvent($user->id, 1);
        $oldUserClass->loginById($user->id);

        if ($old_id)
            $_SESSION['old_login_system'] = true;
    }

    public function logEvent($userId, $eventId, $affecting = "")
    {
        $eventLog = new \EventLog();
        return $eventLog->addEvent($userId, $eventId, $affecting);
    }

    public function getActiveTeams()
    {
        return \User::getActiveTeams();
    }

    public function acl($userId)
    {
        return new \ACL($userId);
    }

    public function products()
    {
        return new \Product($this->dbLink);
    }

    public function transactions()
    {
        return new \Transactions($this->dbLink);
    }

    public function flashMessages()
    {
        return new \FlashMessages();
    }

    public function cart()
    {
        return new \Cart();
    }

    public function dbLink()
    {
        return $this->dbLink;
    }
}