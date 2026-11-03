<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Symfony\Component\HttpFoundation\Response;

final class ProtectPasswordConfirmation
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->routeIs('password.confirm.store', 'password.confirmation') || $request->user() === null) {
            return $next($request);
        }

        if ($request->routeIs('password.confirmation')) {
            $request->validate([
                'seconds' => ['sometimes', 'bail', 'required', 'integer', 'min:1', 'max:'.max(1, (int) config('auth.password_timeout', 10800))],
            ]);

            return $next($request);
        }

        $request->validate([
            'password' => ['bail', 'required', 'string', 'max:1024'],
        ]);

        return app(ThrottleRequests::class)->handle($request, $next, 'public-site-password-confirmation');
    }
}
