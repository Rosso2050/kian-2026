<?php

namespace App\Http\Controllers;

use App\Entities\CustomBinaryPromo;
use App\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class CustomBinaryPromoController extends Controller
{
    private function assertRootUser(): void
    {
        if ((int) auth()->id() !== 1) {
            abort(403);
        }
    }

    public function create(int $userId)
    {
        $this->assertRootUser();

        $targetUser = User::query()->findOrFail($userId);
        $title = 'Custom binary promo';
        $recentPromos = CustomBinaryPromo::query()
            ->where('user_id', $targetUser->id)
            ->orderByDesc('expiry_date')
            ->orderByDesc('id')
            ->take(20)
            ->get();

        return view('system.user.custom_binary_promo.create', compact('targetUser', 'title', 'recentPromos'));
    }

    public function store(Request $request)
    {
        $this->assertRootUser();

        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'expiry_date' => 'required|date',
            'check_amount' => 'required|numeric|min:0',
        ]);

        CustomBinaryPromo::query()->create($validated);

        // Clear cached binary check context so it appears immediately.
        $now = Carbon::now(TIMEZONE);
        $lastMonthStart = (clone $now)->startOfMonth()->subMonth()->startOfDay();
        $cacheMonthKey = $lastMonthStart->format('Y-m');
        Cache::forget("binary_check_context:{$validated['user_id']}:{$cacheMonthKey}:dir_cv_dc_orders_v1");

        return redirect()
            ->route('users_admin.custom_binary_promo.create', ['userId' => $validated['user_id']])
            ->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function destroy(int $id)
    {
        $this->assertRootUser();

        $promo = CustomBinaryPromo::query()->findOrFail($id);
        $userId = (int) $promo->user_id;
        $promo->delete();

        $now = Carbon::now(TIMEZONE);
        $lastMonthStart = (clone $now)->startOfMonth()->subMonth()->startOfDay();
        $cacheMonthKey = $lastMonthStart->format('Y-m');
        Cache::forget("binary_check_context:{$userId}:{$cacheMonthKey}:dir_cv_dc_orders_v1");

        return redirect()
            ->route('users_admin.custom_binary_promo.create', ['userId' => $userId])
            ->with('flash_message', __('lang.data_has_been_saved'));
    }
}
