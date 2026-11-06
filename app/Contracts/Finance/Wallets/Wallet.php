<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 15:13
 */

namespace App\Contracts\Finance\Wallets;


interface Wallet
{
        public function getId();

        public function getName();

        public function getInbound();

        public function getOutbound();

        public function getCurrency();

        public function getLastActivity();
}