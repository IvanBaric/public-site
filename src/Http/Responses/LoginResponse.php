<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;

final class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        return redirect()
            ->intended(Fortify::redirects('login'))
            ->with('velora.toast', [
                'variant' => 'success',
                'text' => __('public-site::public-site.auth.signed_in'),
            ]);
    }
}
