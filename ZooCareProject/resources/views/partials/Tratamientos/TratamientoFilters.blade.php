@php
    $search = $search ?? '';
    $estado = $estado ?? '';
    $otrosfiltros = $otrosfiltros ?? '';
@endphp

<div
    class="w-full flex flex-col md:flex-row gap-4 justify-between items-end bg-white p-4 rounded-xl shadow-sm shadow-indigo-100">

    <div class="w-full md:w-1/3">
        <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
            Buscar Tratamiento
        </label>
        <div class="relative">
            <input type="text" id="search" placeholder="Nombre del dueño o mascota..."
                class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all"
                wire:model.live.debounce.300ms="search" autocomplete="off">
        </div>
    </div>
    <div class="w-full md:w-1/3">
        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
            Estado del Tratamiento
        </label>
        <div>
            <div x-data="{ open: false, selectedName: 'Todos', selectedId: @entangle('estado').live }" class="relative" @click.outside="open = false">
                <button type="button" @click="open = !open"
                    class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all shadow-sm hover:border-red-300">
                    <span x-text="selectedId ? selectedName : 'Todos'"
                        :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-1"
                    class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto custom-scrollbar ring-1 ring-black ring-opacity-5"
                    style="display: none;">

                    <div class="py-1">
                        <div @click="selectedName = 'Todos'; selectedId = ''; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Todos</span>
                            <span x-show="!selectedId" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        <div @click="selectedName = 'En Proceso'; selectedId = 'En Proceso'; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">En Proceso</span>
                            <span x-show="selectedId == 'En Proceso'" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        <div @click="selectedName = 'Finalizado'; selectedId = 'Finalizado'; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Finalizado</span>
                            <span x-show="selectedId == 'Finalizado'" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="w-full md:w-1/3">
        <label for="otrosfiltros" class="block text-sm font-semibold text-gray-700 mb-2">
            Otros Filtros
        </label>
        <div>
            <div x-data="{ open: false, selectedName: 'Todos', selectedId: @entangle('otrosfiltros').live }" class="relative" @click.outside="open = false">
                <button type="button" @click="open = !open"
                    class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all shadow-sm hover:border-red-300">
                    <span x-text="selectedId ? selectedName : 'Todos'"
                        :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-1"
                    class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto custom-scrollbar ring-1 ring-black ring-opacity-5"
                    style="display: none;">

                    <div class="py-1">
                        <div @click="selectedName = 'Todos'; selectedId = ''; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Todos</span>
                            <span x-show="!selectedId" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        <div @click="selectedName = 'Mas recientes'; selectedId = 'Marecientes'; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Mas recientes</span>
                            <span x-show="selectedId == 'Marecientes'" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        <div @click="selectedName = 'Menos recientes'; selectedId = 'Merecientes'; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Menos recientes</span>
                            <span x-show="selectedId == 'Merecientes'" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        <div @click="selectedName = 'Con vacuna'; selectedId = 'CVacuna'; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Con vacuna</span>
                            <span x-show="selectedId == 'CVacuna'" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        <div @click="selectedName = 'Sin vacuna'; selectedId = 'SVacuna'; open = false"
                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-red-700">Sin vacuna</span>
                            <span x-show="selectedId == 'SVacuna'" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-data="{
        search: @entangle('search'),
        estado: @entangle('estado'),
        otrosfiltros: @entangle('otrosfiltros')
    }" x-show="search || estado || otrosfiltros" x-transition.opacity.duration.500ms
        class="w-full md:w-auto" style="display: none;">
        <button wire:click="limpiarFiltros" type="button"
            class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition border border-transparent">
            Limpiar
        </button>
    </div>
</div>

<script>
    (function() {
        const input = document.getElementById('search');
        if (!input) return;

        // Permitimos letras Unicode, números, espacios, guion y apóstrofe
        const sanitize = (value) => value.replace(/[^\p{L}\p{N} \-']/gu, '');

        input.addEventListener('input', (e) => {
            const sanitized = sanitize(e.target.value);
            if (sanitized !== e.target.value) {
                e.target.value = sanitized;
            }
        });
    })();
</script>
