@props(['type' => 'bar', 'data' => [], 'horizontal' => false, 'height' => null, 'label' => 'Entries'])
@php
    $labels = array_keys($data);
    $values = array_values($data);
    $height ??= $horizontal ? max(140, count($labels) * 34 + 30) : 260;
    $config = ['type' => $type, 'labels' => $labels, 'values' => $values, 'horizontal' => $horizontal, 'label' => $label];
@endphp
<div wire:key="chart-{{ md5(json_encode($config)) }}" x-data="surveyChart(@js($config))" style="height: {{ $height }}px" {{ $attributes->merge(['class' => 'relative']) }}>
    <canvas x-ref="canvas" role="img" aria-label="{{ $label }} chart"></canvas>
</div>
