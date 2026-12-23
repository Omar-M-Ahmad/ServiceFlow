<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoIsReadOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $isPublicDemo = app()->isProduction()
            && (config('app.demo_seed') || config('app.demo_read_only'));

        if ($isPublicDemo && ! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            abort(403, 'This action is disabled in the public demo environment.');
        }

        return $next($request);
    }
}
