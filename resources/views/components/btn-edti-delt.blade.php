@props(['editRoute' => null, 'deleteRoute' => null, 'downloadRoute' => null, 'viewRoute' => null])

<div class="flex justify-center items-center gap-1">

    @if ($editRoute)
        <a href="{{ $editRoute }}"
            class="text-gray-500 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-full transition" title="Editar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                </path>
            </svg>
        </a>
    @endif


    @if ($viewRoute)
        <a href="{{ $viewRoute }}"
            class="text-gray-500 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-full transition" title="Ver">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                </path>
            </svg>
        </a>
    @endif
    @if ($downloadRoute)
        <a href="{{ $downloadRoute }}"
            class="text-gray-500 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-full transition" title="Descargar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3 3m0 0l-3-3m3 3V8" />
            </svg>
        </a>
    @endif

    @if ($deleteRoute)
        <form action="{{ $deleteRoute }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-gray-500 hover:text-red-600 hover:bg-red-50 p-2 rounded-full transition"
                title="Eliminar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
            </button>
        </form>
    @endif


</div>
