<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

new class extends Component
{
    public string $currentPassword = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $saved = false;

    /**
     * Change the signed-in admin's password after confirming the current one.
     */
    public function updatePassword(): void
    {
        $this->saved = false;

        $this->validate([
            'currentPassword' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', Password::min(8), 'confirmed', 'different:currentPassword'],
        ], [
            'currentPassword.current_password' => 'The current password is incorrect.',
            'password.different' => 'Choose a password different from the current one.',
        ]);

        $user = Auth::user();

        $user->forceFill([
            'password' => $this->password,
            'remember_token' => Str::random(60),
        ])->save();

        session()->regenerate();

        $this->reset('currentPassword', 'password', 'password_confirmation');
        $this->saved = true;
    }
};
