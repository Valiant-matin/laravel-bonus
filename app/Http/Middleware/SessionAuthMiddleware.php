<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SessionAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            return $next($request);
        }

        if ($request->hasValidSignature()) {
            if ($request->has('user_id')) {
                $user = User::find($request->user_id);
                
                if ($user) {
                    Auth::login($user);
                    return $next($request);
                }
            }
        }

        if ($request->has('signature') || $request->has('expires')) {
            abort(403, 'Invalid or expired link.');
        }

        return $next($request);
    }
}