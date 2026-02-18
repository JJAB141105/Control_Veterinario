@props(['value' => [], 'species' => null])

@php

    switch ($species) {
        case 'dog':
            $species = '<svg class="w-6 h-6 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
  <path d="M226.5 69c-35.6 11.5-58.4 44.9-56.6 82.7-18-6.1-37.5-6.6-55.9 0C84.3 162.3 64 190 64 221.7c0 14.2 3.8 27.4 10.4 39L33.7 348.6c-13.8 30.2 8.3 63.4 41.5 63.4H285c13.2 0 25.6-7 32.6-18.4l24-39.1c25.4-4.8 47.9-19.3 63.5-40.9l19.1-26.6c24.6-34.2 19.4-82.3-11.8-109.9-20.9-18.5-49.3-24.3-75.1-16.7-12.7-44-50.6-77.8-96.6-91.4-4.7-1.4-9.5-2.1-14.2-2.1z"/>
</svg>';
            break;
        case 'cat':
            $species = '<svg class="w-6 h-6 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
  <path d="M226.5 69c-35.6 11.5-58.4 44.9-56.6 82.7-18-6.1-37.5-6.6-55.9 0C84.3 162.3 64 190 64 221.7c0 14.2 3.8 27.4 10.4 39L33.7 348.6c-13.8 30.2 8.3 63.4 41.5 63.4H285c13.2 0 25.6-7 32.6-18.4l24-39.1c25.4-4.8 47.9-19.3 63.5-40.9l19.1-26.6c24.6-34.2 19.4-82.3-11.8-109.9-20.9-18.5-49.3-24.3-75.1-16.7-12.7-44-50.6-77.8-96.6-91.4-4.7-1.4-9.5-2.1-14.2-2.1z"/>
</svg>';
            break;
        case 'bird':
            $species = '<svg class="w-6 h-6 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
  <path d="M226.5 69c-35.6 11.5-58.4 44.9-56.6 82.7-18-6.1-37.5-6.6-55.9 0C84.3 162.3 64 190 64 221.7c0 14.2 3.8 27.4 10.4 39L33.7 348.6c-13.8 30.2 8.3 63.4 41.5 63.4H285c13.2 0 25.6-7 32.6-18.4l24-39.1c25.4-4.8 47.9-19.3 63.5-40.9l19.1-26.6c24.6-34.2 19.4-82.3-11.8-109.9-20.9-18.5-49.3-24.3-75.1-16.7-12.7-44-50.6-77.8-96.6-91.4-4.7-1.4-9.5-2.1-14.2-2.1z"/>
</svg>';
            break;
        case 'reptile':
            $species = '<svg class="w-6 h-6 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
  <path d="M226.5 69c-35.6 11.5-58.4 44.9-56.6 82.7-18-6.1-37.5-6.6-55.9 0C84.3 162.3 64 190 64 221.7c0 14.2 3.8 27.4 10.4 39L33.7 348.6c-13.8 30.2 8.3 63.4 41.5 63.4H285c13.2 0 25.6-7 32.6-18.4l24-39.1c25.4-4.8 47.9-19.3 63.5-40.9l19.1-26.6c24.6-34.2 19.4-82.3-11.8-109.9-20.9-18.5-49.3-24.3-75.1-16.7-12.7-44-50.6-77.8-96.6-91.4-4.7-1.4-9.5-2.1-14.2-2.1z"/>
</svg>';
            break;
        case 'fish':
            $species = '<svg class="w-6 h-6 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
  <path d="M226.5 69c-35.6 11.5-58.4 44.9-56.6 82.7-18-6.1-37.5-6.6-55.9 0C84.3 162.3 64 190 64 221.7c0 14.2 3.8 27.4 10.4 39L33.7 348.6c-13.8 30.2 8.3 63.4 41.5 63.4H285c13.2 0 25.6-7 32.6-18.4l24-39.1c25.4-4.8 47.9-19.3 63.5-40.9l19.1-26.6c24.6-34.2 19.4-82.3-11.8-109.9-20.9-18.5-49.3-24.3-75.1-16.7-12.7-44-50.6-77.8-96.6-91.4-4.7-1.4-9.5-2.1-14.2-2.1z"/>
</svg>';
            break;
        default:
            $species = '<svg class="w-6 h-6 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
  <path d="M226.5 69c-35.6 11.5-58.4 44.9-56.6 82.7-18-6.1-37.5-6.6-55.9 0C84.3 162.3 64 190 64 221.7c0 14.2 3.8 27.4 10.4 39L33.7 348.6c-13.8 30.2 8.3 63.4 41.5 63.4H285c13.2 0 25.6-7 32.6-18.4l24-39.1c25.4-4.8 47.9-19.3 63.5-40.9l19.1-26.6c24.6-34.2 19.4-82.3-11.8-109.9-20.9-18.5-49.3-24.3-75.1-16.7-12.7-44-50.6-77.8-96.6-91.4-4.7-1.4-9.5-2.1-14.2-2.1z"/>
</svg>';
            break;
    }

@endphp
@foreach ($value as $pet)
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label
                class="cursor-pointer border-2 border-gray-100 rounded-xl p-3 flex items-center gap-3 transition-all duration-200 hover:border-teal-200 relative">
                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500">
                    {!! $species !!}
                </div>
                <div>
                    <p class="font-bold text-sm text-gray-800">{{ $pet->nombre }}</p>
                    <p class="text-xs text-gray-500">{{ $pet->especie }}</p>
                </div>
            </label>
        </div>
    </div>
@endforeach
