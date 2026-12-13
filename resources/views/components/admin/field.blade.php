@props([
    'label',
    'name',
    'value' => null,
    'type' => 'text',
    'required' => false,
    'options' => [],
    'rows' => 4,
    'hint' => null,
    'placeholder' => null,
])

@php
    $inputClass = 'w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20';
@endphp

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold text-primary">{{ $label }} @if($required)<span class="text-error">*</span>@endif</label>

    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @if($required) required @endif placeholder="{{ $placeholder }}"
                  class="{{ $inputClass }} @error($name) border-error @enderror">{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @if($required) required @endif class="{{ $inputClass }} @error($name) border-error @enderror">
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if($required) required @endif placeholder="{{ $placeholder }}"
               class="{{ $inputClass }} @error($name) border-error @enderror">
    @endif

    @error($name)
        <p class="mt-1 text-sm text-error">{{ $message }}</p>
    @enderror

    @if ($hint)
        <p class="mt-1 text-xs text-on-surface-variant">{{ $hint }}</p>
    @endif

    {{ $slot }}
</div>
