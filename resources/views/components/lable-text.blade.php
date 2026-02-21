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
    @if ($type === 'password')
        <div class="relative" x-data="{ show: false }">
            <input :type="show ? 'text' : 'password'" name="{{ $name }}" id="{{ $id }}"
                placeholder="{{ $placeholder }}" class="{{ $class }} pr-12" title="{{ $title }}"
                @if ($required) required @endif
                @if ($min) min="{{ $min }}" @endif
                @if ($max) max="{{ $max }}" @endif
                @if ($readonly) readonly @endif
                @if ($value) value="{{ $value }}" @endif
                @if ($minlength) minlength="{{ $minlength }}" @endif
                @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                @if ($pattern) pattern="{{ $pattern }}" @endif
                wire:model.live.debounce.300ms="{{ $wire }}"
                oninvalid="this.setCustomValidity('Ingrese un valor valido')" oninput="this.setCustomValidity('')"
                autocomplete="off">
            <button type="button" tabindex="-1" @mousedown="show = true" @mouseup="show = false"
                @mouseleave="show = false" @touchstart.passive="show = true" @touchend.passive="show = false"
                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-emerald-600 transition-colors cursor-pointer select-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                    :class="show ? 'text-emerald-600' : 'text-gray-500'" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
            placeholder="{{ $placeholder }}" class="{{ $class }}" title="{{ $title }}"
            @if ($required) required @endif
            @if ($min) min="{{ $min }}" @endif
            @if ($max) max="{{ $max }}" @endif
            @if ($step) step="{{ $step }}" @endif
            @if ($readonly) readonly @endif
            @if ($value) value="{{ $value }}" @endif
            @if ($minlength) minlength="{{ $minlength }}" @endif
            @if ($maxlength) maxlength="{{ $maxlength }}" @endif
            @if ($pattern) pattern="{{ $pattern }}" @endif
            @if ($type == 'date' || $type == 'time') onclick="this.showPicker()" style="cursor: pointer;" @endif
            wire:model.live.debounce.300ms="{{ $wire }}"
            oninvalid="this.setCustomValidity('Ingrese un valor valido')" oninput="this.setCustomValidity('')"
            autocomplete="off">
    @endif
</div>
