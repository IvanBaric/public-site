<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Actions;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

final class ResetUserPasswordAction implements ResetsUserPasswords
{
    /** @param array<string, string> $input */
    public function reset(CanResetPassword $user, array $input): void
    {
        Validator::make($input, [
            'password' => ['bail', 'required', 'string', 'max:1024', Password::defaults(), 'confirmed'],
        ])->validate();

        $user->forceFill([
            'password' => Hash::make($input['password']),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));
    }
}
