<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class VerifyCsrfToken extends Middleware
{
    /**
     * Indicates whether the XSRF-TOKEN cookie should be set on the response.
     *
     * @var bool
     */
    protected $addHttpCookie = true;

    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        'https://sas.infotute.com/payments/process/s2s',
        'https://sas.infotute.com/payments/process/s2c',
        'https://infotute.com',
        'http://infotute.com',
        'http://localhost:4000/api/*',
        '*/response/atom',
        '*/response/callback/atom',
        '/payments/federal/s2s',
        '/response/federal/',
        '/response/ru/billdesk/',
        '/response/ru/billdesk/mobile',
        '/response/callback/billdesk',
        'response/easebuzz/s2s',
    ];

    // public function handle($request, \Closure $next)
    // {
    //     if (Auth::user())
    //     {
    //         // return new RedirectResponse(url('/'));
    //     }

    //     return $next($request);
    // }
}
