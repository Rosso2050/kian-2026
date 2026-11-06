<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface UserRepository
 * @package namespace App\Repositories;
 */
interface UserRepository extends RepositoryInterface
{
    public function timeline($user, $order = 'desc');

    public function createUser($data, $auto_generate_id = false);

    public function verifyPin($user, $pin);

    public function generateId($sep , $team);

}
