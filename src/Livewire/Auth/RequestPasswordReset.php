<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Features;
use Livewire\Attributes\Locked;
use Livewire\Component;

final class RequestPasswordReset extends Component
{
    public string $email = '';

    #[Locked]
    public bool $sent = false;

    public function boot(): void
    {
        abort_unless((bool) config('public-site.auth.enabled', true)
            && Features::enabled(Features::resetPasswords()), 404);
    }

    public function sendResetLink(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => __('public-site::public-site.auth.email_required'),
            'email.email' => __('public-site::public-site.auth.email_invalid'),
        ]);

        // Use the same named policy and counters as the ordinary HTTP reset form.
        $request = request()->duplicate(['email' => $validated['email']]);
        $request->setJson(new \Symfony\Component\HttpFoundation\InputBag(['email' => $validated['email']]));
        try {
            app(\Illuminate\Routing\Middleware\ThrottleRequests::class)->handle(
                $request,
                static function () use ($validated): \Symfony\Component\HttpFoundation\Response {
                    Password::broker((string) config('fortify.passwords', 'users'))->sendResetLink([
                        'email' => $validated['email'],
                    ]);

                    return response()->noContent();
                },
                'public-site-password-reset-link',
            );
        } catch (\Illuminate\Http\Exceptions\ThrottleRequestsException $exception) {
            throw ValidationException::withMessages([
                'email' => __('public-site::public-site.auth.rate_limited'),
            ]);
        }

        $this->resetErrorBag();
        $this->sent = true;
    }

    public function resetForm(): void
    {
        $this->reset('email', 'sent');
        $this->resetErrorBag();
    }

    public function render(): View
    {
        return view('public-site::livewire.auth.request-password-reset');
    }
}
