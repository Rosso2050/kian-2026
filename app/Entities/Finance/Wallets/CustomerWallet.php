<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 18:55
 */

namespace App\Entities\Finance\Wallets;


use App\Contracts\Finance\Wallets\CustomerWallet as CustomerWalletContract;

class CustomerWallet extends Wallet implements CustomerWalletContract
{
    public function customer()
    {

    }

    public function getCustomer()
    {
        // TODO: Implement getCustomer() method.
    }

    public function getBalance()
    {
        // TODO: Implement getBalance() method.
    }

    public function getLastActivity()
    {
        // TODO: Implement getLastActivity() method.
    }
}