<?php

namespace App\Http\Controllers;

use App\Entities\PaymentMethodSetting;
use Illuminate\Http\Request;

class PaymentSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless((int) auth()->id() === ADMINUID, 403);
            return $next($request);
        });
    }

    public function index()
    {
        $settings = PaymentMethodSetting::current();
        return view('system.payment_settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'ec_enabled' => 'nullable|in:0,1',
            'fawaterk_enabled' => 'nullable|in:0,1',
        ]);

        $settings = PaymentMethodSetting::current();
        $settings->ec_enabled = $request->has('ec_enabled') ? 1 : 0;
        $settings->fawaterk_enabled = $request->has('fawaterk_enabled') ? 1 : 0;
        $settings->updated_at = now();
        $settings->save();

        PaymentMethodSetting::clearCache();

        return redirect()
            ->route('admin.payment_settings.index')
            ->with('flash_message', __('lang.payment_settings_saved'));
    }
}
