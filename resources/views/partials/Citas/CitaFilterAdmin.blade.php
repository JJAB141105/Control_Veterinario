@php
    $search = $search ?? '';
    $estado = $estado ?? '';
@endphp

<div
    class="w-full flex flex-col md:flex-row gap-4 justify-between items-end bg-white p-4 rounded-xl shadow-sm shadow-indigo-100">

    <div class="w-full md:w-1/3">
        <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
            Buscar Cita
        </label>
        <div class="relative">
            <input type="text" id="search" placeholder="Nombre del dueño o mascota..."
                class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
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
        
    </div>
    <div class="w-full md:w-1/3">
        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
            Estado de la cita
        </label>
        <div>
            <select id="estado" placeholder="Nombre del dueño o mascota..."
                class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                wire:model.live.debounce.300ms="estado" autocomplete="off">
                <option value="">Seleccione un estado</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Atendida">Atendida</option>
                <option value="Cancelada">Cancelada</option>
            </select>
        </div>
    </div>
    <div class="w-full md:w-1/3">
        <label for="otrosfiltros" class="block text-sm font-semibold text-gray-700 mb-2">
            Otros filtros
        </label>
        <div>
            <select id="otrosfiltros" placeholder="Nombre del dueño o mascota..."
                class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                wire:model.live.debounce.300ms="otrosfiltros" autocomplete="off">
                <option value="">Seleccione un estado</option>
                <option value="Marecientes">Mas recientes</option>
                <option value="Merecientes">Menos recientes</option>
                <option value="Crecetas">Con recetas</option>
                <option value="Srecetas">Sin recetas</option>
            </select>
        </div>
    </div>

    @if ($search || $estado || $otrosfiltros)
        <div class="w-full md:w-auto">
            <button wire:click="limpiarFiltros" type="button"
                class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition border border-transparent">
                Limpiar
            </button>
        </div>
    @endif

</div>
