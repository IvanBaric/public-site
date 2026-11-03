<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Livewire\Account;

use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use IvanBaric\PublicSite\Actions\UpdateCurrentUserPasswordAction;
use IvanBaric\PublicSite\Livewire\Forms\ChangePasswordForm;
use Livewire\Attributes\Locked;
use Livewire\Component;

final class ChangePassword extends Component
{
    public ChangePasswordForm $form;

    #[Locked]
    public int|string|null $userId = null;

    #[Locked]
    public bool $embedded = true;

    public function boot(): void
    {
        abort_unless(Auth::check(), 403);
    }

    public function hydrate(): void
    {
        abort_unless($this->userId !== null && (string) $this->userId === (string) Auth::id(), 403);
    }

    public function mount(bool $embedded = true): void
    {
        abort_unless(Auth::check(), 403);

        $this->userId = Auth::id();
        $this->embedded = $embedded;
    }

    public function save(UpdateCurrentUserPasswordAction $action): void
    {
        abort_unless(Auth::check(), 403);

        $rateLimitKey = 'public-site-password-change:'.Auth::id().'|'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            throw ValidationException::withMessages([
                'form.current_password' => __('public-site::public-site.password.rate_limited'),
            ]);
        }

        $validated = $this->form->validate();
        $user = Auth::user();

        abort_unless($user instanceof Model, 500);

        $result = $action->handle(
            $user,
            (string) $validated['current_password'],
            (string) $validated['password'],
        );

        if ($result->failed()) {
            RateLimiter::hit($rateLimitKey, 60);
            $this->form->resetForm();

            throw ValidationException::withMessages([
                'form.current_password' => $result->errors['current_password'] ?? [$result->message],
            ]);
        }

        RateLimiter::clear($rateLimitKey);
        $this->form->resetForm();

        if (class_exists(Flux::class)) {
            Flux::toast(variant: 'success', text: $result->message);
        }

        $this->dispatch('public-site-password-changed');
    }

    public function render(): View
    {
        return view('public-site::livewire.account.change-password');
    }
}
