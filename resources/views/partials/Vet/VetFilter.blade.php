<div
    class="w-full flex flex-col md:flex-row gap-4 justify-between items-end bg-white p-4 rounded-xl shadow-sm shadow-sky-100">

    <div class="w-full">
        <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
            Buscar Veterinario
        </label>
        <div class="relative">
            <input type="text" id="search" placeholder="Nombre del veterinario..."
                class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all"
                wire:model.live.debounce.300ms="search" autocomplete="off">
        </div>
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

    @if ($search)
        <div class="w-full md:w-auto">
            <button wire:click="limpiarFiltros" type="button"
                class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition border border-transparent">
                Limpiar
            </button>
        </div>
    @endif

</div>
