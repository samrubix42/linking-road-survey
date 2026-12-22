<div class="space-y-5">
    @if ($flash)
        <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" wire:key="flash-{{ md5($flash) }}">
            <span>{{ $flash }}</span>
            <button type="button" wire:click="$set('flash', '')" class="text-emerald-700 hover:text-emerald-900">✕</button>
        </div>
    @endif

    <div class="flex flex-wrap items-center gap-3">
        <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
            @foreach (['' => 'All ('.(int) $counts->all_count.')', 'active' => 'Active ('.(int) $counts->active_count.')', 'inactive' => 'Inactive ('.((int) $counts->all_count - (int) $counts->active_count).')'] as $value => $label)
                <button type="button" wire:click="$set('status', '{{ $value }}')" wire:key="status-{{ $value ?: 'all' }}"
                        @class(['rounded-lg px-3 py-1.5 text-sm font-medium transition', 'bg-brand-600 text-white' => $status === $value, 'text-slate-600 hover:bg-slate-100' => $status !== $value])>{{ $label }}</button>
            @endforeach
        </div>
        <input type="search" wire:model.live.debounce.400ms="search" class="input-sm max-w-xs" placeholder="Search name, phone or email">
        <button type="button" wire:click="create" class="btn-primary ml-auto">+ Add Interviewer</button>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4" wire:key="interviewer-modal"
             role="dialog" aria-modal="true" aria-labelledby="iv-modal-title"
             x-data x-init="$nextTick(() => $el.querySelector('#iv-name')?.focus())" x-on:keydown.escape.window="$wire.cancel()">
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[2px]" wire:click="cancel"></div>

            <div class="relative w-full max-w-lg rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 id="iv-modal-title" class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Interviewer' : 'Add Interviewer' }}</h2>
                        <p class="card-sub mt-0.5">They sign in to the field app with their mobile number (or email) and password.</p>
                    </div>
                    <button type="button" wire:click="cancel" class="-mt-1 -mr-1 rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Close">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="save">
                    <div class="space-y-4 px-5 py-5">
                        <div>
                            <label class="label" for="iv-name">Full name <span class="req">*</span></label>
                            <input id="iv-name" type="text" wire:model="name" class="input" maxlength="100">
                            @error('name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="iv-phone">Mobile number <span class="req">*</span></label>
                            <input id="iv-phone" type="tel" inputmode="numeric" wire:model="phone" class="input" placeholder="10-digit mobile">
                            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="iv-email">Email <span class="text-xs font-normal text-slate-400">(optional)</span></label>
                            <input id="iv-email" type="email" wire:model="email" class="input" placeholder="name@example.com">
                            @error('email') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="iv-password">Password @unless ($editingId)<span class="req">*</span>@endunless</label>
                            <input id="iv-password" type="text" wire:model="password" class="input" autocomplete="new-password" placeholder="{{ $editingId ? 'Leave blank to keep current password' : 'Minimum 6 characters' }}">
                            @error('password') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <label class="flex items-center gap-3 rounded-xl bg-slate-50 px-3.5 py-3">
                            <input type="checkbox" wire:model="is_active" class="size-4 accent-brand-600">
                            <span class="text-sm text-slate-700"><span class="font-medium">Active</span> — inactive interviewers cannot sign in or submit surveys.</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:rounded-b-2xl">
                        <button type="button" wire:click="cancel" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">{{ $editingId ? 'Save Changes' : 'Add Interviewer' }}</span>
                            <span wire:loading wire:target="save">Saving…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Interviewer</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-right">Entries</th>
                        <th class="text-right">Today</th>
                        <th>Last Entry</th>
                        <th>Last Login</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($interviewers as $interviewer)
                        <tr wire:key="iv-{{ $interviewer->id }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">{{ $interviewer->initials() }}</span>
                                    <span class="font-semibold text-slate-900">{{ $interviewer->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div>+91 {{ $interviewer->phone }}</div>
                                <div class="text-xs text-slate-500">{{ $interviewer->email ?: '—' }}</div>
                            </td>
                            <td>
                                @if ($interviewer->is_active)
                                    <span class="badge-green">● Active</span>
                                @else
                                    <span class="badge-gray">● Inactive</span>
                                @endif
                            </td>
                            <td class="text-right font-semibold tabular-nums">{{ $interviewer->survey_responses_count }}</td>
                            <td class="text-right tabular-nums">{{ $interviewer->today_count }}</td>
                            <td class="text-xs text-slate-500">{{ $interviewer->survey_responses_max_created_at ? \Illuminate\Support\Carbon::parse($interviewer->survey_responses_max_created_at)->format('d M, h:i A') : '—' }}</td>
                            <td class="text-xs text-slate-500">{{ $interviewer->last_login_at?->format('d M, h:i A') ?? '—' }}</td>
                            <td>
                                <div class="flex justify-end gap-1.5">
                                    <a href="{{ route('admin.entries.index', ['interviewer' => $interviewer->id]) }}" class="btn-secondary btn-sm">Entries</a>
                                    <button type="button" wire:click="edit({{ $interviewer->id }})" class="btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="toggle({{ $interviewer->id }})"
                                            wire:confirm="{{ $interviewer->is_active ? 'Deactivate '.$interviewer->name.'? They will be signed out and cannot log in.' : 'Activate '.$interviewer->name.'?' }}"
                                            @class(['btn-sm btn', 'bg-rose-50 text-rose-700 hover:bg-rose-100' => $interviewer->is_active, 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' => ! $interviewer->is_active])>
                                        {{ $interviewer->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-500">No interviewers found. Click <strong>Add Interviewer</strong> to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $interviewers->links() }}
</div>
