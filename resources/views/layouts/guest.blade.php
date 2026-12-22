<!DOCTYPE html>
<html lang="en">
<head>
    <x-head :title="$title ?? null" />
</head>
<body class="min-h-dvh bg-[radial-gradient(1200px_600px_at_50%_-10%,var(--color-brand-100),transparent)]">
<main class="mx-auto flex min-h-dvh w-full max-w-md flex-col justify-center px-4 py-10">
    <div class="mb-8 flex justify-center">
        <x-brand size="lg" />
    </div>
    <x-install-app class="mb-4" />
    {{ $slot }}
    <p class="mt-8 text-center text-xs text-slate-400">MSME Field Market Research · All times in IST (Asia/Kolkata)</p>
</main>
</body>
</html>
