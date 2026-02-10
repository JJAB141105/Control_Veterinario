@php
    use App\Models\species;
    $species = species::all();
@endphp

<div class="mb-6 bg-white p-4 rounded-xl shadow-sm shadow-violet-100">

    <h3 class="text-lg font-bold text-gray-700 mb-3">Filtros</h3>

    <div class="flex flex-col md:flex-row gap-4 items-end">

        <div class="w-full md:w-1/3">
            <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Buscar Vacuna</label>
            <input type="text" placeholder="Nombre de la vacuna..." id="search"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                wire:model.live.debounce.300ms="search" autocomplete="off">
        </div>
        <script>
            (function(){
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

        <div class="w-full md:w-1/3">
            <label for="dosisF" class="block text-sm font-semibold text-gray-700 mb-2">Dosis</label>
            <input type="number" id="dosisF" placeholder="123"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                wire:model.live.debounce.300ms="dosisF" autocomplete="off"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                         if(this.value > 200) this.value = 200;">
        </div>

        <div class="w-full md:w-1/3">
            <label for="categoryF" class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
            <select wire:model.live.debounce.300ms="categoryF" id="categoryF"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all">
                <option value="">Seleccionar categoría</option>
                @foreach ($species as $especie)
                    <option value="{{ $especie->id }}">{{ $especie->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="w-full md:w-auto flex">
            @if ($search || $categoryF || $dosisF)
                <button wire:click="limpiarFiltros"
                    class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition text-center whitespace-nowrap">
                    Limpiar
                </button>
            @endif
        </div>

    </div>
</div>
