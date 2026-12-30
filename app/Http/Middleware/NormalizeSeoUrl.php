<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizeSeoUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            $rawUri = $request->getRequestUri();
            $pathOnly = strtok($rawUri, '?') ?: '/';
            $query = str_contains($rawUri, '?') ? substr($rawUri, strpos($rawUri, '?')) : '';

            if (preg_match('#^/index\.php(/.*)?$#i', $pathOnly, $matches)) {
                $clean = ($matches[1] ?? '') ?: '/';

                return redirect($clean.$query, 301);
            }

            if (
                $pathOnly !== '/' &&
                ! str_starts_with($pathOnly, '/assets/') &&
                preg_match('/[A-Z]/', $pathOnly)
            ) {
                return redirect(strtolower($pathOnly).$query, 301);
            }
        }

        /** @var Response $response */
        $response = $next($request);

        if (! (bool) config('seo.indexable', true) || app()->environment('staging')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
