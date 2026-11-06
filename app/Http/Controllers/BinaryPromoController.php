<?php

namespace App\Http\Controllers;

use App\Entities\BinaryPromo;
use Illuminate\Http\Request;

class BinaryPromoController extends Controller
{
    public function edit()
    {
        $binaryPromo = BinaryPromo::settings();
        $title = 'Binary Promo';

        return view('system.super_admin.binary_promo.edit', compact('binaryPromo', 'title'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'default_check_amount' => 'required|numeric|min:0',
            'station_2_condition' => 'required|integer|min:0',
            'station_2_check_amount' => 'required|numeric|min:0',
            'station_3_condition' => 'required|integer|min:0',
            'station_3_check_amount' => 'required|numeric|min:0',
            'station_4_condition' => 'required|integer|min:0',
            'station_4_check_amount' => 'required|numeric|min:0',
            'station_5_condition' => 'required|integer|min:0',
            'station_5_check_amount' => 'required|numeric|min:0',
        ]);

        $binaryPromo = BinaryPromo::settings();
        $binaryPromo->update($validated);

        return redirect()
            ->route('admin.binary_promo.edit')
            ->with('flash_message', __('lang.data_has_been_saved'));
    }
}
