<x-dashadmin title="Registrar Tratamiento">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-1 space-y-4">
            <div
                class="bg-white rounded-xl shadow-xl border-4 border-red-100 hover:border-red-300 transition-colors ease-in-out p-6">
                <h3 class="text-red-600 font-bold flex items-center gap-2 mb-4">
                    <x-svg type="pet" color="red" /> Información del Paciente
                </h3>
                <div class="space-y-3 text-sm">
                    <p><span class="font-bold text-gray-700">Mascota:</span> {{ $citaSeleccionada->pet->nombre }}</p>
                    <p><span class="font-bold text-gray-700">Especie:</span>
                        {{ $citaSeleccionada->pet->especie->nombre ?? 'No definida' }}</p>
                    <p><span class="font-bold text-gray-700">Dueño:</span> {{ $citaSeleccionada->owner->nombre }}
                        {{ $citaSeleccionada->owner->apellido }}</p>
                    <div class="bg-red-50 p-3 rounded-lg border border-red-100">
                        <p class="font-bold text-red-700 mb-1">Motivo de Consulta:</p>
                        <p class="italic text-gray-600 text-xs">"{{ $citaSeleccionada->motivo }}"</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div
                class="bg-white rounded-xl shadow-xl border-4 border-red-100 ease-in-out p-6 hover:border-red-300 transition-colors">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    Registro de Tratamiento
                </h2>

                <form action="{{ route('veterinary.guardarTratamiento') }}" method="POST" class="space-y-6"
                    autocomplete="off">
                    @csrf
                    @php
                        $oldEstado = old('estado');
                        $oldEstadoName = $oldEstado ?: 'Seleccione el estado...';

                        $oldVacunaId = old('vacuna_id');
                        $oldVacunaName = 'Seleccione la vacuna...';
                        if ($oldVacunaId === 'no_apply') {
                            $oldVacunaName = 'Ninguna';
                        } elseif ($oldVacunaId) {
                            $v = $vacunas->firstWhere('id', $oldVacunaId);
                            if ($v) {
                                $oldVacunaName = $v->nombre . ' - ' . $v->category->nombre;
                            }
                        }
                    @endphp
                    <input type="hidden" name="id_cita" value="{{ $citaSeleccionada->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="enfermedad" class="block text-sm font-semibold text-gray-700 mb-2">Diagnóstico
                                Clínico</label>
                            <input type="text" name="enfermedad" id="enfermedad"
                                placeholder="Ej. Infección respiratoria aguda" value="{{ old('enfermedad') }}"
                                oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '')"
                                class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                                            @error('enfermedad') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                            @error('enfermedad')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="fecha_inicio" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                                Inicio</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio"
                                value="{{ old('fecha_inicio', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                                onchange="document.getElementById('fecha_fin').min = this.value;"
                                class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                                            @error('fecha_inicio') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                            @error('fecha_inicio')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="fecha_fin" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                                Finalización</label>
                            <input type="date" name="fecha_fin" id="fecha_fin" value="{{ old('fecha_fin') }}"
                                min="{{ date('Y-m-d') }}"
                                class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                                            @error('fecha_fin') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                            @error('fecha_fin')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Estado del Paciente</label>
                            <div x-data="{ open: false, selectedId: '{{ $oldEstado }}', selectedName: '{{ $oldEstadoName }}' }" class="relative" @click.outside="open = false">
                                <input type="hidden" name="estado" x-model="selectedId">
                                <button type="button" @click="open = !open"
                                    class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                                                @error('estado') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                                    <span x-text="selectedName"
                                        :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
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
                                    class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5">
                                    <div class="py-1">
                                        <div @click="selectedId = 'En proceso'; selectedName = 'En proceso'; open = false"
                                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span class="font-medium group-hover:text-red-700">En proceso</span>
                                            <span x-show="selectedId == 'En proceso'" class="text-red-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div @click="selectedId = 'Recuperado'; selectedName = 'Recuperado (Alta)'; open = false"
                                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span class="font-medium group-hover:text-red-700">Recuperado (Alta)</span>
                                            <span x-show="selectedId == 'Recuperado'" class="text-red-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('estado')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Vacuna Aplicada
                                (Opcional)</label>
                            <div x-data="{ open: false, selectedId: '{{ $oldVacunaId }}', selectedName: '{{ $oldVacunaName }}' }" class="relative" @click.outside="open = false">
                                <input type="hidden" name="vacuna_id" x-model="selectedId">
                                <button type="button" @click="open = !open"
                                    class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                                                @error('vacuna_id') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                                    <span x-text="selectedName"
                                        :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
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
                                    class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5">
                                    <div class="py-1">
                                        <div @click="selectedId = 'no_apply'; selectedName = 'Ninguna'; open = false"
                                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span class="font-medium group-hover:text-red-700">Ninguna</span>
                                            <span x-show="selectedId == 'no_apply'" class="text-red-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                        @foreach ($vacunas as $vacuna)
                                            <div @click="selectedId = '{{ $vacuna->id }}'; selectedName = '{{ $vacuna->nombre }} ({{ $vacuna->category->nombre }})'; open = false"
                                                class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                                <span class="font-medium group-hover:text-red-700">
                                                    {{ $vacuna->nombre }} ({{ $vacuna->category->nombre }})
                                                </span>
                                                <span x-show="selectedId == '{{ $vacuna->id }}'"
                                                    class="text-red-600">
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
                            @error('vacuna_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción y
                                Receta</label>
                            <textarea name="descripcion" id="descripcion" rows="4"
                                placeholder="Detalle el tratamiento, dosis y frecuencia de medicamentos..."
                                oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '')"
                                class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                                            @error('descripcion') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('veterinary.citas') }}"
                            class="px-6 py-2 border-2 border-gray-300 rounded-lg font-bold text-gray-600 hover:bg-gray-50 transition">Cancelar</a>
                        <x-btn-simple type="red">Finalizar Consulta</x-btn-simple>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dashadmin>
