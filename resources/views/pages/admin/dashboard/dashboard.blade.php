@php
    $k = $stats['kpis'];
    $q = $stats['questions'];
@endphp
<div class="space-y-6">
    {{-- Filters --}}
    <div class="card flex flex-wrap items-center gap-3 p-4">
        <select wire:model.live="interviewer" class="input-sm w-auto min-w-44">
            <option value="">All interviewers</option>
            @foreach ($interviewers as $iv)
                <option value="{{ $iv->id }}" wire:key="div-{{ $iv->id }}">{{ $iv->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="city" class="input-sm w-auto min-w-36">
            <option value="">All cities</option>
            @foreach ($cities as $key => $c)
                <option value="{{ $key }}" wire:key="dc-{{ $key }}">{{ $c['label']['en'] }}</option>
            @endforeach
        </select>
        <div class="flex items-center gap-2">
            <input type="date" wire:model.live="from" class="input-sm w-auto" title="From">
            <span class="text-slate-400">–</span>
            <input type="date" wire:model.live="to" class="input-sm w-auto" title="To">
        </div>
        <div class="inline-flex rounded-lg border border-slate-200 p-0.5">
            @foreach ([1 => 'Today', 7 => '7D', 30 => '30D'] as $days => $label)
                <button type="button" wire:click="setRange({{ $days }})" wire:key="range-{{ $days }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-100">{{ $label }}</button>
            @endforeach
        </div>
        @if ($filters->active())
            <button type="button" wire:click="clearFilters" class="text-sm font-medium text-brand-700 hover:underline">Reset</button>
        @endif
        <span wire:loading class="text-xs text-slate-400">Updating…</span>
        <a href="{{ route('admin.entries.export', $filters->query()) }}" class="btn-secondary btn-sm ml-auto">Export CSV</a>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div class="kpi">
            <div class="kpi-label">Total Entries</div>
            <div class="kpi-value">{{ number_format($k['total']) }}</div>
            <div class="kpi-foot">{{ $k['today'] }} today · {{ $k['week'] }} this week</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Interviewers</div>
            <div class="kpi-value">{{ $k['interviewers_active'] }}<span class="text-base font-normal text-slate-400"> / {{ $k['interviewers_total'] }}</span></div>
            <div class="kpi-foot">active · {{ $k['interviewers_reporting_today'] }} submitted today</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Beta Trial Interest</div>
            <div class="kpi-value">{{ $k['beta_yes_pct'] }}%</div>
            <div class="kpi-foot">{{ $k['beta_yes'] }} said “Yes” · {{ $k['hot_leads'] }} hot leads</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Avg. Willingness to Pay</div>
            <div class="kpi-value">₹{{ number_format($k['avg_wtp']) }}<span class="text-base font-normal text-slate-400">/mo</span></div>
            <div class="kpi-foot">{{ $k['paying_pct'] }}% would pay ₹499+</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Avg. Warmth Score</div>
            <div class="kpi-value">{{ $k['avg_warmth'] }}<span class="text-base font-normal text-slate-400"> / 5</span></div>
            <div class="kpi-foot">Real pain vs. polite yes</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Proof of Visit</div>
            <div class="kpi-value">{{ $k['proof_pct'] }}%</div>
            <div class="kpi-foot">entries with photo or GPS</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Hot Leads</div>
            <div class="kpi-value">{{ $k['hot_leads'] }}</div>
            <div class="kpi-foot">Beta “Yes” + warmth 4–5</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Edited Entries</div>
            <div class="kpi-value">{{ $k['edited'] }}</div>
            <div class="kpi-foot">with before/after history</div>
        </div>
    </div>

    {{-- Trend --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Daily Entries</h2>
                <p class="card-sub">By survey date · {{ $stats['trend']['labels'][0] ?? '' }} – {{ last($stats['trend']['labels']) ?: '' }}</p>
            </div>
        </div>
        <div class="p-4">
            <x-chart type="line" :data="array_combine($stats['trend']['labels'], $stats['trend']['values'])" :height="240" />
        </div>
    </div>

    {{-- Interviewer performance --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <div>
                <h2 class="card-title">Interviewer Performance</h2>
                <p class="card-sub">Within the selected filters</p>
            </div>
            <a href="{{ route('admin.interviewers') }}" class="text-sm font-medium text-brand-700 hover:underline">Manage →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Interviewer</th>
                        <th class="text-right">Entries</th>
                        <th class="text-right">Today</th>
                        <th class="text-right">Avg Warmth</th>
                        <th class="text-right">Beta Yes</th>
                        <th class="text-right">Proof</th>
                        <th class="text-right">Edited</th>
                        <th>Last Entry</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stats['byInterviewer'] as $row)
                        <tr wire:key="perf-{{ $row['id'] }}">
                            <td>
                                <span class="font-semibold text-slate-900">{{ $row['name'] }}</span>
                                @unless ($row['is_active']) <span class="badge-gray ml-1">Inactive</span> @endunless
                            </td>
                            <td class="text-right font-semibold tabular-nums">{{ $row['total'] }}</td>
                            <td class="text-right tabular-nums">{{ $row['today'] }}</td>
                            <td class="text-right tabular-nums">{{ $row['avg_warmth'] ?? '—' }}</td>
                            <td class="text-right tabular-nums">{{ $row['total'] ? $row['beta_yes_pct'].'%' : '—' }}</td>
                            <td class="text-right tabular-nums">{{ $row['total'] ? $row['proof_pct'].'%' : '—' }}</td>
                            <td class="text-right tabular-nums">{{ $row['edited'] }}</td>
                            <td class="text-xs whitespace-nowrap text-slate-500">{{ $row['last_entry']?->format('d M, h:i A') ?? '—' }}</td>
                            <td class="text-right"><a href="{{ route('admin.entries.index', ['interviewer' => $row['id']]) }}" class="btn-secondary btn-sm">Entries</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-10 text-center text-slate-500">No interviewers yet. <a href="{{ route('admin.interviewers') }}" class="font-medium text-brand-700 hover:underline">Add one</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Distribution charts --}}
    <div class="grid gap-5 lg:grid-cols-2">
        @php
            $charts = [
                ['title' => 'Entries by Interviewer', 'sub' => 'Number of surveys', 'data' => $stats['byInterviewer']->pluck('total', 'name')->all()],
                ['title' => 'Business Category', 'sub' => 'Number of surveys', 'data' => $stats['category']],
                ['title' => 'City', 'sub' => 'Number of surveys', 'data' => $stats['city']],
                ['title' => 'Warmth Score', 'sub' => 'Interviewer rating, 1 = polite, 5 = urgent', 'data' => $stats['warmth']],
            ];
            foreach ($q as $field => $question) {
                $charts[] = ['title' => $question['title'], 'sub' => $question['multi'] ? 'Multiple answers allowed · respondents choosing each' : 'Single answer · respondents', 'data' => $question['data']];
            }
        @endphp
        @foreach ($charts as $chart)
            <div class="card" wire:key="dist-{{ $loop->index }}">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">{{ $chart['title'] }}</h2>
                        <p class="card-sub">{{ $chart['sub'] }}</p>
                    </div>
                </div>
                <div class="p-4">
                    @if (array_sum($chart['data']) > 0)
                        <x-chart :data="$chart['data']" horizontal />
                    @else
                        <p class="py-10 text-center text-sm text-slate-400">No data yet</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Recent --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Latest Entries</h2>
            <a href="{{ route('admin.entries.index') }}" class="text-sm font-medium text-brand-700 hover:underline">View all →</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse ($stats['recent'] as $entry)
                <li wire:key="recent-{{ $entry->id }}">
                    <a href="{{ route('admin.entries.show', $entry) }}" class="flex items-center gap-4 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-medium text-slate-900">{{ $entry->business_name }}</div>
                            <div class="truncate text-xs text-slate-500">{{ $entry->user?->name }} · {{ $entry->categoryLabel() }} · {{ $entry->city }}</div>
                        </div>
                        <span @class(['badge-green' => $entry->q10_beta === 'yes', 'badge-amber' => $entry->q10_beta === 'maybe', 'badge-rose' => $entry->q10_beta === 'no'])>{{ $entry->answerLabel('q10_beta') }}</span>
                        <span class="hidden text-xs text-slate-500 sm:block">{{ $entry->created_at->format('d M, h:i A') }}</span>
                    </a>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-500">No entries yet.</li>
            @endforelse
        </ul>
    </div>
</div>
