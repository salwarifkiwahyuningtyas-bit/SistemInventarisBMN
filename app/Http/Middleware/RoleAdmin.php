<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak. Anda bukan Administrator.'); 
} 

    return $next($request);
    }
}
