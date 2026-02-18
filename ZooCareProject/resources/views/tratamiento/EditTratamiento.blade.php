<x-dashadmin title="Editar Tratamiento">
    <div class="flex justify-center p-4 md:p-8">
        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl shadow-red-100 border-4 border-red-100 p-6 md:p-8 hover:border-red-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Editar Tratamiento Médico</h1>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-sm font-semibold text-gray-500 uppercase">Estado Actual:</span>
                    @php
                        $color =
                            $tratamiento->estado == 'Finalizado'
                                ? 'red'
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

            <form action="{{ route('admin.tratamientos.update', $tratamiento->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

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
                            name="enfermedad" value="{{ old('enfermedad', $tratamiento->enfermedad) }}" required />
                    </div>

                    <div>
                        <x-lable-text label="Fecha de Inicio" for="fecha_inicio" id="fecha_inicio" class="red"
                            type="date" name="fecha_inicio"
                            value="{{ old('fecha_inicio', $tratamiento->fecha_inicio) }}" required
                            min="{{ $tratamiento->fecha_inicio < date('Y-m-d') ? $tratamiento->fecha_inicio : date('Y-m-d') }}" />
                    </div>

                    <div>
                        <x-lable-text label="Fecha de Finalización" for="fecha_fin" id="fecha_fin" class="red"
                            type="date" name="fecha_fin" value="{{ old('fecha_fin', $tratamiento->fecha_fin) }}"
                            required />
                    </div>


                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
                                Actualizar Estado
                            </label>
                            <select name="estado" id="estado"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all bg-white">
                                <option value="En proceso"
                                    {{ $tratamiento->estado == 'En proceso' ? 'selected' : '' }}>
                                    En proceso
                                </option>
                                <option value="Finalizado"
                                    {{ $tratamiento->estado == 'Finalizado' ? 'selected' : '' }}>
                                    Finalizado
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="vacuna_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Vacuna Aplicada
                            </label>
                            <select name="vacuna_id" id="vacuna_id"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all bg-white">
                                <option selected value="">Ninguna</option>
                                @foreach ($vacunas as $vacuna)
                                    @if ($vacuna->dosis > 0)
                                        <option value="{{ $vacuna->id }}"
                                            {{ $tratamiento->vacuna_id == $vacuna->id ? 'selected' : '' }}>
                                            {{ $vacuna->nombre }} - {{ $vacuna->category->nombre }} | Cantidad
                                            disponible
                                            {{ $vacuna->dosis }}

                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción del
                            Tratamiento</label>
                        <textarea name="descripcion" id="descripcion" rows="4" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all">{{ old('descripcion', $tratamiento->descripcion) }}</textarea>
                    </div>
                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('admin.tratamientos') }}" type="slate">
                        Regresar
                    </x-btn-simple>
                    <x-btn-simple type="red">
                        Actualizar Registro
                    </x-btn-simple>
                </div>
            </form>
        </div>
    </div>
</x-dashadmin>

<script>
    (function() {
        const input = document.getElementById('descripcion');
        const input2 = document.getElementById('enfermedad');
        const fechaInicio = document.getElementById('fecha_inicio');
        const fechaFin = document.getElementById('fecha_fin');

        const sanitize = (value) => value.replace(/[^\p{L} \-']/gu, '');

        if (input) {
            input.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }

        if (input2) {
            input2.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }

        if (fechaInicio && fechaFin) {
            // Set initial min for fecha_fin
            if (fechaInicio.value) {
                fechaFin.min = fechaInicio.value;
            }

            fechaInicio.addEventListener('change', function() {
                fechaFin.min = this.value;
                if (fechaFin.value && fechaFin.value < this.value) {
                    fechaFin.value = this.value;
                }
            });
        }
    })();
</script>
