@props(['entry'])
@php
    $labels = \App\Support\SurveyCatalog::fieldLabels();
    $format = fn (string $field, mixed $value): string => \App\Support\SurveyCatalog::formatValue($field, $value, $entry->q6_track);
@endphp
<section class="card overflow-hidden">
    <div class="card-header">
        <div>
            <h2 class="card-title">Edit History</h2>
            <p class="card-sub">Every change with before & after values · IST</p>
        </div>
        <span class="badge-gray">{{ $entry->edits->count() }} {{ Str::plural('edit', $entry->edits->count()) }}</span>
    </div>

    @if ($entry->edits->isEmpty())
        <p class="px-5 py-6 text-sm text-slate-500">This entry has not been edited since it was submitted on {{ $entry->created_at->format('d M Y, h:i A') }}.</p>
    @else
        <ol class="divide-y divide-slate-100">
            @foreach ($entry->edits as $edit)
                <li class="px-5 py-4" wire:key="edit-{{ $edit->id }}">
                    <div class="mb-3 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
                        <span class="font-semibold text-slate-800">{{ $edit->user?->name ?? 'Unknown' }}</span>
                        <span class="text-slate-400">edited {{ count($edit->changes) }} {{ Str::plural('field', count($edit->changes)) }}</span>
                        <span class="ml-auto text-xs text-slate-500">{{ $edit->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="table">
                            <thead>
                                <tr><th class="w-1/4">Field</th><th>Before</th><th>After</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($edit->changes as $field => $change)
                                    <tr wire:key="edit-{{ $edit->id }}-{{ $field }}">
                                        <td class="font-medium text-slate-600">{{ $labels[$field] ?? $field }}</td>
                                        <td><span class="rounded bg-rose-50 px-1.5 py-0.5 text-rose-700 line-through decoration-rose-300">{{ $format($field, $change['before']) }}</span></td>
                                        <td><span class="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700">{{ $format($field, $change['after']) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</section>
