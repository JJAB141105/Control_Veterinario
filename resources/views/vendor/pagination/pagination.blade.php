@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">

        {{-- Versión Móvil --}}
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span
                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-default leading-5 rounded-full">
                    « Anterior
                </span>
            @else
                <a href="#" wire:click.prevent="previousPage"
                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 rounded-full hover:text-indigo-500 hover:bg-indigo-50 hover:border-indigo-300 transition duration-150 ease-in-out">
                    « Anterior
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="#" wire:click.prevent="nextPage"
                    class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 rounded-full hover:text-indigo-500 hover:bg-indigo-50 hover:border-indigo-300 transition duration-150 ease-in-out">
                    Siguiente »
                </a>
            @else
                <span
                    class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-default leading-5 rounded-full">
                    Siguiente »
                </span>
            @endif
        </div>

        {{-- Versión Escritorio --}}
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-center">

            <div>
                <span
                    class="relative z-0 inline-flex shadow-sm rounded-full gap-1 p-1 bg-gray-50 border border-gray-200">

                    {{-- Botón Anterior --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span
                                class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 cursor-default rounded-l-full leading-5"
                                aria-hidden="true">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="#" wire:click.prevent="previousPage" rel="prev"
                            class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 rounded-full hover:bg-white hover:text-indigo-600 hover:shadow-sm focus:z-10 focus:outline-none focus:ring ring-indigo-300 active:bg-gray-100 transition ease-in-out duration-150"
                            aria-label="{{ __('pagination.previous') }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif

                    {{-- Números de página --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span
                                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 cursor-default leading-5">{{ $element }}</span>
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span
                                            class="relative inline-flex items-center px-4 py-2 text-sm font-bold text-white bg-indigo-600 border border-indigo-600 rounded-full shadow-md transform scale-105 cursor-default leading-5">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="#" wire:click.prevent="gotoPage({{ $page }})"
                                        class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-transparent rounded-full hover:bg-white hover:text-indigo-600 hover:shadow-md hover:-translate-y-0.5 focus:z-10 focus:outline-none focus:ring ring-indigo-300 transition ease-in-out duration-200"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Botón Siguiente --}}
                    @if ($paginator->hasMorePages())
                        <a href="#" wire:click.prevent="nextPage" rel="next"
                            class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 rounded-full hover:bg-white hover:text-indigo-600 hover:shadow-sm focus:z-10 focus:outline-none focus:ring ring-indigo-300 active:bg-gray-100 transition ease-in-out duration-150"
                            aria-label="{{ __('pagination.next') }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span
                                class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 cursor-default rounded-r-full leading-5"
                                aria-hidden="true">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
