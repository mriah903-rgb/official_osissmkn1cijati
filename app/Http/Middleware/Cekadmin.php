<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Cekadmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);


    }
}