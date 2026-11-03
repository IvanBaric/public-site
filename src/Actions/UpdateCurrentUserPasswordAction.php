<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Actions;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use IvanBaric\Corexis\Data\ActionResult;
use IvanBaric\PublicSite\Events\PasswordChanged;

final class UpdateCurrentUserPasswordAction
{
    public function handle(Model&Authenticatable $user, string $currentPassword, string $newPassword): ActionResult
    {
        $actor = auth()->user();
        if (! $actor instanceof Model || ! $actor instanceof Authenticatable || ! $actor->is($user)) {
            return ActionResult::error(__('Nemate ovlasti za promjenu ove lozinke.'), 'password.forbidden');
        }

        $validator = Validator::make([
            'current_password' => $currentPassword,
            'password' => $newPassword,
        ], [
            'current_password' => ['bail', 'required', 'string', 'max:1024'],
            'password' => ['bail', 'required', 'string', 'max:1024', Password::defaults()],
        ]);

        if ($validator->fails()) {
            return ActionResult::error(
                __('Provjerite unesene podatke za promjenu lozinke.'),
                'password.validation_failed',
                errors: $validator->errors()->toArray(),
            );
        }

        $result = DB::transaction(function () use ($actor, $currentPassword, $newPassword): ActionResult {
            $currentActor = auth()->user();
            if (! $currentActor instanceof Model || ! $currentActor->is($actor)) {
                return ActionResult::error(__('Nemate ovlasti za promjenu ove lozinke.'), 'password.forbidden');
            }

            $user = $actor->newQuery()->whereKey($actor->getKey())->lockForUpdate()->first();
            if (! $user instanceof Model || ! $user instanceof Authenticatable) {
                return ActionResult::error(__('Nemate ovlasti za promjenu ove lozinke.'), 'password.forbidden');
            }

            if (! Hash::check($currentPassword, (string) $user->getAuthPassword())) {
                return ActionResult::error(
                    __('public-site::public-site.password.current_invalid'),
                    'password.current_invalid',
                    errors: ['current_password' => [__('public-site::public-site.password.current_invalid')]],
                );
            }

            $user->forceFill(['password' => Hash::make($newPassword)])->save();

            return ActionResult::success(__('public-site::public-site.password.saved'), code: 'password.changed');
        });

        if ($result->success) {
            event(new PasswordChanged($actor->getAuthIdentifier()));
        }

        return $result;
    }
}
