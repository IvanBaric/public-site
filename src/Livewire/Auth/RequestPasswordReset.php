<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

final class RequestPasswordReset extends Component
{
    public string $email = '';

    #[Locked]
    public bool $sent = false;

    public function sendResetLink(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => __('public-site::public-site.auth.email_required'),
            'email.email' => __('public-site::public-site.auth.email_invalid'),
        ]);

        $fingerprint = hash('sha256', Str::lower($validated['email']).'|'.request()->ip());
        $ipFingerprint = hash('sha256', (string) request()->ip());
        $burstKey = 'public-site-password-reset:burst:'.$fingerprint;
        $hourKey = 'public-site-password-reset:hour:'.$fingerprint;
        $ipHourKey = 'public-site-password-reset:ip-hour:'.$ipFingerprint;

        if (RateLimiter::tooManyAttempts($burstKey, (int) config('public-site.auth.password_reset.burst_attempts', 5))
            || RateLimiter::tooManyAttempts($hourKey, (int) config('public-site.auth.password_reset.hourly_attempts', 10))
            || RateLimiter::tooManyAttempts($ipHourKey, (int) config('public-site.auth.password_reset.ip_hourly_attempts', 30))) {
            throw ValidationException::withMessages([
                'email' => __('public-site::public-site.auth.rate_limited'),
            ]);
        }

        RateLimiter::hit($burstKey, 60);
        RateLimiter::hit($hourKey, 3600);
        RateLimiter::hit($ipHourKey, 3600);

        Password::broker((string) config('fortify.passwords', 'users'))->sendResetLink([
            'email' => $validated['email'],
        ]);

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
