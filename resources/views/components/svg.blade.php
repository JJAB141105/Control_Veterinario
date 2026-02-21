@props([
    'type' => '',
    'color' => 'black',
])
@php

    switch ($color) {
        case 'rose':
            $color = 'w-5 h-5 text-rose-600 scale-120';
            break;
        case 'black':
            $color = 'w-5 h-5 text-black scale-120';
            break;
        case 'emerald':
            $color = 'w-5 h-5 text-emerald-400 scale-120';
            break;
        case 'sky':
            $color = 'w-5 h-5 text-sky-400 scale-120';
            break;
        case 'indigo':
            $color = 'w-5 h-5 text-indigo-400 scale-120';
            break;
        case 'amber':
            $color = 'w-5 h-5 text-amber-400 scale-120';
            break;
        case 'opacity':
            $color = 'w-5 h-5 text-slate-300 scale-120';
            break;
        case 'white':
            $color = 'w-5 h-5 text-white scale-120';
            break;
        case 'violet':
            $color = 'w-5 h-5 text-violet-400 scale-120';
            break;
        case 'red':
            $color = 'w-5 h-5 text-red-400 scale-120';
            break;
        default:
            $color = 'w-5 h-5 text-black scale-120';
            break;
    }
    switch ($type) {
        case 'mail':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />';
            break;
        case 'phone':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />';
            break;
        case 'arroba':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>';
            break;
        case 'person':
            $path =
                '<path  d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z" />';
            break;
        case 'create':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>';
        case 'lightbulb':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>';
            break;
        case 'arrow-right':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>';
            break;
        case 'arrow-left':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>';
            break;
        case 'vacuna':
            $path =
                '<path d="M19.4 6.7l-1.1-1.1c-.4-.4-1-.4-1.4 0L7.1 15.4c-.4.4-.4 1 0 1.4l1.1 1.1c.4.4 1 .4 1.4 0l9.8-9.8c.4-.4.4-1 0-1.4zM22 4.1L19.9 2 18.5 3.4 20.6 5.5 22 4.1zM6.4 17.5l-3.2 3.2 1.4 1.4 3.2-3.2-1.4-1.4z" />';
            break;
        case 'tratamiento':
            $path =
                '<path d="M20 6h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zM10 4h4v2h-4V4zm10 16H4V8h16v12zm-9-1h2v-3h3v-2h-3v-3h-2v3H8v2h3v3z"/>';
            break;
        case 'cita':
            $path =
                '<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h5v5H7v-5z"/>';
            break;
        case 'estadistica':
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>';
            break;
        case 'plus':
            $path = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>';
            break;
        default:
            $path =
                '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />';
            break;
    }
@endphp

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
    class="{{ $color }}">
    {!! $path !!} </svg>
