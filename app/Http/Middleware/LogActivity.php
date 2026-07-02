<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check() && $request->method() !== 'GET') {
            \App\Models\ActivityLog::log(
                $request->method() . ' ' . $request->path(),
                null,
                null,
                null,
                null
            );
        }

        return $response;
    }
}
