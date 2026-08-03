<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;

final class CookieConsentController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $allowed = array_values(array_filter(
            (array) config('corexis.cookie_consent.preferences', ['necessary', 'analytics']),
            'is_string',
        ));

        $validated = $request->validate([
            'preference' => ['required', 'string', Rule::in($allowed)],
        ]);

        $cookie = Cookie::make(
            (string) config('corexis.cookie_consent.cookie_name', 'corexis_cookie_consent_v2'),
            $validated['preference'],
            max(1440, (int) config('corexis.cookie_consent.lifetime_minutes', 525600)),
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax',
        );

        if ($validated['preference'] === 'necessary') {
            foreach ((array) config('public-site.cookie_consent.forget_when_necessary', []) as $name) {
                if (is_string($name) && $name !== '') {
                    Cookie::queue(Cookie::forget($name));
                }
            }
        }

        return response()->json(['preference' => $validated['preference']])->withCookie($cookie);
    }
}
