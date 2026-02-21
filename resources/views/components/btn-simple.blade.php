@props(['type' => 'default', 'href' => null, 'id' => null])

@php
    $class = '';
    switch ($type) {
        case 'teal':
            $class =
                'bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'rose':
            $class =
                'bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'sky':
            $class =
                'bg-sky-600 hover:bg-sky-700 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'emerald':
            $class =
                'bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'slate':
            $class =
                'hover:bg-slate-100 border-2 border-slate-300 text-black font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'indigo':
            $class =
                'bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'violet':
            $class =
                'bg-violet-500 hover:bg-violet-600 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'amber':
            $class =
                'bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        case 'red':
            $class =
                'bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
        default:
            $class =
                'bg-sky-600 hover:bg-sky-700 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center';
            break;
    }
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($id) id="{{ $id }}" @endif
        {{ $attributes->merge(['class' => $class]) }}>
        {{ $slot }}
    </a>
@else
    <button type="submit" @if ($id) id="{{ $id }}" @endif
        {{ $attributes->merge(['class' => $class]) }}>
        {{ $slot }}
    </button>
@endif
