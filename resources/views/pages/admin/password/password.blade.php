<div class="max-w-lg">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Change Password</h2>
                <p class="card-sub">Use at least 8 characters.</p>
            </div>
        </div>
        <form wire:submit="save" class="space-y-4 p-5">
            @if ($saved)
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Password updated.</div>
            @endif
            <div>
                <label class="label" for="current_password">Current password</label>
                <input id="current_password" type="password" wire:model="current_password" class="input" autocomplete="current-password">
                @error('current_password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">New password</label>
                <input id="password" type="password" wire:model="password" class="input" autocomplete="new-password">
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" class="input" autocomplete="new-password">
            </div>
            <button type="submit" class="btn-primary">Update Password</button>
        </form>
    </div>
</div>
