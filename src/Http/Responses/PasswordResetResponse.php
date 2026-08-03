<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\PasswordResetResponse as PasswordResetResponseContract;
use Laravel\Fortify\Fortify;

final class PasswordResetResponse implements PasswordResetResponseContract
{
    public function __construct(private readonly string $status = '')
    {
    }

    public function toResponse($request)
    {
        $message = __('public-site::public-site.auth.password_reset_success');

        if ($request->wantsJson()) {
            return new JsonResponse(['message' => $message]);
        }

        return redirect(Fortify::redirects('password-reset', route('login')))
            ->with('status', $message);
    }
}
