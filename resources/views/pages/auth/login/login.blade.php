<div>
    <div class="card p-6 sm:p-8">
        <span class="badge-brand">{{ $isAdmin ? 'Admin Panel' : 'Field App' }}</span>
        <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $isAdmin ? 'Admin Sign In' : 'Interviewer Sign In' }}</h1>
        <p class="mt-1 text-sm text-slate-500">
            {{ $isAdmin ? 'Manage interviewers, review every entry and track survey analytics.' : 'Sign in with your assigned field account to log MSME interviews.' }}
        </p>

        @error('login')
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</div>
        @enderror

        <form wire:submit="authenticate" class="mt-6 space-y-4">
            <div>
                <label for="login" class="label">{{ $isAdmin ? 'Admin email' : 'Mobile number or email' }}</label>
                <input id="login" type="text" wire:model="login" class="input" autocomplete="username" autofocus
                       placeholder="{{ $isAdmin ? 'admin@example.com' : '10-digit mobile or email' }}">
            </div>
            <div x-data="{ show: false }">
                <label for="password" class="label">Password</label>
                <div class="relative">
                    <input id="password" :type="show ? 'text' : 'password'" wire:model="password" class="input pr-16" autocomplete="current-password" placeholder="Enter your password">
                    <button type="button" @click="show = !show" x-text="show ? 'Hide' : 'Show'"
                            class="absolute inset-y-0 right-2 my-auto h-8 rounded-lg px-2.5 text-xs font-semibold text-slate-500 hover:bg-slate-100">Show</button>
                </div>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" wire:model="remember" class="size-4 accent-brand-600">
                Keep me signed in on this device
            </label>
            <button type="submit" class="btn-primary w-full py-3 text-[15px]" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="authenticate">Sign in</span>
                <span wire:loading wire:target="authenticate">Signing in…</span>
            </button>
        </form>
    </div>

    <p class="mt-5 text-center text-sm text-slate-500">
        @if ($isAdmin)
            Interviewer? <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">Go to field app sign in</a>
        @else
            Admin? <a href="{{ route('admin.login') }}" class="font-semibold text-brand-700 hover:underline">Sign in to admin panel</a>
        @endif
    </p>
</div>
