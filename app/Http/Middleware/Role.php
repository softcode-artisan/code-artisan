<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;
class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next ,$role): Response
    {
        if(Auth::check()){
            if(auth()->user()->role == $role){
                return $next($request);
            }
            else{
                return back()->with('error','Sorry you are not authorized to access this page');
            }
        }else{
            return redirect()->route('login')->with('error','Session expired please login');
        }
    }
}
