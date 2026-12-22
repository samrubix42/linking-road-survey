<div class="space-y-5">
    <div>
        <a href="{{ route('entries.index') }}" class="text-sm font-medium text-brand-700 hover:underline">← My Entries</a>
        <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-xl font-semibold text-slate-900">{{ $entry->business_name }}</h1>
                <p class="text-sm text-slate-500">{{ $entry->reference_code }} · Submitted {{ $entry->created_at->format('d M Y, h:i A') }}</p>
            </div>
            @can('update', $entry)
                <a href="{{ route('entries.edit', $entry) }}" class="btn-primary">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
                    Edit Entry
                </a>
            @endcan
        </div>
    </div>

    <x-entry-answers :entry="$entry" />
    <x-edit-history :entry="$entry" />
</div>
