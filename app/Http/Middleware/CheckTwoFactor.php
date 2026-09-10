<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckTwoFactor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !session('2fa_verified') && !$request->is('admin/twofactor*') && !$request->is('admin/logout')) {
            return redirect()->route('twofactor');
        }
        return $next($request);
    }
}
