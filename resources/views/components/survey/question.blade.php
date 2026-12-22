@props(['title', 'prompt' => null, 'required' => true])
<div {{ $attributes->merge(['class' => 'q-block']) }}>
    <h3 class="q-title">{{ $title }} @if ($required)<span class="req">*</span>@endif</h3>
    @if ($prompt)
        <p class="q-prompt">{{ $prompt }}</p>
    @else
        <div class="mb-3"></div>
    @endif
    {{ $slot }}
</div>
