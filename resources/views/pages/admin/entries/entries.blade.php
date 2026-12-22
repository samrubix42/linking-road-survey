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
                        <th>Interviewer</th>
                        <th>Category / City</th>
                        <th>Beta</th>
                        <th>WTP</th>
                        <th class="text-center">Warmth</th>
                        <th>Survey Date</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr wire:key="row-{{ $entry->id }}">
                            <td>
                                <div class="font-semibold text-slate-900">{{ $entry->business_name }}</div>
                                <div class="text-xs text-slate-500">{{ $entry->owner_name }} · {{ $entry->owner_mobile }} · {{ $entry->reference_code }}</div>
                            </td>
                            <td>{{ $entry->user?->name ?? $entry->interviewer_name }}</td>
                            <td>
                                <div>{{ $entry->categoryLabel() }}</div>
                                <div class="text-xs text-slate-500">{{ $entry->city }} · {{ $entry->hub_area }}</div>
                            </td>
                            <td><span @class(['badge-green' => $entry->q10_beta === 'yes', 'badge-amber' => $entry->q10_beta === 'maybe', 'badge-rose' => $entry->q10_beta === 'no'])>{{ $entry->answerLabel('q10_beta') }}</span></td>
                            <td class="whitespace-nowrap">{{ $entry->answerLabel('q9_wtp') }}</td>
                            <td class="text-center font-semibold tabular-nums">{{ $entry->warmth_score }}/5</td>
                            <td class="whitespace-nowrap">{{ $entry->survey_date->format('d M Y') }}</td>
                            <td class="text-xs whitespace-nowrap text-slate-500">
                                {{ $entry->created_at->format('d M, h:i A') }}
                                @if ($entry->edit_count > 0)
                                    <div><span class="badge-blue mt-1">Edited {{ $entry->edit_count }}×</span></div>
                                @endif
                            </td>
                            <td class="text-right"><a href="{{ route('admin.entries.show', $entry) }}" class="btn-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-12 text-center text-slate-500">No entries match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $entries->links() }}
</div>
