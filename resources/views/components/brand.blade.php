@props(['size' => 'md'])
@php
    [$techonika, $linkingRoad] = [
        'sm' => ['h-7', 'h-4'],
        'md' => ['h-10', 'h-6'],
        'lg' => ['h-14', 'h-8'],
    ][$size] ?? ['h-10', 'h-6'];
@endphp
<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    <img src="{{ asset('images/techonika-logo.png') }}" alt="Techonika" class="{{ $techonika }} w-auto">
    <span class="text-sm font-light text-slate-300">×</span>
    <img src="{{ asset('images/linkingroad-logo.png') }}" alt="LinkingRoad" class="{{ $linkingRoad }} w-auto">
</div>
