<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class GuestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // dd('GuestMiddleware reached', Session::has('jwt_token'));
        if (Session::has('jwt_token')) {
            return redirect()->route('dashboard');
        }
        return $next($request);
    }
}
