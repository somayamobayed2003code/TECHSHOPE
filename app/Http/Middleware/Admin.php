<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::id()) {
            return redirect()->route('login');
        } else {
            $user_status = ['admin'];
            if (!in_array(auth()->user()->status, $user_status)) {
                // Auth::logout();
                return redirect()->route('login');
            }
        }
        return $next($request);
    }
}
