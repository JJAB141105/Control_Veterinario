<x-dashowner>
    <div class="flex justify-center p-4 md:p-8">

        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Editar Cita</h1>
                <div class="col-span-1 md:col-span-2 flex items-center gap-2">
                    <span class="block text-lg font-semibold text-gray-500">Estado</span>
                    @if ($cita->estado == 'Pendiente')
                        <span
                            class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-sm font-bold border border-orange-200">
                            Pendiente
                        </span>
                    @elseif ($cita->estado == 'Atendida')
                        <span
                            class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-sm font-bold border border-emerald-200">
                            Atendida
                        </span>
                    @elseif ($cita->estado == 'Cancelada')
                        <span
                            class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-sm font-bold border border-red-200">
                            Cancelada
                        </span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mt-1">Actualiza la información de la consulta programada.</p>
            </div>

            <form action="{{ route('updateCitaOwner', $cita->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label for="id_pet" class="block text-sm font-semibold text-gray-700 mb-2">Mascota</label>
                        <div x-data="{
                            open: false,
                            selectedId: '{{ $cita->id_pet }}',
                            selectedName: '{{ $mascotas->firstWhere('id', $cita->id_pet)?->nombre ?? 'Selecciona una mascota' }}'
                        }" class="relative" @click.outside="open = false">
                            <input type="hidden" name="id_pet" x-model="selectedId">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                                @error('id_pet') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 hover:border-emerald-300 @enderror">
                                <span x-text="selectedId ? selectedName : 'Selecciona una mascota'"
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
                                    @foreach ($mascotas as $mascota)
                                        <div @click="selectedId = '{{ $mascota->id }}'; selectedName = '{{ $mascota->nombre }}'; open = false"
                                            class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span
                                                class="font-medium group-hover:text-emerald-700">{{ $mascota->nombre }}</span>
                                            <span x-show="selectedId == '{{ $mascota->id }}'" class="text-emerald-600">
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
                    </div>

                    <div>
                        <label for="id_veterinary"
                            class="block text-sm font-semibold text-gray-700 mb-2">Veterinario</label>
                        <div x-data="{
                            open: false,
                            selectedId: '{{ $cita->id_veterinary }}',
                            selectedName: '{{ $veterinarios->firstWhere('id', $cita->id_veterinary) ? $veterinarios->firstWhere('id', $cita->id_veterinary)->nombre . ' ' . $veterinarios->firstWhere('id', $cita->id_veterinary)->apellido . ' | ' . $veterinarios->firstWhere('id', $cita->id_veterinary)->specialty->name : 'Selecciona un veterinario' }}'
                        }" class="relative" @click.outside="open = false">
                            <input type="hidden" name="id_veterinary" x-model="selectedId">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                                @error('id_veterinary') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 hover:border-emerald-300 @enderror">
                                <span x-text="selectedId ? selectedName : 'Selecciona un veterinario'"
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
                                    @foreach ($veterinarios as $veterinario)
                                        <div @click="selectedId = '{{ $veterinario->id }}'; selectedName = '{{ $veterinario->nombre . ' ' . $veterinario->apellido . ' | ' . $veterinario->specialty->name }}'; open = false"
                                            class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span class="font-medium group-hover:text-emerald-700">
                                                {{ $veterinario->nombre . ' ' . $veterinario->apellido . ' | ' . $veterinario->specialty->name }}
                                            </span>
                                            <span x-show="selectedId == '{{ $veterinario->id }}'"
                                                class="text-emerald-600">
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
                    </div>

                    <div>
                        <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha</label>
                        <input type="date" name="fecha" id="fecha" value="{{ $cita->fecha }}" required
                            min="{{ date('Y-m-d') }}" onclick="this.showPicker()"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
                    </div>

                    <div class="grid grid-cols-2 gap-4" x-data="{ entrada: '{{ $cita->hora_entrada }}' }">
                        <div>
                            <label for="hora_entrada"
                                class="block text-sm font-semibold text-gray-700 mb-2">Entrada</label>
                            <div class="relative">
                                <select name="hora_entrada" id="hora_entrada" required x-model="entrada"
                                    class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer bg-white">
                                    <option value="" disabled>Selecciona una hora...</option>
                                    @php
                                        $start = strtotime('06:00');
                                        $end = strtotime('18:00');
                                        $step = 1800;
                                    @endphp
                                    @for ($i = $start; $i <= $end; $i += $step)
                                        <option value="{{ date('H:i:s', $i) }}">
                                            {{ date('h:i A', $i) }}
                                        </option>
                                    @endfor
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="hora_salida"
                                class="block text-sm font-semibold text-gray-700 mb-2">Salida</label>
                            <div class="relative">
                                <select name="hora_salida" id="hora_salida" required
                                    class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer bg-white">
                                    <option value="" disabled>Selecciona una hora...</option>
                                    @for ($i = $start; $i <= $end; $i += $step)
                                        <option value="{{ date('H:i:s', $i) }}"
                                            x-bind:disabled="'{{ date('H:i:s', $i) }}' <= entrada"
                                            {{ $cita->hora_salida == date('H:i:s', $i) ? 'selected' : '' }}>
                                            {{ date('h:i A', $i) }}
                                        </option>
                                    @endfor
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="motivo" class="block text-sm font-semibold text-gray-700 mb-2">Motivo de
                            Consulta</label>
                        <textarea name="motivo" id="motivo" rows="3" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all resize-none"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">{{ $cita->motivo }}</textarea>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="recipe_medico" class="block text-sm font-semibold text-gray-700 mb-2">Actualizar
                            Récipe Médico (Opcional)</label>
                        <input type="file" name="recipe_medico" id="recipe_medico"
                            class="block w-full text-sm text-slate-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-semibold
                                file:bg-emerald-50 file:text-emerald-700
                                hover:file:bg-emerald-100
                                cursor-pointer border border-gray-300 rounded-lg focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
                        @if ($cita->recipe_medico)
                            <p class="text-xs text-emerald-500 mt-2">Archivo actual:
                                {{ basename($cita->recipe_medico) }}</p>
                        @endif
                    </div>

                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ url()->previous() }}" type="slate"> Regresar </x-btn-simple>

                    <x-btn-simple type="emerald" class="{{ $cita->estado != 'Pendiente' ? 'hidden' : '' }}">
                        Actualizar
                        Cita </x-btn-simple>
                </div>

            </form>
        </div>
    </div>

</x-dashowner>
