<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CloudFront serves visitors over HTTPS but reaches the EC2 origin over
 * HTTP, adding "CloudFront-Forwarded-Proto: https". Marking the request as
 * secure keeps redirects, signed URLs (Livewire uploads) and cookies correct.
 */
class DetectCloudFrontHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (strtolower((string) $request->header('CloudFront-Forwarded-Proto')) === 'https') {
            $request->server->set('HTTPS', 'on');
            $request->server->set('SERVER_PORT', 443);
        }

        return $next($request);
    }
}
