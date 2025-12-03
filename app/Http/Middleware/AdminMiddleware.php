<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;


use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
{
    if (!Auth::check()) {
        return redirect('/login')->with('status','Please Login First');
    }

    // Normal user = role_as 0
    if (Auth::user()->role_as != '1') 
        {
        return redirect('/')->with('status','Access Denied! You are not Admin');
    }

    return $next($request);
}

}
