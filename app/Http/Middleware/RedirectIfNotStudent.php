<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotStudent
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login');
        }

        return $next($request);
    }
}
