<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 15:15
 */

namespace App\Contracts\Finance\Transactions;


interface Transaction
{
    public function getId();

    public function setSerial();
    public function getSerial();

    public function setFrom();
    public function getFrom();

    public function setTo();
    public function getTo();

    public function setType();
    public function getType();

    public function setAmount();
    public function getAmount();

    public function setCurrency();
    public function getCurrency();

    public function getCreatedAt();
}