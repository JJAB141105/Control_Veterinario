<x-dashadmin title="Editar Cita">
    <div class="flex justify-center p-4 md:p-8">

        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl shadow-teal-100 border-4 border-teal-100 p-6 md:p-8 hover:border-teal-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Editar Cita de {{ $cita->owner->nombre }}
                    {{ $cita->owner->apellido }}</h1>
                <p class="text-sm text-gray-500 mt-1">Actualiza la información de la consulta programada.</p>
            </div>

            <form action="{{ route('updateCita', $cita->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <x-lable-text label="Nombre Dueño" for="nombre_owner" id="nombre_owner"
                            value="{{ $cita->owner->nombre . ' ' . $cita->owner->apellido }}" readonly class="teal" />
                    </div>

                    <div>
                        <label for="id_pet" class="block text-sm font-semibold text-gray-700 mb-2">Mascota</label>
                        <div class="relative">
                            <select name="id_pet" id="id_pet" required
                                class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-teal-600 focus:ring-2 focus:ring-teal-200 outline-none transition-all bg-white"
                                oninvalid="this.setCustomValidity('Debe seleccionar la mascota')"
                                oninput="this.setCustomValidity('')">
                                <option value="{{ $cita->id_pet }}" selected>{{ $cita->pet->nombre }}</option>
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
                        <label for="id_veterinary"
                            class="block text-sm font-semibold text-gray-700 mb-2">Veterinario</label>
                        <div class="relative">
                            <select name="id_veterinary" id="id_veterinary" required
                                class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-teal-600 focus:ring-2 focus:ring-teal-200 outline-none transition-all bg-white"
                                oninvalid="this.setCustomValidity('Debe seleccionar el veterinario')"
                                oninput="this.setCustomValidity('')">

                                @foreach ($veterinarios as $vet)
                                    <option value="{{ $vet->id }}"
                                        {{ $cita->id_veterinary == $vet->id ? 'selected' : '' }}>
                                        {{ $vet->nombre }} {{ $vet->apellido }}
                                    </option>
                                @endforeach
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
                        <x-lable-text label="Fecha" for="fecha" name="fecha" type="date" id="fecha"
                            value="{{ $cita->fecha }}" required class="teal" min="{{ date('Y-m-d') }}" />
                    </div>

                    <div class="grid grid-cols-2 gap-4" x-data="{ entrada: '{{ $cita->hora_entrada }}' }">
                        <div>
                            <label for="hora_entrada"
                                class="block text-sm font-semibold text-gray-700 mb-2">Entrada</label>
                            <div class="relative">
                                <select name="hora_entrada" id="hora_entrada" required x-model="entrada"
                                    class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-teal-600 focus:ring-2 focus:ring-teal-200 outline-none transition-all bg-white">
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
                                    class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-teal-600 focus:ring-2 focus:ring-teal-200 outline-none transition-all bg-white">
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
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all">{{ $cita->motivo }}</textarea>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado de la
                            Cita</label>
                        <div class="relative">
                            <select name="estado" id="estado" required onchange="actualizarColor(this)"
                                class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 outline-none transition-all bg-white font-bold focus:ring-2 focus:ring-rose-200 focus:border-rose-600">

                                <option value="Pendiente" class="text-orange-500 font-bold"
                                    {{ $cita->estado == 'Pendiente' ? 'selected' : '' }}>
                                    Pendiente
                                </option>

                                <option value="Atendida" class="text-emerald-600 font-bold"
                                    {{ $cita->estado == 'Atendida' ? 'selected' : '' }}>
                                    Atendida
                                </option>

                                <option value="Cancelada" class="text-red-600 font-bold"
                                    {{ $cita->estado == 'Cancelada' ? 'selected' : '' }}>
                                    Cancelada
                                </option>
                            </select>


                            <x-mensaje-instruc color="teal"
                                mensaje="El estado de la cita debe ser asignado por el veterinario." />
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="recipe_medico" class="block text-sm font-semibold text-gray-700 mb-2">Actualizar
                            Récipe Médico (Opcional)</label>
                        <input type="file" name="recipe_medico" id="recipe_medico"
                            class="block w-full text-sm text-slate-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-semibold
                                file:bg-teal-50 file:text-teal-700
                                hover:file:bg-teal-100
                                cursor-pointer border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600" />
                        @if ($cita->recipe_medico)
                            <p class="text-xs text-teal-600 mt-2">Archivo actual:
                                {{ basename($cita->recipe_medico) }}</p>
                        @endif
                    </div>

                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('citas.citasmore', $cita->id) }}"
                        type="slate">Regresar</x-btn-simple>
                    <x-btn-simple type="teal">Actualizar Cita</x-btn-simple>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('hora_entrada').addEventListener('change', function() {
            var entrada = this.value;
            document.getElementById('hora_salida').min = entrada;
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            var entrada = document.getElementById('hora_entrada').value;
            var salida = document.getElementById('hora_salida').value;
            if (salida <= entrada) {
                alert('La hora de salida debe ser mayor que la hora de entrada');
                e.preventDefault();
            }
        });

        document.getElementById('fecha').addEventListener('change', function() {
            var selectedDate = new Date(this.value);
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            if (selectedDate < today) {
                alert('La fecha no puede ser en el pasado');
                this.value = '';
            }
        });



        function actualizarColor(selectElement) {
            var valor = selectElement.value;
            selectElement.classList.remove('text-orange-500', 'text-emerald-600', 'text-red-600', 'text-gray-700',
                'border-orange-500', 'border-emerald-600', 'border-red-600');
            if (valor === 'Pendiente') {
                selectElement.classList.add('text-orange-500');
            } else if (valor === 'Atendida') {
                selectElement.classList.add('text-emerald-600');
            } else if (valor === 'Cancelada') {
                selectElement.classList.add('text-red-600');
            } else {
                selectElement.classList.add('text-gray-700');
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            var select = document.getElementById('estado');
            if (select) {
                actualizarColor(select);
            }
        });
    </script>
</x-dashadmin>
