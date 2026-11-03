<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Livewire\Forms;

use Illuminate\Validation\Rules\Password;
use Livewire\Form;

final class ChangePasswordForm extends Form
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    /** @return array<string, list<mixed>> */
    protected function rules(): array
    {
        return [
            'current_password' => ['bail', 'required', 'string', 'max:1024'],
            'password' => ['bail', 'required', 'string', 'max:1024', Password::defaults(), 'confirmed'],
            'password_confirmation' => ['bail', 'required', 'string', 'max:1024'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'current_password' => __('public-site::public-site.password.current'),
            'password' => __('public-site::public-site.password.new'),
            'password_confirmation' => __('public-site::public-site.password.confirmation'),
        ];
    }

    public function resetForm(): void
    {
        $this->reset('current_password', 'password', 'password_confirmation');
    }
}
