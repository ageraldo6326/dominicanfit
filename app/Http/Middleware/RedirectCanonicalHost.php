<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $canonicalHost = strtolower((string) config('app.canonical_host'));
        $requestHost = strtolower($request->getHost());

        if ($canonicalHost !== '' && $requestHost === 'www.'.$canonicalHost) {
            return redirect()->to($request->getScheme().'://'.$canonicalHost.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
