<?php

use App\Http\Middleware\RedirectCanonicalHost;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append([
            RedirectCanonicalHost::class,
            SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $verificationError = 'Este enlace venció o no es válido. Solicita uno nuevo.';

        $exceptions->render(function (InvalidSignatureException $exception, Request $request) use ($verificationError) {
            if ($request->routeIs('verification.verify')) {
                return redirect()->route('verification.notice')->with('verification-error', $verificationError);
            }
        });

        $exceptions->render(function (AccessDeniedHttpException $exception, Request $request) use ($verificationError) {
            if ($request->routeIs('verification.verify')) {
                return redirect()->route('verification.notice')->with('verification-error', $verificationError);
            }
        });
    })->create();
