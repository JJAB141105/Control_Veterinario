<x-dashadmin title="Editar Vacuna">
    <div class="flex justify-center p-4 ">

        <div
            class="w-full max-w-3xl bg-white rounded-xl shadow-xl shadow-violet-100 border-4 border-violet-100 p-6 md:p-8 hover:border-violet-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <span class="text-violet-700 text-2xl font-bold">Editar Vacuna</span>
                <div class="mt-2">
                    <x-mensaje-instruc mensaje="Pueden agregar mas categorias en Configuraciones" color="violet" />
                </div>
            </div>

            <form action="{{ route('updateVacuna', $vacuna->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    <div class="col-span-1 md:col-span-2">
                        <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre de la
                            vacuna</label>
                        <input type="text" name="nombre" id="nombre" placeholder="Ej. Rabia, Parvovirus..."
                            value="{{ $vacuna->nombre }}" required
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('nombre') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 @enderror"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                        @error('nombre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
                        <div x-data="{
                            open: false,
                            selectedId: '{{ $vacuna->category_id ?? '' }}',
                            selectedName: '{{ $species->firstWhere('id', $vacuna->category_id)?->nombre ?? 'Selecciona una opción' }}'
                        }" class="relative" @click.outside="open = false">
                            <input type="hidden" name="category" x-model="selectedId">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                                @error('category') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 hover:border-violet-300 @enderror">
                                <span x-text="selectedId ? selectedName : 'Selecciona una opción'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-700': selectedId }"></span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5"
                                style="display: none;">
                                <div class="py-1">
                                    @foreach ($species as $opcion)
                                        <div @click="selectedId = '{{ $opcion->id }}'; selectedName = '{{ $opcion->nombre }}'; open = false"
                                            class="px-4 py-3 hover:bg-violet-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span
                                                class="font-medium group-hover:text-violet-700">{{ $opcion->nombre }}</span>
                                            <span x-show="selectedId == '{{ $opcion->id }}'" class="text-violet-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dosis" class="block text-sm font-semibold text-gray-700 mb-2">Dosis
                            Disponibles</label>
                        <input type="number" name="dosis" id="dosis" placeholder="Ej. 1"
                            value="{{ $vacuna->dosis }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('dosis') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 @enderror">
                        @error('dosis')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                            Vencimiento</label>
                        <input type="date" name="fecha" id="fecha" placeholder="Fecha de Vencimiento"
                            value="{{ $vacuna->fecha }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('fecha') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 @enderror">
                        <p id="fecha-error" class="text-red-500 text-xs mt-1 hidden"></p>
                        @error('fecha')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('vacuna') }}" type="slate">
                        Regresar
                    </x-btn-simple>

                    <x-btn-simple type="violet">
                        Actualizar Vacuna
                    </x-btn-simple>
                </div>

            </form>
        </div>
    </div>
    
    <script>
        (function() {
            const input = document.getElementById('fecha');
            const errorSpan = document.getElementById('fecha-error');

            if (!input || !errorSpan) return;

            input.addEventListener('input', (e) => {
                const today = new Date().toISOString().split('T')[0];
                const selectedDate = e.target.value;

                if (selectedDate && selectedDate <= today) {
                    errorSpan.textContent = 'Fecha minima: 2 dias posteriores a hoy';
                    errorSpan.classList.remove('hidden');
                    input.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                    input.classList.remove('border-gray-300', 'focus:border-violet-500',
                        'focus:ring-violet-200');
                    input.setCustomValidity('Fecha inválida');
                } else {
                    errorSpan.classList.add('hidden');
                    errorSpan.textContent = '';
                    input.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                    input.classList.add('border-gray-300', 'focus:border-violet-500', 'focus:ring-violet-200');
                    input.setCustomValidity('');
                }
            });
        })();
    </script>
</x-dashadmin>
