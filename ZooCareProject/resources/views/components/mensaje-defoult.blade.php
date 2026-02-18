@props([
    'type' => 'default',
    'titulo' => 'No hay',
    'mensaje' => 'registrados',
    'id' => null,
])
@php
    switch ($type) {
        case 'teal':
            $class = 'text-teal-600 font-bold';
            break;
        case 'sky':
            $class = 'text-sky-600 font-bold';
            break;
        case 'emerald':
            $class = 'text-emerald-600 font-bold';
            break;
        case 'violet':
            $class = 'text-violet-600 font-bold';
            break;
        case 'amber':
            $class = 'text-amber-600 font-bold';
            break;
        case 'indigo':
            $class = 'text-indigo-600 font-bold';
            break;
        case 'red':
            $class = 'text-red-600 font-bold';
            break;
        default:
            $class = 'text-slate-600 font-bold';
    }
@endphp


<div class="flex flex-col items-center justify-center py-20 text-gray-400" id="{{ $id }}">
    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#666666"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <circle cx="8" cy="9" r="1" fill="#666666" stroke="none"></circle>
        <circle cx="16" cy="9" r="1" fill="#666666" stroke="none"></circle>
        <path d="M7 16c.5-2 2.5-3.5 5-3.5s4.5 1.5 5 3.5"></path>
    </svg>
    <h1 class="gap-1">
        {{ $titulo }} <span class="{{ $class }}">{{ $slot }}</span> {{ $mensaje }}
    </h1>
</div>
