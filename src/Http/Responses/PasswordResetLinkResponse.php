<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;

final class PasswordResetLinkResponse implements FailedPasswordResetLinkRequestResponse, Responsable, SuccessfulPasswordResetLinkRequestResponse
{
    public function __construct(private readonly string $status = '')
    {
    }

    public function toResponse($request)
    {
        $message = __('public-site::public-site.auth.reset_link_generic');

        return $request->wantsJson()
            ? new JsonResponse(['message' => $message])
            : back()->with('status', $message);
    }
}
