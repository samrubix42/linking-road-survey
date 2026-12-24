<div class="space-y-5">
    <div>
        <a href="{{ route('admin.entries.index') }}" class="text-sm font-medium text-brand-700 hover:underline">← All Entries</a>
        <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">{{ $entry->business_name }}</h2>
                <p class="text-sm text-slate-500">
                    {{ $entry->reference_code }} · by <strong class="text-slate-700">{{ $entry->user?->name ?? $entry->interviewer_name }}</strong>
                    · Submitted {{ $entry->created_at->format('d M Y, h:i A') }} IST
                    @if ($entry->last_edited_at) · Last edited {{ $entry->last_edited_at->format('d M Y, h:i A') }} @endif
                </p>
            </div>
            <div class="flex gap-2">
                <a href="tel:+{{ $entry->ownerDialNumber() }}" class="btn-secondary btn-sm">Call</a>
                <a href="https://wa.me/{{ $entry->activeWhatsappNumber() }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">WhatsApp</a>
            </div>
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            <x-entry-answers :entry="$entry" />
            <x-edit-history :entry="$entry" />
        </div>

        <div class="space-y-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Follow-up</h3></div>
                <form wire:submit="saveFollowUp" class="space-y-4 p-5">
                    <div>
                        <label class="label" for="follow_up_status">Status</label>
                        <select id="follow_up_status" wire:model="follow_up_status" class="input">
                            @foreach ($statuses as $key => $status)
                                <option value="{{ $key }}" wire:key="st-{{ $key }}">{{ $status['label'] }}</option>
                            @endforeach
                        </select>
                        @error('follow_up_status') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="admin_notes">Admin notes</label>
                        <textarea id="admin_notes" rows="4" wire:model="admin_notes" class="input" placeholder="Internal notes (not visible to interviewer)"></textarea>
                        @error('admin_notes') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="submit" class="btn-primary">Save</button>
                        @if ($saved)
                            <span class="text-sm font-medium text-emerald-700" wire:key="saved">✓ Saved</span>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card p-5">
                <h3 class="card-title">Summary</h3>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Warmth</dt><dd class="font-semibold">{{ $entry->answerLabel('warmth_score') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Beta interest</dt><dd class="font-semibold">{{ $entry->answerLabel('q10_beta') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Willing to pay</dt><dd class="font-semibold">{{ $entry->answerLabel('q9_wtp') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Hot lead</dt><dd>@if ($entry->isHotLead())<span class="badge-green">Yes</span>@else<span class="badge-gray">No</span>@endif</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Times edited</dt><dd class="font-semibold">{{ $entry->edit_count }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
