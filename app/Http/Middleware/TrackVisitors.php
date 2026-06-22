<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin*') && $request->isMethod('GET')) {
            Visitor::updateOrCreate(
                [
                    'visitor_key' => $request->session()->getId(),
                    'path' => $request->path(),
                ],
                [
                    'ip_address' => $request->ip(),
                    'visited_at' => now(),
                ]
            );
        }

        return $next($request);
    }
}
