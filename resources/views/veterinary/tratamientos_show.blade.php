<x-dashadmin title="Tratamientos">
    <div class="flex justify-center p-4 md:p-8">
        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl shadow-red-100 border-4 border-red-100 p-6 md:p-8 hover:border-red-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Tratamiento Médico</h1>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-sm font-semibold text-gray-500 uppercase">Estado Actual:</span>
                    @php
                        $color =
                            $tratamiento->estado == 'Finalizado'
                                ? 'green'
                                : ($tratamiento->estado == 'En proceso'
                                    ? 'orange'
                                    : 'blue');
                    @endphp
                    <span
                        class="bg-{{ $color }}-100 text-{{ $color }}-700 py-1 px-3 rounded-full text-xs font-bold border border-{{ $color }}-200">
                        {{ $tratamiento->estado }}
                    </span>
                </div>
            </div>



            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Cita Referencia</label>
                    <p class="text-gray-700 font-medium">
                        Mascota: <span class="text-red-600">{{ $tratamiento->cita->pet->nombre }}</span>
                        | Dueño: {{ $tratamiento->cita->owner->nombre }} {{ $tratamiento->cita->owner->apellido }}
                    </p>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Diagnóstico / Enfermedad" for="enfermedad" id="enfermedad" class="red"
                        name="enfermedad" value="{{ old('enfermedad', $tratamiento->enfermedad) }}" readonly />
                </div>

                <div>
                    <x-lable-text label="Fecha de Inicio" for="fecha_inicio" id="fecha_inicio" class="red"
                        type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $tratamiento->fecha_inicio) }}"
                        readonly />
                </div>

                <div>
                    <x-lable-text label="Fecha de Finalización" for="fecha_fin" id="fecha_fin" class="red"
                        type="date" name="fecha_fin" value="{{ old('fecha_fin', $tratamiento->fecha_fin) }}"
                        readonly />
                </div>


                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <x-lable-text label="Estado" for="estado" id="estado" class="red" name="estado"
                            value="{{ old('estado', $tratamiento->estado) }}" readonly />
                    </div>

                    <div>

                        @if ($tratamiento->vacuna_id)
                            <x-lable-text label="Vacuna Aplicada" for="vacuna_id" id="vacuna_id" class="red"
                                name="vacuna_id" value="{{ old('vacuna_id', $tratamiento->vacuna->nombre) }}"
                                readonly />
                        @else
                            <x-lable-text label="Vacuna Aplicada" for="vacuna_id" id="vacuna_id" class="red"
                                name="vacuna_id" value="{{ old('vacuna_id', 'Ninguna') }}" readonly />
                        @endif
                    </div>

                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Descripción del Tratamiento" for="descripcion" id="descripcion" class="red"
                        name="descripcion" value="{{ old('descripcion', $tratamiento->descripcion) }}" readonly />
                </div>
            </div>

            <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                <x-btn-simple href="{{ route('veterinary.tratamientos') }}" type="slate">
                    Regresar
                </x-btn-simple>
            </div>
        </div>
    </div>
</x-dashadmin>
