<?php

namespace Tests\Feature;

use Tests\TestCase;

class WalletManagementTest extends TestCase
{
    public function test_wallet_management_module_classes_exist()
    {
        $this->assertTrue(class_exists(\App\Http\Middleware\IsWalletOwner::class));
        $this->assertTrue(class_exists(\App\Services\WalletManagement\WalletService::class));
        $this->assertTrue(class_exists(\App\Http\Controllers\Admin\WalletManagementController::class));
        $this->assertTrue(class_exists(\App\Entities\Wallet::class));
        $this->assertTrue(defined('ADMINUID'));
    }

    public function test_wallet_type_constants()
    {
        $this->assertEquals('bank', \App\Entities\Wallet::TYPE_BANK);
        $this->assertEquals('ewallet', \App\Entities\Wallet::TYPE_EWALLET);
        $this->assertEquals('cash', \App\Entities\Wallet::TYPE_CASH);
    }
}
