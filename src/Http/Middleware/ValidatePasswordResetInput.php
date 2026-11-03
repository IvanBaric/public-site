<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ValidatePasswordResetInput
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->routeIs('password.request', 'password.reset', 'password.email', 'password.update')) {
            return $next($request);
        }

        abort_unless((bool) config('public-site.auth.enabled', true)
            && \Laravel\Fortify\Features::enabled(\Laravel\Fortify\Features::resetPasswords()), 404);

        if ($request->routeIs('password.update')) {
            // Validate before Fortify passes the token to the password broker.
            $request->validate([
                'token' => ['bail', 'required', 'string', 'max:255'],
                'email' => ['bail', 'required', 'string', 'email', 'max:254'],
                'password' => ['bail', 'required', 'string', 'max:1024'],
                'password_confirmation' => ['bail', 'required', 'string', 'max:1024'],
            ]);
        }

        if ($request->routeIs('password.email', 'password.update')) {
            $limiter = $request->routeIs('password.email')
                ? 'public-site-password-reset-link'
                : 'public-site-password-reset-token';

            return app(\Illuminate\Routing\Middleware\ThrottleRequests::class)->handle($request, $next, $limiter);
        }

        return $next($request);
    }
}
