<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::auth')] #[Title('Sign in')] class extends Component
{
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Authenticate the admin, throttling repeated failures per email and IP.
     */
    public function login(): void
    {
        $this->validate();

        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            event(new Lockout(request()));

            throw ValidationException::withMessages([
                'email' => __('auth.throttle', [
                    'seconds' => RateLimiter::availableIn($throttleKey),
                    'minutes' => ceil(RateLimiter::availableIn($throttleKey) / 60),
                ]),
            ]);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($throttleKey);
            $this->reset('password');

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        $intendedUrl = session()->pull('url.intended');

        $this->redirect($this->isSafeIntendedUrl($intendedUrl) ? $intendedUrl : route('admin.dashboard'));
    }

    /**
     * Only send the admin back to a page inside the admin area on this site, never to the
     * login page itself, a Livewire endpoint, or another host.
     */
    protected function isSafeIntendedUrl(mixed $intendedUrl): bool
    {
        if (! is_string($intendedUrl) || $intendedUrl === '') {
            return false;
        }

        $intendedHost = parse_url($intendedUrl, PHP_URL_HOST);

        if ($intendedHost !== null && $intendedHost !== request()->getHost()) {
            return false;
        }

        $intendedPath = '/'.trim((string) parse_url($intendedUrl, PHP_URL_PATH), '/');
        $loginPath = '/'.trim((string) parse_url(route('admin.login'), PHP_URL_PATH), '/');

        return ($intendedPath === '/admin' || str_starts_with($intendedPath, '/admin/'))
            && $intendedPath !== $loginPath;
    }
};
