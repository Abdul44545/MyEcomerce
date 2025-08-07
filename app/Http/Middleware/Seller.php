<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class Seller
{
   public function handle(Request $request, Closure $next)
    {
      
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (strtolower(Auth::user()->role) !== 'seller') {
                return abort(404); 
        }

        return $next($request);
    }
}
