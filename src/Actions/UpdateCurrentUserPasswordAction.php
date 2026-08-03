<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Actions;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use IvanBaric\Corexis\Data\ActionResult;
use IvanBaric\PublicSite\Events\PasswordChanged;

final class UpdateCurrentUserPasswordAction
{
    public function handle(Model&Authenticatable $user, string $currentPassword, string $newPassword): ActionResult
    {
        if (! Hash::check($currentPassword, (string) $user->getAuthPassword())) {
            return ActionResult::error(
                __('public-site::public-site.password.current_invalid'),
                'password.current_invalid',
                errors: ['current_password' => [__('public-site::public-site.password.current_invalid')]],
            );
        }

        DB::transaction(function () use ($user, $newPassword): void {
            $user->forceFill(['password' => Hash::make($newPassword)])->save();
        });

        event(new PasswordChanged($user->getAuthIdentifier()));

        return ActionResult::success(
            __('public-site::public-site.password.saved'),
            code: 'password.changed',
        );
    }
}
