<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Middleware\InitializeTenancyBySubdomain;
use Symfony\Component\HttpFoundation\Response;

class TenancyMiddleware
{
    /**
     * Handle an incoming request.
     * Only initialize tenancy if accessing via subdomain.
     * Skip for central domains (localhost, 127.0.0.1).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $hostname = $request->getHost();
        $centralDomains = config('tenancy.central_domains', []);

        // If accessing via central domain, skip tenancy initialization
        if (in_array($hostname, $centralDomains, true)) {
            return $next($request);
        }

        // Otherwise, initialize tenancy by subdomain
        $tenancyMiddleware = new InitializeTenancyBySubdomain();
        return $tenancyMiddleware->handle($request, $next);
    }
}

