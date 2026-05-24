<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdmin
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            return redirect()->route('admin.login');
        }
        return $next($request);
    }
}
