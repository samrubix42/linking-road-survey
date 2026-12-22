@php
    $user = auth()->user();
    $links = [
        ['route' => 'admin.dashboard', 'match' => ['admin.dashboard'], 'label' => 'Dashboard', 'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z'],
        ['route' => 'admin.entries.index', 'match' => ['admin.entries.*'], 'label' => 'All Entries', 'icon' => 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z'],
        ['route' => 'admin.interviewers', 'match' => ['admin.interviewers'], 'label' => 'Interviewers', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
        ['route' => 'admin.password', 'match' => ['admin.password'], 'label' => 'Change Password', 'icon' => 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <x-head :title="$title ?? null" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            window.Alpine.data('surveyChart', (config) => ({
                chart: null,
                init() {
                    const brand = '#6233c0';
                    const isLine = config.type === 'line';
                    this.chart = new Chart(this.$refs.canvas, {
                        type: config.type,
                        data: {
                            labels: config.labels,
                            datasets: [{
                                label: config.label,
                                data: config.values,
                                backgroundColor: isLine ? 'rgba(98, 51, 192, 0.08)' : brand,
                                hoverBackgroundColor: '#432285',
                                borderColor: brand,
                                borderWidth: isLine ? 2 : 0,
                                borderRadius: 4,
                                borderSkipped: 'start',
                                maxBarThickness: 22,
                                fill: isLine,
                                cubicInterpolationMode: 'monotone',
                                pointRadius: isLine ? 0 : undefined,
                                pointHoverRadius: 5,
                                pointHitRadius: 12,
                            }],
                        },
                        options: {
                            maintainAspectRatio: false,
                            indexAxis: config.horizontal ? 'y' : 'x',
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: { display: false },
                                tooltip: { backgroundColor: '#0f172a', padding: 10, cornerRadius: 8, displayColors: false },
                            },
                            scales: {
                                x: { grid: { display: config.horizontal, color: '#eef2f7' }, border: { display: false }, ticks: { color: '#64748b', font: { size: 11 }, precision: 0, maxRotation: 0, autoSkipPadding: 12 }, beginAtZero: true },
                                y: { grid: { display: !config.horizontal, color: '#eef2f7' }, border: { display: false }, ticks: { color: '#475569', font: { size: 11.5 }, precision: 0 }, beginAtZero: true },
                            },
                        },
                    });
                },
                destroy() { this.chart?.destroy(); },
            }));
        });
    </script>
</head>
<body class="min-h-dvh">
<input type="checkbox" id="nav-toggle" class="peer hidden">

<aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform peer-checked:translate-x-0 lg:translate-x-0">
    <div class="flex h-16 items-center border-b border-slate-100 px-4">
        <x-brand size="sm" />
    </div>
    <div class="px-5 pt-5 pb-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Admin Panel</div>
    <nav class="flex-1 space-y-1 px-3">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @class(['nav-link', 'active' => request()->routeIs(...$link['match'])])>
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/></svg>
                {{ $link['label'] }}
            </a>
        @endforeach
    </nav>
    <div class="border-t border-slate-100 p-4">
        <div class="flex items-center gap-3">
            <span class="flex size-9 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">{{ $user->initials() }}</span>
            <div class="min-w-0 flex-1 leading-tight">
                <div class="truncate text-sm font-semibold text-slate-800">{{ $user->name }}</div>
                <div class="truncate text-xs text-slate-500">{{ $user->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn-secondary w-full btn-sm py-2">Sign out</button>
        </form>
    </div>
</aside>
<label for="nav-toggle" class="fixed inset-0 z-30 hidden bg-slate-900/30 peer-checked:block lg:hidden!"></label>

<div class="lg:pl-64">
    <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
        <label for="nav-toggle" class="btn-ghost btn-sm cursor-pointer lg:hidden" aria-label="Open menu">
            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </label>
        <h1 class="truncate text-lg font-semibold text-slate-900">{{ $title ?? 'Admin' }}</h1>
        <div class="ml-auto hidden text-xs text-slate-500 sm:block">{{ now()->format('D, d M Y · h:i A') }} IST</div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
        <x-flash class="mb-5" />
        {{ $slot }}
    </main>
</div>
</body>
</html>
