<x-dashadmin title="Tratamientos">

    <div x-data="{ showForm: false }"
        class="w-full bg-white rounded-xl shadow-xl shadow-red-100 border-4 border-red-100 md:p-8 p-4 hover:border-red-300 transition-colors duration-300">


        <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b border--100 pb-4 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Historial de Tratamientos</h2>
                <p class="text-sm text-gray-500">Registro de diagnósticos y medicación</p>
            </div>
            <button @click="showForm = !showForm"
                class="bg-red-500 hover:bg-red-700 text-white px-6 py-2.5 rounded-xl transition-all shadow-lg font-semibold flex items-center gap-2 active:scale-95">
                <span x-text="showForm ? '✕ Cerrar' : '+ Registrar Tratamiento'"></span>
            </button>
        </div>

        <div x-show="showForm" x-collapse x-transition
            class="mb-8 md:p-6 p-2 bg-white rounded-xl md:border-4 md:border-red-100 md:shadow-inner">
            <div
                class="mb-6 border-b border-gray-100 pb-2 flex items-center gap-2 text-black-600 font-bold uppercase tracking-wider text-sm">
                <x-svg type="create" color="black" />
                Nuevo Registro Médico
            </div>

            <form action="{{ route('admin.tratamientos.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="md:col-span-2">
                        <label for="id_cita" class="block text-sm font-semibold text-gray-700 mb-2">Cita Asociada
                            (Mascota -
                            Motivo)</label>
                        <select name="id_cita" id="id_cita" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-400 focus:ring-2 focus:ring-red-100 outline-none transition-all bg-white">
                            <option value="" disabled selected>Seleccione la cita...</option>
                            @foreach ($citas as $cita)
                                @if ($cita->estado != 'Cancelada' && $cita->estado != 'Atendida')
                                    <option value="{{ $cita->id }}"> {{ $cita->pet->nombre }} - {{ $cita->motivo }}
                                        Dueño: ({{ $cita->owner->nombre }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <x-lable-text label="Diagnóstico / Enfermedad" for="enfermedad" id="enfermedad" class="red"
                            name="enfermedad" placeholder="Ej. Infección cutánea" required />
                    </div>

                    <div>
                        <x-lable-text label="Fecha de Inicio" for="fecha_inicio" id="fecha_inicio" class="red"
                            type="date" name="fecha_inicio" value="{{ date('Y-m-d') }}" required />
                    </div>

                    <div>
                        <x-lable-text label="Fecha de Finalización" for="fecha_fin" id="fecha_fin" class="red"
                            type="date" name="fecha_fin" required />
                    </div>

                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado
                                Inicial</label>
                            <select name="estado" id="estado" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-400 focus:ring-2 focus:ring-red-100 outline-none transition-all bg-white">
                                <option value="" disabled selected>Seleccione el estado...</option>
                                <option value="En proceso">En proceso</option>
                            </select>
                        </div>
                        <div>
                            <label for="vacuna_id" class="block text-sm font-semibold text-gray-700 mb-2">Vacuna
                                (Opcional)</label>
                            <select name="vacuna_id" id="vacuna_id"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-400 focus:ring-2 focus:ring-red-100 outline-none transition-all bg-white">
                                <option value="" disabled selected>Seleccione la vacuna...</option>
                                <option value="NULL">Ninguna</option>
                                @foreach ($vacunas as $vacuna)
                                    @if ($vacuna->dosis > 0)
                                        <option value="{{ $vacuna->id }}">
                                            {{ $vacuna->nombre }} - {{ $vacuna->category->nombre }} | Cantidad
                                            {{ $vacuna->dosis }}

                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="md:col-span-2">
                        <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción y
                            Medicación</label>
                        <textarea name="descripcion" id="descripcion" required rows="4" placeholder="Detalles del tratamiento y dosis..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-400 focus:ring-2 focus:ring-red-100 outline-none transition-all"></textarea>
                    </div>

                    <script>
                        (function(){
                            const input = document.getElementById('descripcion');
                            const input2 = document.getElementById('enfermedad');
                            if (!input || !input2) return;

                            // Permitimos letras Unicode, números, espacios, guion y apóstrofe
                            const sanitize = (value) => value.replace(/[^\p{L}\p{N} \-']/gu, '');

                            input.addEventListener('input', (e) => {
                                const sanitized = sanitize(e.target.value);
                                if (sanitized !== e.target.value) {
                                    e.target.value = sanitized;
                                }
                            });

                            input2.addEventListener('input', (e) => {
                                const sanitized = sanitize(e.target.value);
                                if (sanitized !== e.target.value) {
                                    e.target.value = sanitized;
                                }
                            });

                        })();
                    </script>
                </div>
                <div>
                    <x-mensaje-instruc color="red"
                        mensaje="Al asignar un tratamiento el estado de la cita cambiara automaticamente a 'Atendida'" />
                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <button type="button" @click="showForm = false"
                        class="hover:bg-slate-100 border-2 border-slate-300 text-black font-bold py-2 px-4 rounded-lg transition inline-block text-center">
                        Cancelar
                    </button>
                    <x-btn-simple type="red">
                        Guardar Tratamiento
                    </x-btn-simple>
                </div>
            </form>
        </div>

        <livewire:tratamiento-table-admin />


        <x-mensaje-instruc color="red" mensaje="Los tratamientos deben ser asignados por un veterinario." />
    </div>
</x-dashadmin>
