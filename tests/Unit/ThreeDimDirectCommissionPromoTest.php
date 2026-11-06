<?php

namespace Tests\Unit;

use App\Services\Promo\ThreeDimDirectCommissionPromoService;
use Tests\TestCase;

class ThreeDimDirectCommissionPromoTest extends TestCase
{
    public function test_calculate_bonus_amount_from_direct_commission_base()
    {
        $service = app(ThreeDimDirectCommissionPromoService::class);

        $this->assertEquals(30.0, $service->calculateBonusAmount(100, 30));
        $this->assertEquals(20.0, $service->calculateBonusAmount(100, 20));
        $this->assertEquals(10.0, $service->calculateBonusAmount(100, 10));
    }

    public function test_calculate_bonus_amount_from_package_price_base()
    {
        $service = app(ThreeDimDirectCommissionPromoService::class);

        $this->assertEquals(150.0, $service->calculateBonusAmount(500, 30));
        $this->assertEquals(100.0, $service->calculateBonusAmount(500, 20));
        $this->assertEquals(50.0, $service->calculateBonusAmount(500, 10));
    }

    public function test_service_and_models_exist()
    {
        $this->assertTrue(class_exists(\App\Services\Promo\ThreeDimDirectCommissionPromoService::class));
        $this->assertTrue(class_exists(\App\Entities\ThreeDimDirectPromo::class));
        $this->assertTrue(class_exists(\App\Entities\ThreeDimDirectPromoLog::class));
        $this->assertEquals('direct_commission', \App\Entities\ThreeDimDirectPromo::CALC_DIRECT_COMMISSION);
        $this->assertEquals('package_price', \App\Entities\ThreeDimDirectPromo::CALC_PACKAGE_PRICE);
    }
}
