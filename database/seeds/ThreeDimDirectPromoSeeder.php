<?php

use Illuminate\Database\Seeder;
use App\Entities\ThreeDimDirectPromo;
use Carbon\Carbon;

class ThreeDimDirectPromoSeeder extends Seeder
{
    public function run()
    {
        if (ThreeDimDirectPromo::query()->exists()) {
            return;
        }

        ThreeDimDirectPromo::create([
            'title' => 'العمولة المباشرة ثلاثية الأبعاد',
            'bonus_level_1_percent' => 30,
            'bonus_level_2_percent' => 20,
            'bonus_level_3_percent' => 10,
            'bonus_calculation_type' => ThreeDimDirectPromo::CALC_DIRECT_COMMISSION,
            'grant_immediately' => true,
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->addMonths(3)->toDateString(),
            'status' => 0,
        ]);
    }
}
