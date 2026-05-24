<?php

namespace App\Http\Middleware;

use App\Models\Condo;
use Closure;
use Illuminate\Http\Request;

class ShareCondo
{
    public function handle(Request $request, Closure $next): mixed
    {
        $slug = $request->route('slug');

        if ($slug) {
            $condo = Condo::where('slug', $slug)->where('is_active', true)->first();

            if (!$condo) abort(404, 'Condomínio não encontrado.');

            app()->instance('currentCondo', $condo);
            view()->share('condo', $condo);
        }

        return $next($request);
    }
}
