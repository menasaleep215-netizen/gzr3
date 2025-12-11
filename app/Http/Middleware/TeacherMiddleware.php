<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من تسجيل الدخول
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // التحقق من نوع المستخدم
        if (!in_array(Auth::user()->user_type, ['teacher', 'admin'])) {
            // عرض صفحة ودّية مخصّصة عند المنع مع كود الحالة 403
            return response()->view('errors.teacher-only', [
                'user' => Auth::user(),
            ], 403);
        }

        return $next($request);
    }
}
