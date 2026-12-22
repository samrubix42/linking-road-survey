{{-- "Install App" banner: Chrome/Edge/Android use the native prompt; iPhone gets Add to Home Screen steps. Hidden once installed or dismissed. --}}
<div x-data="{
        canPrompt: !!window.deferredInstallPrompt,
        isIos: /iphone|ipad|ipod/i.test(navigator.userAgent),
        installed: window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true,
        dismissed: false,
        showIosHelp: false,
        init() {
            try { this.dismissed = localStorage.getItem('install-dismissed') === '1'; } catch (e) {}
        },
        async install() {
            if (! window.deferredInstallPrompt) { return; }
            window.deferredInstallPrompt.prompt();
            const choice = await window.deferredInstallPrompt.userChoice;
            window.deferredInstallPrompt = null;
            this.canPrompt = false;
            if (choice.outcome === 'accepted') { this.installed = true; }
        },
        dismiss() {
            this.dismissed = true;
            try { localStorage.setItem('install-dismissed', '1'); } catch (e) {}
        },
     }"
     x-on:install-available.window="canPrompt = true"
     x-on:install-done.window="installed = true"
     x-show="! installed && ! dismissed && (canPrompt || isIos)"
     x-cloak
     {{ $attributes->merge(['class' => 'rounded-2xl border border-brand-200 bg-brand-50 p-3.5']) }}>
    <div class="flex items-center gap-3">
        <img src="{{ asset('images/icon-192.png') }}" alt="" class="size-10 shrink-0 rounded-xl">
        <div class="min-w-0 flex-1 leading-tight">
            <div class="text-sm font-semibold text-slate-900">Install the survey app</div>
            <div class="text-xs text-slate-600">Open it from your home screen, full-screen.</div>
        </div>
        <button type="button" x-show="canPrompt" @click="install()" class="btn-primary btn-sm shrink-0">Install</button>
        <button type="button" x-show="! canPrompt && isIos" @click="showIosHelp = ! showIosHelp" class="btn-primary btn-sm shrink-0">How?</button>
        <button type="button" @click="dismiss()" class="shrink-0 rounded-lg p-1 text-slate-400 hover:bg-white hover:text-slate-600" aria-label="Dismiss">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <ol x-show="showIosHelp" x-cloak class="mt-3 list-decimal space-y-1 border-t border-brand-200 pt-3 pl-5 text-xs text-slate-700">
        <li>Open this page in <strong>Safari</strong>.</li>
        <li>Tap the <strong>Share</strong> button (square with an arrow ↑).</li>
        <li>Choose <strong>Add to Home Screen</strong>, then tap <strong>Add</strong>.</li>
    </ol>
</div>
