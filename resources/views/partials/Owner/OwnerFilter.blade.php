<div
    class="w-full flex flex-col md:flex-row gap-4 justify-between items-end bg-white p-4 rounded-xl shadow-sm shadow-emerald-100">

    <div class="w-full">
        <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
            Buscar Dueño
        </label>
        <div class="relative">
            <input type="text" id="search" placeholder="Nombre del dueño..."
                class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all"
                wire:model.live.debounce.300ms="search" autocomplete="off"> 
        <script>
            (function(){
                const script = document.currentScript;
                const root = script ? script.parentElement : document;
                const input = root.querySelector('input[id="search"]');
                if (!input) return;

                // Permitimos letras latinas (incluye acentos), números, espacios, guion y apóstrofe
                const sanitize = (value) => value.replace(/[^A-Za-z0-9\u00C0-\u024F \-']/g, '');

                input.addEventListener('input', (e) => {
                    const sanitized = sanitize(e.target.value);
                    if (sanitized !== e.target.value) {
                        e.target.value = sanitized;
                    }
                });
            })();
        </script>
        </div>
    </div>

    @if ($search)
        <div class="w-full md:w-auto">
            <button wire:click="limpiarFiltros" type="button"
                class="w-full md:w-auto bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition border border-transparent">
                Limpiar
            </button>
        </div>
    @endif

</div>
