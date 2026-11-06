<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 18:53
 */

namespace App\Contracts\Finance\Wallets;


interface CustomerWallet extends Wallet
{
    public function getCustomer();

    public function getBalance();
}