<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsWalletOwner
{
    /**
     * Handle an incoming request.
     * Kept for backward compatibility — prefer route middleware can:ادارة المحافظ والبنوك
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || !$user->can('ادارة المحافظ والبنوك')) {
            abort(403, __('lang.wm_access_denied'));
        }

        return $next($request);
    }
}
