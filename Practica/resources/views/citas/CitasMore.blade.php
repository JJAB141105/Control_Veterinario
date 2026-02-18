<x-dashadmin title="Editar Cita">
    <div class="flex justify-center p-4 md:p-8">

        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl shadow-teal-100 border-4 border-teal-100 p-6 md:p-8 hover:border-teal-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Cita agendada por {{ $cita->owner->nombre }}
                    {{ $cita->owner->apellido }}</h1>
                <p class="text-sm text-gray-500 mt-1">Información de la consulta programada.</p>

                <div class="flex items-center gap-2 mt-2">
                    <span class="text-sm font-semibold text-gray-500">Estado Actual:</span>
                    @php
                        $color =
                            $cita->estado == 'Cancelada' ? 'red' : ($cita->estado == 'Atendida' ? 'green' : 'yellow');
                    @endphp
                    <span
                        class="bg-{{ $color }}-100 text-{{ $color }}-700 py-1 px-3 rounded-full text-xs font-bold border border-{{ $color }}-200">
                        {{ $cita->estado }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Cita Referencia</label>
                    <div class="text-gray-700 font-medium flex flex-col md:flex-row gap-2 ">
                        Mascota: <span class="text-teal-600">{{ $cita->pet->nombre }}</span> <span
                            class="hidden md:block text-gray-400"> | </span>
                        Dueño: <span class="text-teal-600">{{ $cita->owner->nombre }}
                            {{ $cita->owner->apellido }}</span>
                        <span class="hidden md:block text-gray-400"> | </span>
                        Veterinario: <span class="text-teal-600">{{ $cita->veterinary->nombre }}
                            {{ $cita->veterinary->apellido }}</span>
                    </div>
                </div>

                <div>
                    <x-lable-text label="Fecha" for="fecha" name="fecha" type="date" id="fecha"
                        value="{{ $cita->fecha }}" readonly class="teal" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-lable-text label="Entrada" for="hora_entrada" name="hora_entrada" type="time"
                            id="hora_entrada" value="{{ $cita->hora_entrada }}" readonly class="teal" />
                    </div>
                    <div>
                        <x-lable-text label="Salida" for="hora_salida" name="hora_salida" type="time"
                            id="hora_salida" value="{{ $cita->hora_salida }}" readonly class="teal" />
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Motivo de la Cita" for="motivo" name="motivo" id="motivo"
                        value="{{ $cita->motivo }}" readonly class="teal" />
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Récipe Médico</label>

                    @if ($cita->recipe_medico)
                        <div class="flex flex-col">
                            <p class="text-xs text-gray-500 mb-1">
                                Archivo: {{ basename($cita->recipe_medico) }}
                            </p>

                            <a href="{{ asset('storage/' . $cita->recipe_medico) }}"
                                download="{{ basename($cita->recipe_medico) }}" target="_blank"
                                class="inline-flex items-center gap-2 text-teal-600 font-bold hover:underline">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3 3m0 0l-3-3m3 3V8" />
                                </svg>
                                Descargar Récipe
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500 mt-2">No hay archivo adjunto</p>
                    @endif
                </div>

                <div class="col-span-1 md:col-span-2">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tratamientos</label>
                    @if ($tratamientos->isEmpty())
                        <div
                            class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                            <x-mensaje-defoult type="red" title="No se a asignado"
                                mensaje="a esta cita">Tratamientos</x-mensaje-defoult>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-teal-100 shadow-sm w-auto">
                            <table class="w-full text-center border-collapse">
                                <thead class="bg-teal-600 text-white">
                                    <tr>
                                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Veterinario</th>
                                        <th
                                            class="py-4 px-4 font-semibold whitespace-nowrap text-sm hidden md:table-cell">
                                            Fecha</th>
                                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Estado</th>
                                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Vacuna</th>
                                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-teal-50 bg-white">
                                    @foreach ($tratamientos as $item)
                                        <tr class="hover:bg-teal-50 transition-colors">

                                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm">
                                                <span class="hidden md:inline">{{ $item->cita->veterinary->nombre }}
                                                    {{ $item->cita->veterinary->apellido }}</span>
                                                <span class="md:hidden">{{ $item->cita->veterinary->nombre }}</span>
                                            </td>

                                            <td
                                                class="py-3 px-4 text-gray-700 whitespace-nowrap text-xs hidden md:table-cell">
                                                <span
                                                    class="bg-teal-100 px-2 py-1 rounded text-gray-600 border border-gray-200">
                                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-4">
                                                @if ($item->estado == 'Finalizado')
                                                    <span
                                                        class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">Finalizado</span>
                                                @else
                                                    <span
                                                        class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">En_Proceso</span>
                                                @endif
                                            </td>


                                            <td class="py-4 px-4 text-gray-600 text-sm hidden md:table-cell">
                                                @if ($item->vacuna_id)
                                                    Si
                                                @else
                                                    No
                                                @endif
                                            </td>

                                            <td class="py-3 px-4">
                                                <div
                                                    class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                                    <x-btn-edti-delt :view-route="route('admin.tratamientos.more', $item->id)" />
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>


            </div>

            <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                <x-btn-simple href="{{ route('citas') }}" type="slate">Regresar</x-btn-simple>
                @if ($cita->estado != 'Cancelada' && $cita->estado != 'Atendida')
                    <x-btn-simple href="{{ route('citas.editCita', $cita->id) }}" type="teal">Editar
                        Cita</x-btn-simple>
                @endif
            </div>


        </div>
    </div>


</x-dashadmin>
