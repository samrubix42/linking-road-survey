@php
    $user = auth()->user();
    $tabs = [
        ['route' => 'entries.create', 'match' => ['entries.create'], 'label' => 'New Survey', 'icon' => 'M12 4.5v15m7.5-7.5h-15'],
        ['route' => 'entries.index', 'match' => ['entries.index', 'entries.show', 'entries.edit'], 'label' => 'My Entries', 'icon' => 'M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm0 5.25h.007v.008H3.75V12Zm0 5.25h.007v.008H3.75v-.008Z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <x-head :title="$title ?? null" />
</head>
<body class="min-h-dvh pb-20 sm:pb-0">
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-14 max-w-3xl items-center justify-between gap-3 px-4">
        <x-brand size="md" />
        <div class="flex items-center gap-2">
            <nav class="mr-2 hidden items-center gap-1 sm:flex">
                @foreach ($tabs as $tab)
                    <a href="{{ route($tab['route']) }}" @class(['nav-link py-1.5', 'active' => request()->routeIs(...$tab['match'])])>{{ $tab['label'] }}</a>
                @endforeach
            </nav>
            <div class="hidden text-right leading-tight sm:block">
                <div class="text-sm font-semibold text-slate-800">{{ $user->name }}</div>
                <div class="text-[11px] text-slate-500">Interviewer</div>
            </div>
            <span class="flex size-9 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">{{ $user->initials() }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-ghost btn-sm" title="Sign out">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                    <span class="hidden sm:inline">Sign out</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto w-full max-w-3xl px-4 py-5 sm:py-8">
    <x-flash class="mb-5" />
    <x-install-app class="mb-5" />
    {{ $slot }}
</main>

<nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-2 border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)] sm:hidden">
    @foreach ($tabs as $tab)
        @php $active = request()->routeIs(...$tab['match']); @endphp
        <a href="{{ route($tab['route']) }}" @class(['flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-semibold', 'text-brand-700' => $active, 'text-slate-500' => ! $active])>
            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}"/></svg>
            {{ $tab['label'] }}
        </a>
    @endforeach
</nav>
</body>
</html>
