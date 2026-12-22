@props([
    'model',
    'options' => [],
    'type' => 'radio',
    'live' => false,
    'disabled' => [],
    'cols' => 'sm:grid-cols-2',
])
<div class="grid grid-cols-1 gap-2 {{ $cols }}">
    @foreach ($options as $value => $label)
        <label class="chip" wire:key="{{ $model }}-{{ $value }}">
            <input type="{{ $type }}" value="{{ $value }}"
                   @if ($live) wire:model.live="{{ $model }}" @else wire:model="{{ $model }}" @endif
                   @disabled(in_array($value, $disabled, true))>
            <span>{{ $label }}</span>
        </label>
    @endforeach
</div>
@error($model)
    <p class="field-error">{{ $message }}</p>
@enderror
@error($model.'.*')
    <p class="field-error">{{ $message }}</p>
@enderror
