<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate;
use Session;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth extends Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

     protected function redirectTo($request)
     {
         if (!$request->expectsJson()) {
            Session::flash('error', 'Session timeout! Please log in to access this page.');
            return route('login');
         }
         else{
            return $next($request);
        }
     }
  
}
