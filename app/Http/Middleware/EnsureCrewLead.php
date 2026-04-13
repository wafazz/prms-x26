<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCrewLead
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()?->isCrewLead()) {
            abort(403, 'Crew Lead access required.');
        }

        return $next($request);
    }
}
