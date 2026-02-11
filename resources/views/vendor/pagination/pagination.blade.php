@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center mt-4">

        <div class="flex items-center bg-white rounded-full shadow-sm border border-gray-200 p-1 gap-1">

            {{-- 1. BOTÓN ANTERIOR --}}
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-2 py-2 text-gray-300 cursor-default rounded-full"
                    aria-disabled="true">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </span>
            @else
                <button type="button" wire:click="previousPage" rel="prev"
                    class="relative inline-flex items-center px-2 py-2 text-gray-500 hover:bg-gray-100 hover:text-violet-600 rounded-full transition duration-150 ease-in-out focus:outline-none">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            @endif

            {{-- 
               2. LOGICA MANUAL PARA REDUCIR ELEMENTOS 
               Calculamos solo 1 página antes y 1 página después de la actual.
            --}}
            @php
                $start = max($paginator->currentPage() - 1, 1);
                $end = min($paginator->currentPage() + 1, $paginator->lastPage());
            @endphp

            {{-- Si hay muchas páginas antes, mostramos puntos compactos --}}
            @if ($start > 1)
                <span class="text-gray-400 text-xs px-1">..</span>
            @endif

            {{-- Bucle manual de números --}}
            @foreach (range($start, $end) as $page)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page">
                        <span
                            class="relative inline-flex items-center justify-center w-8 h-8 text-sm font-bold text-white bg-violet-600 border border-violet-600 rounded-full shadow-md cursor-default">
                            {{ $page }}
                        </span>
                    </span>
                @else
                    <button type="button" wire:click="gotoPage({{ $page }})"
                        class="relative inline-flex items-center justify-center w-8 h-8 text-sm font-medium text-gray-600 bg-transparent rounded-full hover:bg-gray-100 hover:text-violet-600 focus:outline-none transition duration-150 ease-in-out">
                        {{ $page }}
                    </button>
                @endif
            @endforeach

            {{-- Si hay muchas páginas después, mostramos puntos compactos --}}
            @if ($end < $paginator->lastPage())
                <span class="text-gray-400 text-xs px-1">..</span>
            @endif

            {{-- 3. BOTÓN SIGUIENTE --}}
            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage" rel="next"
                    class="relative inline-flex items-center px-2 py-2 text-gray-500 hover:bg-gray-100 hover:text-violet-600 rounded-full transition duration-150 ease-in-out focus:outline-none">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            @else
                <span class="relative inline-flex items-center px-2 py-2 text-gray-300 cursor-default rounded-full"
                    aria-disabled="true">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </span>
            @endif

        </div>
    </nav>
@endif
