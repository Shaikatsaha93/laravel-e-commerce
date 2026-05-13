<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ১. Check korun user login kora ache kina
        // ২. Check korun user-er role 'admin' kina
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Jodi Admin na hoy, tobe take product list-e ferot pathan ekta error message shoho
        return redirect()->route('products.index')->with('error', 'Apnar Admin access nei!');
    }
}
