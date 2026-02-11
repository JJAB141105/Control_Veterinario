@php
    use App\Models\species;
    $species = species::all();
@endphp

<div class="mb-6 bg-white p-4 rounded-xl shadow-sm shadow-violet-100">

    <div class="flex flex-col md:flex-row gap-4 items-end">

        <div class="w-full md:w-1/3">
            <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Buscar Vacuna</label>
            <input type="text" placeholder="Nombre de la vacuna..." id="search"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                wire:model.live.debounce.300ms="search" autocomplete="off">
        </div>

        <div class="w-full md:w-1/3">
            <label for="dosisF" class="block text-sm font-semibold text-gray-700 mb-2">Dosis</label>
            <input type="number" id="dosisF" placeholder="123"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                wire:model.live.debounce.300ms="dosisF" autocomplete="off"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                         if(this.value > 200) this.value = 200;">
        </div>

        <div class="w-full md:w-1/3">
            <label for="categoryF" class="block text-sm font-semibold text-gray-700 mb-2">Categoria</label>
            <div x-data="{ open: false, selectedName: 'Todos', selectedId: @entangle('categoryF').live }" class="relative" @click.outside="open = false">
                <button type="button" @click="open = !open"
                    class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all shadow-sm hover:border-violet-300">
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
                            class="px-4 py-3 hover:bg-violet-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                            <span class="font-medium group-hover:text-violet-700">Todos</span>
                            <span x-show="!selectedId" class="text-violet-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                        @foreach ($species as $especie)
                            <div @click="selectedName = '{{ $especie->nombre }}'; selectedId = '{{ $especie->id }}'; open = false"
                                class="px-4 py-3 hover:bg-violet-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                <span class="font-medium group-hover:text-violet-700">{{ $especie->nombre }}</span>
                                <span x-show="selectedId == '{{ $especie->id }}'" class="text-violet-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full md:w-auto flex justify-end items-end">
            <div x-data="{
                search: @entangle('search'),
                dosis: @entangle('dosisF'),
                category: @entangle('categoryF')
            }" x-show="search || dosis || category" x-transition.opacity.duration.500ms
                class="w-full md:w-auto" style="display: none;">
                <button wire:click="limpiarFiltros"
                    class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition text-center whitespace-nowrap border border-gray-300">
                    Limpiar
                </button>
            </div>
        </div>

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
