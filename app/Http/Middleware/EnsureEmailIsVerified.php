<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'يجب التحقق من البريد الإلكتروني أولاً'
            ], 403);
        }

        return $next($request);
    }
}