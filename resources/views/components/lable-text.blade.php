@props([
    'label' => '',
    'for' => '',
    'placeholder' => 'Rellene el campo',
    'type' => 'text',
    'name' => '',
    'id' => '',
    'pattern' => null,
    'value' => null,
    'class' => 'default',
    'required' => false,
    'readonly' => false,
    'title' => 'Por favor rellene el campo',
    'min' => null,
    'max' => null,
    'step' => null,
    'minlength' => null,
    'maxlength' => null,
    'wire:model.live.debounce.300ms' => null,
])

@php

    $wire = $wire ?? $name;

    switch ($class) {
        case 'teal':
            $class =
                'w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all';
            break;
        case 'rose':
            $class =
                'w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 outline-none transition-all';
            break;
        case 'emerald':
            $class =
                'w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all';
            break;
        case 'violet':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all';
            break;
        case 'sky':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all';
            break;
        case 'indigo':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all';
            break;
        case 'amber':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all';
            break;
        case 'slate':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 outline-none transition-all';
            break;
        case 'gray':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-gray-500 focus:ring-2 focus:ring-gray-200 outline-none transition-all';
            break;
        case 'red':
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all';
            break;
        default:
            $class =
                'w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all';
            break;
    }

@endphp





<div class="col-span-1 md:col-span-2">
    <label for="{{ $for }}" class="block text-sm font-semibold text-gray-700 mb-2">{{ $label }}</label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" placeholder="{{ $placeholder }}"
        class="{{ $class }}" title="{{ $title }}" @if ($required) required @endif
        @if ($min) min="{{ $min }}" @endif
        @if ($max) max="{{ $max }}" @endif
        @if ($readonly) readonly @endif
        @if ($value) value="{{ $value }}" @endif
        @if ($minlength) minlength="{{ $minlength }}" @endif
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($pattern) pattern="{{ $pattern }}" @endif
        @if ($type == 'number') min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" @endif
        wire:model.live.debounce.300ms="{{ $wire }}"
        oninvalid="this.setCustomValidity('Ingrese un valor valido')" oninput="this.setCustomValidity('')"
        autocomplete="off">
</div>
