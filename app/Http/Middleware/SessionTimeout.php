<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AppSetting;

class SessionTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $timeoutMinutes = (int) AppSetting::get('session_timeout', 0);

        if ($timeoutMinutes > 0) {
            $lastActivity = session('last_activity', time());
            $expired = (time() - $lastActivity) > ($timeoutMinutes * 60);

            if ($expired) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->withErrors(['error' => 'Your session has expired. Please login again.']);
            }
        }

        session(['last_activity' => time()]);

        return $next($request);
    }
}
