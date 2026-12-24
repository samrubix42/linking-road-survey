<div class="space-y-5">
    {{-- Entries by interviewer --}}
    <div class="card p-4">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="card-title">Entries by Interviewer</h2>
            <span class="card-sub">Click to filter</span>
        </div>
        <div class="flex gap-2 overflow-x-auto pb-1">
            <button type="button" wire:click="$set('interviewer', '')" wire:key="ivf-all"
                    @class(['flex shrink-0 items-center gap-2 rounded-xl border px-3 py-2 text-sm font-medium transition', 'border-brand-500 bg-brand-50 text-brand-800' => $interviewer === '', 'border-slate-200 text-slate-600 hover:bg-slate-50' => $interviewer !== ''])>
                All <span class="rounded-md bg-white px-1.5 text-xs font-semibold tabular-nums ring-1 ring-slate-200">{{ $perInterviewer->sum() }}</span>
            </button>
            @foreach ($interviewers as $iv)
                <button type="button" wire:click="$set('interviewer', '{{ $iv->id }}')" wire:key="ivf-{{ $iv->id }}"
                        @class(['flex shrink-0 items-center gap-2 rounded-xl border px-3 py-2 text-sm font-medium transition', 'border-brand-500 bg-brand-50 text-brand-800' => $interviewer === (string) $iv->id, 'border-slate-200 text-slate-600 hover:bg-slate-50' => $interviewer !== (string) $iv->id])>
                    <span @class(['size-1.5 rounded-full', 'bg-emerald-500' => $iv->is_active, 'bg-slate-300' => ! $iv->is_active])></span>
                    {{ $iv->name }}
                    <span class="rounded-md bg-white px-1.5 text-xs font-semibold tabular-nums ring-1 ring-slate-200">{{ $perInterviewer[$iv->id] ?? 0 }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Filters --}}
    <div class="card p-4">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="search" wire:model.live.debounce.400ms="q" class="input-sm sm:col-span-2" placeholder="Search business, owner, mobile, area, ref…">
            <select wire:model.live="city" class="input-sm">
                <option value="">All cities</option>
                @foreach ($cities as $key => $c)
                    <option value="{{ $key }}" wire:key="fc-{{ $key }}">{{ $c['label']['en'] }}</option>
                @endforeach
            </select>
            <select wire:model.live="category" class="input-sm">
                <option value="">All categories</option>
                @foreach ($categories as $key => $c)
                    <option value="{{ $key }}" wire:key="fcat-{{ $key }}">{{ $c['short'] }}</option>
                @endforeach
            </select>
            <select wire:model.live="beta" class="input-sm">
                <option value="">Beta interest: any</option>
                @foreach ($betaOptions as $key => $o)
                    <option value="{{ $key }}" wire:key="fb-{{ $key }}">{{ $o['short'] }}</option>
                @endforeach
            </select>
            <label class="flex min-w-0 items-center gap-2 text-xs text-slate-500">From
                <input type="date" wire:model.live="from" class="input-sm min-w-0">
            </label>
            <label class="flex min-w-0 items-center gap-2 text-xs text-slate-500">To
                <input type="date" wire:model.live="to" class="input-sm min-w-0">
            </label>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
            <span class="text-slate-500"><strong class="text-slate-800">{{ $entries->total() }}</strong> entries</span>
            @if ($filters->active())
                <button type="button" wire:click="clearFilters" class="font-medium text-brand-700 hover:underline">Clear filters</button>
            @endif
            <a href="{{ route('admin.entries.export', $filters->query()) }}" class="btn-secondary btn-sm ml-auto">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Export CSV
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="card overflow-hidden" wire:loading.class="opacity-60">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Business</th>
                        <th>Owner Name</th>
                        <th>Mobile Number</th>
                        <th>Contact</th>
                        <th>Interviewer</th>
                        <th>City</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr wire:key="row-{{ $entry->id }}">
                            <td>
                                <div class="font-semibold text-slate-900">{{ $entry->business_name }}</div>
                                <div class="text-xs text-slate-500">{{ $entry->categoryLabel() }}</div>
                            </td>
                            <td class="font-medium text-slate-800">{{ $entry->owner_name }}</td>
                            <td class="whitespace-nowrap tabular-nums">+{{ $entry->ownerDialNumber() }}</td>
                            <td>
                                <div class="flex gap-1.5">
                                    <a href="tel:+{{ $entry->ownerDialNumber() }}" class="btn-sm btn bg-sky-50 text-sky-700 hover:bg-sky-100" title="Call {{ $entry->owner_name }}">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                                        Call
                                    </a>
                                    <a href="https://wa.me/{{ $entry->activeWhatsappNumber() }}" target="_blank" rel="noopener" class="btn-sm btn bg-emerald-50 text-emerald-700 hover:bg-emerald-100" title="WhatsApp {{ $entry->owner_name }}">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35ZM12.04 21.5h-.01a9.45 9.45 0 0 1-4.82-1.32l-.35-.21-3.58.94.96-3.49-.23-.36a9.43 9.43 0 0 1-1.45-5.03c0-5.22 4.25-9.46 9.48-9.46a9.4 9.4 0 0 1 6.7 2.78 9.4 9.4 0 0 1 2.77 6.69c0 5.22-4.25 9.46-9.47 9.46Zm8.06-17.52A11.33 11.33 0 0 0 12.04.64C5.76.64.65 5.75.65 12.03c0 2.01.52 3.97 1.52 5.69L.55 23.6l6.03-1.58a11.36 11.36 0 0 0 5.45 1.39h.01c6.28 0 11.39-5.11 11.39-11.39 0-3.04-1.18-5.9-3.33-8.05Z"/></svg>
                                        WhatsApp
                                    </a>
                                </div>
                            </td>
                            <td>{{ $entry->user?->name ?? $entry->interviewer_name }}</td>
                            <td class="whitespace-nowrap">{{ $entry->city }}</td>
                            <td class="text-xs whitespace-nowrap text-slate-500">{{ $entry->created_at->format('d M, h:i A') }}</td>
                            <td class="text-right"><a href="{{ route('admin.entries.show', $entry) }}" class="btn-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-12 text-center text-slate-500">No entries match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $entries->links() }}
</div>
