<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockNight
{
    public function handle(Request $request, Closure $next): Response
    {
        $hour = now()->hour;

        // Tra le 2:00 e le 4:59 significa ore 2, 3 o 4
        if ($hour >= 2 && $hour <= 4) {
            abort(403, 'Di notte non si inseriscono libri.');
        }

        return $next($request);
    }
}