<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // تحقق إذا المستخدم مسجل دخول
        if (!Auth::check()) {
            return redirect()->route('login'); // إعادة توجيه لصفحة تسجيل الدخول
        }

        // تحقق إذا المستخدم أدمن
        if (!Auth::user()->is_admin) {
            abort(403, 'غير مسموح لك بالدخول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
