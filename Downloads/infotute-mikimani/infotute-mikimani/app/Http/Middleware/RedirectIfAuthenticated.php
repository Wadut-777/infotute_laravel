<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        //dd(Auth::guest());

        if (Auth::guard($guard)->check()) {
            if (Auth::user()->user_type === "super_admin") {
//                dd(Auth::user()->user_type);
                return redirect('/');
            }
            elseif (Auth::user()->user_type === "teacher") {
                return redirect('/');
            }
            elseif (Auth::user()->user_type === "student") {
                return redirect('/');
            }
            elseif (Auth::user()->user_type === "parent") {
                return redirect('/');
            }
            elseif (Auth::user()->user_type === "admin") {
                return redirect('/');
            }
            else{
//                dd('other user_type');
            }
        }
        //dd($request);

        return $next($request);
    }
}
