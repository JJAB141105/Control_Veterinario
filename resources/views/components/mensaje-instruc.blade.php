@props([
    'color' => null,
    'colorsvg' => null,
    'mensaje' => 'Mensaje por defecto',
])
@php

    switch ($color) {
        case 'violet':
            $colorsvg = 'w-5 h-5 text-violet-600';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-violet-50 px-4 py-2 rounded-full';
            break;
        case 'rose':
            $colorsvg = 'w-5 h-5 text-rose-600';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-rose-50 px-4 py-2 rounded-full';
            break;
        case 'teal':
            $colorsvg = 'w-5 h-5 text-teal-600';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-teal-50 px-4 py-2 rounded-full';
            break;
        case 'black':
            $colorsvg = 'w-5 h-5 text-black';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-indigo-50 px-4 py-2 rounded-full';
            break;
        case 'emerald':
            $colorsvg = 'w-5 h-5 text-emerald-400';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-emerald-50 px-4 py-2 rounded-full';
            break;
        case 'sky':
            $colorsvg = 'w-5 h-5 text-sky-400';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-sky-100 px-4 py-2 rounded-full';
            break;
        case 'indigo':
            $colorsvg = 'w-5 h-5 text-indigo-400';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-indigo-50 px-4 py-2 rounded-full';
            break;
        case 'amber':
            $colorsvg = 'w-5 h-5 text-amber-400';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-amber-50 px-4 py-2 rounded-full';
            break;
        case 'opacity':
            $colorsvg = 'w-5 h-5 text-slate-300';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-slate-50 px-4 py-2 rounded-full';
            break;
        case 'white':
            $colorsvg = 'w-5 h-5 text-white';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-white px-4 py-2 rounded-full';
            break;
        case 'red':
            $colorsvg = 'w-5 h-5 text-red-400';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-red-50 px-4 py-2 rounded-full';
            break;
        default:
            $colorsvg = 'w-5 h-5 text-black';
            $color = 'text-sm text-gray-500 mt-4 flex items-center gap-2 bg-black px-4 py-2 rounded-full';
            break;
    }

@endphp




<div class="flex justify-center">
    <p class="{{ $color }}">
        <svg class="{{ $colorsvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
            </path>
        </svg>
        <span>{{ $mensaje ?? 'Mensaje por defecto' }}</span>
    </p>
</div>
