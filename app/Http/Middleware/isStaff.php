<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;

class isStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role == 'staff'){
            // jika sudah login dan role nya staff
            // return $next ->boleh akses
            return $next($request);
        } else{
            // jika belum login / bukan staff
            return redirect()->route('home');
        }
    }
}
