<?php

namespace App\Http\Middleware;

use App\Services\Admin;
use Closure;

class EnsureConnectionTokenDomainIp
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        //dd($request->getClientIp());
        $requestDetail  =   (object)$request->all();
        //dd($requestDetail);
        $myDetail   =   Admin::adminDetails();
        //dd($myDetail,$requestDetail);
        /*if (($myDetail->ip==$request->ip())&&($myDetail->admin_domain==$requestDetail->domain)&&($myDetail->my_token==$requestDetail->token)){*/
        if (($myDetail->my_token==$requestDetail->token)){
            //return true;
            return $next($request);
        }
        else{
            //dd('zz');
            //return redirect()->route('connection-failed');
            return response()->json([
                'status'    =>  'error',
                'message'   =>  "Connection failed/ Invalid Credentials"
            ],200);
        }

    }
}
