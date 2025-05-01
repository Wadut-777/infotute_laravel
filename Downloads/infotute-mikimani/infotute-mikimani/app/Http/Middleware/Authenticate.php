<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function redirectTo($request)
    {
        //dd($request->all());
        $url    =   explode('/',url()->current());
        if (array_key_exists(3,$url)){
           $check  =   $url[3];
           if ($check=="mobile"){
               //dd('mobile');
               if (Auth::guest()){
                   return route('get-login');
               }
           }
        }
        /*if (array_key_exists(2,$url)){
            $check  =   $url[2];
            if ($check=="login"){
                //dd('mobile');
                if (!Auth::guest()){
                    return route('/');
                }
            }
        }*/
        //dd(url()->previous(),explode('/',url()->current())[3]);
        //dd(Auth::guard());
        //dd($request->expectsJson());
        //return route('get-login');
    }
}
