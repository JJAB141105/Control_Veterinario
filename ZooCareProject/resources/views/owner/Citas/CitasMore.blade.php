<x-dashowner>
    <section class="flex flex-col items-center justify-center p-4 md:p-8 w-full">
        <div class="w-full max-w-4xl bg-white rounded-xl shadow-lg border border-gray-100 p-6 md:p-8">

            <div
                class="mb-8 border-b border-gray-100 pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Datos de la Cita</h2>
                    <p class="text-sm text-gray-500 mt-1">Información detallada de la consulta.</p>
                </div>

                <div class="flex items-center gap-2">
                    <p class="text-sm text-gray-500 mt-1">Estado de la cita :</p>
                    @if ($cita->estado == 'Pendiente')
                        <span
                            class="bg-orange-100 text-orange-700 p-2 rounded-full text-sm font-bold border border-orange-200">
                            Pendiente
                        </span>
                    @elseif ($cita->estado == 'Atendida')
                        <span
                            class="bg-emerald-100 text-emerald-700 p-2 rounded-full text-sm font-bold border border-emerald-200">
                            Atendida
                        </span>
                    @elseif ($cita->estado == 'Cancelada')
                        <span class="bg-red-100 text-red-700 p-2 rounded-full text-sm font-bold border border-red-200">
                            Cancelada
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="col-span-1">
                    <x-lable-text label="Mascota" for="mascota" type="text" name="mascota" id="mascota"
                        class="emerald w-full" value="{{ $cita->pet->nombre }}" class="emerald" readonly />
                </div>

                <div class="col-span-1">
                    <x-lable-text label="Veterinario" for="veterinario" type="text" name="veterinario"
                        id="veterinario" class="emerald w-full" value="{{ $cita->veterinary->nombre }}" class="emerald"
                        readonly />
                </div>

                <div class="col-span-1">
                    <x-lable-text label="Fecha" for="fecha" type="text" name="fecha" id="fecha"
                        class="emerald w-full" value="{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}"
                        class="emerald" readonly />
                </div>

                <div class="col-span-1">
                    <label class="block font-medium text-sm text-gray-700 mb-1">Horario de Atención</label>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <input type="text" value="{{ $cita->hora_entrada }}" readonly
                                class="w-full border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-sm bg-gray-50 text-center">
                            <span class="text-xs text-gray-400 mt-1 block text-center">Entrada</span>
                        </div>
                        <div class="w-1/2">
                            <input type="text" value="{{ $cita->hora_salida }}" readonly
                                class="w-full border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-sm bg-gray-50 text-center">
                            <span class="text-xs text-gray-400 mt-1 block text-center">Salida</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-1">
                    <x-lable-text label="Motivo de consulta" for="motivo" type="text" name="motivo" id="motivo"
                        class="emerald w-full" value="{{ $cita->motivo }}" class="emerald" readonly />
                </div>
                <div class="col-span-1">
                    <p class="block font-medium text-sm text-gray-700 mb-1">Récipe</p>
                    @if ($cita->recipe_medico)
                        <p class="text-sm text-gray-500 mt-2">Archivo actual:
                            {{ basename($cita->recipe_medico) }}</p>
                        <a href="{{ asset('storage/' . $cita->recipe_medico) }}"
                            download="{{ basename($cita->recipe_medico) }}" target="_blank"
                            class="inline-flex items-center gap-2 text-emerald-600 font-bold hover:underline">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3 3m0 0l-3-3m3 3V8" />
                            </svg>
                            Descargar Récipe
                        </a>
                    @else
                        <x-lable-text label="" for="recipe" type="text" name="recipe" id="recipe"
                            class="emerald w-full" value="Sin prescripción registrada" class="emerald" readonly />
                    @endif
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-100 mt-8">
                <div class="w-full sm:w-auto">
                    <x-btn-simple href="{{ route('citasOwner') }}" type="slate">
                        Regresar
                    </x-btn-simple>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <x-btn-simple href="{{ route('downloadCitaPdf', $cita->id) }}" type="emerald">
                        Descargar PDF
                    </x-btn-simple>

                    @if ($cita->estado == 'Pendiente')
                        <x-btn-simple href="{{ route('editCitaOwner', $cita->id) }}" type="emerald">
                            Editar Cita
                        </x-btn-simple>
                    @endif
                </div>
            </div>

        </div>
    </section>
</x-dashowner>
