<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckCondoRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $user = auth()->user();

        if (!$user || !$user->is_active || !in_array($user->role, $roles)) {
            abort(403, 'Acesso negado.');
        }

        // Ensure user belongs to this condo
        $condo = app('currentCondo');
        if ($condo && $user->condo_id !== $condo->id) {
            abort(403, 'Acesso negado.');
        }

        return $next($request);
    }
}
