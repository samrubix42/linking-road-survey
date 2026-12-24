<div>
    <div class="mb-5 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">My Entries</h1>
            <p class="text-sm text-slate-500">All surveys you have submitted. You can edit them; every edit is recorded.</p>
        </div>
        <a href="{{ route('entries.create') }}" class="btn-primary hidden sm:inline-flex">+ New Survey</a>
    </div>

    <div class="mb-5 grid grid-cols-3 gap-3">
        @foreach (['Today' => $stats->today, 'This Week' => $stats->week, 'Total' => $stats->total] as $label => $value)
            <div class="kpi text-center" wire:key="stat-{{ $label }}">
                <div class="kpi-label">{{ $label }}</div>
                <div class="kpi-value">{{ (int) $value }}</div>
            </div>
        @endforeach
    </div>

    <div class="relative mb-4">
        <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        <input type="search" wire:model.live.debounce.400ms="search" class="input pl-10" placeholder="Search business, owner, mobile or reference">
    </div>

    <div class="space-y-3">
        @forelse ($entries as $entry)
            <a href="{{ route('entries.show', $entry) }}" wire:key="entry-{{ $entry->id }}" class="card block p-4 transition hover:border-brand-300 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="truncate font-semibold text-slate-900">{{ $entry->business_name }}</div>
                        <div class="mt-0.5 truncate text-sm text-slate-500">{{ $entry->owner_name }} · +{{ $entry->ownerDialNumber() }}</div>
                    </div>
                    <span class="shrink-0 text-xs font-medium text-slate-400">{{ $entry->reference_code }}</span>
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-1.5">
                    <span class="badge-gray">{{ $entry->categoryLabel() }}</span>
                    <span class="badge-gray">{{ $entry->city }}</span>
                    <span @class(['badge-green' => $entry->q10_beta === 'yes', 'badge-amber' => $entry->q10_beta === 'maybe', 'badge-rose' => $entry->q10_beta === 'no'])>Beta: {{ $entry->answerLabel('q10_beta') }}</span>
                    @if ($entry->edit_count > 0)
                        <span class="badge-blue">Edited {{ $entry->edit_count }}×</span>
                    @endif
                </div>
                <div class="mt-3 text-xs text-slate-400">Submitted {{ $entry->created_at->format('d M Y, h:i A') }}</div>
            </a>
        @empty
            <div class="card p-10 text-center">
                <p class="font-semibold text-slate-800">{{ $search !== '' ? 'No entries match your search.' : 'No entries yet' }}</p>
                <p class="mt-1 text-sm text-slate-500">Surveys you submit will appear here.</p>
                <a href="{{ route('entries.create') }}" class="btn-primary mt-4">Start a survey</a>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $entries->links() }}</div>
</div>
