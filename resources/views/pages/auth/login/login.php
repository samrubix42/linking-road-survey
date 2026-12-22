<?php

use App\Enums\UserRole;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Shared sign-in page: /login for interviewers (mobile or email), /admin/login for admins.
 */
new #[Layout('layouts::guest')] class extends Component
{
    public bool $isAdmin = false;

    #[Validate('required|string|max:150')]
    public string $login = '';

    #[Validate('required|string|max:150')]
    public string $password = '';

    public bool $remember = true;

    public function mount(): void
    {
        $this->isAdmin = request()->routeIs('admin.login');
    }

    public function authenticate(): void
    {
        $this->validate();

        $throttleKey = Str::lower($this->login).'|'.request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'login' => 'Too many attempts. Try again in '.RateLimiter::availableIn($throttleKey).' seconds.',
            ]);
        }

        $login = trim($this->login);
        $column = str_contains($login, '@') ? 'email' : 'phone';
        $value = $column === 'email' ? strtolower($login) : PhoneNumber::normalize($login);

        $user = User::query()
            ->where('role', $this->isAdmin ? UserRole::Admin : UserRole::Interviewer)
            ->where($column, $value)
            ->first();

        if (! $user || ! Hash::check($this->password, $user->password)) {
            RateLimiter::hit($throttleKey);
            throw ValidationException::withMessages(['login' => 'These credentials do not match our records.']);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages(['login' => 'Your account is inactive. Please contact the admin.']);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $this->remember);
        session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $this->redirectIntended($this->isAdmin ? route('admin.dashboard') : route('entries.create'));
    }

    public function render()
    {
        return $this->view()->title($this->isAdmin ? 'Admin Sign In' : 'Interviewer Sign In');
    }
};
