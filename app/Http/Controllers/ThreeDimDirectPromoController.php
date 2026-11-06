<?php

namespace App\Http\Controllers;

use App\Entities\ThreeDimDirectPromo;
use App\Entities\ThreeDimDirectPromoLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThreeDimDirectPromoController extends Controller
{
    public function edit()
    {
        $promo = ThreeDimDirectPromo::query()->orderByDesc('id')->first();
        if (!$promo) {
            $promo = ThreeDimDirectPromo::create([
                'title' => 'العمولة المباشرة ثلاثية الأبعاد',
                'bonus_level_1_percent' => 0,
                'bonus_level_2_percent' => 0,
                'bonus_level_3_percent' => 0,
                'bonus_calculation_type' => ThreeDimDirectPromo::CALC_DIRECT_COMMISSION,
                'grant_immediately' => true,
                'start_date' => Carbon::today()->toDateString(),
                'end_date' => Carbon::today()->addMonth()->toDateString(),
                'status' => 0,
            ]);
        }

        $title = __('lang.three_dim_direct_promo');
        $logs = ThreeDimDirectPromoLog::with(['buyer:id,fullname,ref_id', 'receiver:id,fullname,ref_id'])
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        return view('system.super_admin.three_dim_direct_promo.edit', compact('promo', 'title', 'logs'));
    }

    public function update(Request $request)
    {
        $promo = ThreeDimDirectPromo::query()->orderByDesc('id')->firstOrFail();

        $validated = $request->validate([
            'bonus_level_1_percent' => 'required|numeric|min:0|max:100',
            'bonus_level_2_percent' => 'required|numeric|min:0|max:100',
            'bonus_level_3_percent' => 'required|numeric|min:0|max:100',
            'bonus_calculation_type' => ['required', Rule::in(ThreeDimDirectPromo::calculationTypes())],
            'grant_immediately' => 'required|in:0,1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:0,1',
        ]);

        if ((int) $validated['status'] === 1) {
            $overlap = ThreeDimDirectPromo::query()
                ->where('id', '!=', $promo->id)
                ->where('status', 1)
                ->whereDate('start_date', '<=', $validated['end_date'])
                ->whereDate('end_date', '>=', $validated['start_date'])
                ->exists();

            if ($overlap) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([__('lang.three_dim_direct_promo_overlap')]);
            }
        }

        $promo->update([
            'bonus_level_1_percent' => $validated['bonus_level_1_percent'],
            'bonus_level_2_percent' => $validated['bonus_level_2_percent'],
            'bonus_level_3_percent' => $validated['bonus_level_3_percent'],
            'bonus_calculation_type' => $validated['bonus_calculation_type'],
            'grant_immediately' => (int) $validated['grant_immediately'] === 1,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => (int) $validated['status'] === 1,
        ]);

        return redirect()
            ->route('admin.three_dim_direct_promo.edit')
            ->with('flash_message', __('lang.data_has_been_saved'));
    }
}
