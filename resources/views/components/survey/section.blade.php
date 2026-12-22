@props(['number', 'title'])
<section {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <div class="section-head">
        <span class="section-num">{{ $number }}</span>
        <h2 class="text-base font-semibold text-slate-900">{{ $title }}</h2>
    </div>
    <div class="space-y-5 p-5">
        {{ $slot }}
    </div>
</section>
