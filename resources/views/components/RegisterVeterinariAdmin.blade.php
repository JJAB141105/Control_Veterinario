<div id="formVeterinario" class="hidden w-full">

    <div
        class="w-full bg-white rounded-xl shadow-xl border-4 border-sky-100 p-6 md:p-8 hover:border-sky-300 transition-colors duration-300">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-2xl font-bold text-sky-800">Registro de Veterinario</h2>
            <p class="text-sm text-gray-500 mt-1">Ingresa los datos profesionales y credenciales del especialista.</p>
        </div>

        <form action="{{ route('createVeterinary') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <x-lable-text label="Nombre" for="nombre" placeholder="Jose Gregorio" type="text"
                        name="nombre" id="nombre" class="sky" required="true" />
                </div>

                <div>
                    <x-lable-text label="Apellido" for="apellido" placeholder="Hernandez" type="text" name="apellido"
                        id="apellido" class="sky" required="true" />
                </div>

                <div>
                    <x-lable-text label="Cedula" for="cedula" placeholder="12345678" type="text" name="cedula"
                        id="cedula" class="sky" required="true" />
                </div>

                <div>
                    <x-lable-text label="Telefono" for="telefono" placeholder="04121234567" type="text"
                        name="telefono" id="telefono" class="sky" required="true" />
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">Correo
                        Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <x-svg type="arroba" color="opacity" />
                        </div>
                        <input type="email" name="correo" id="correo" placeholder="veterinario@zoocare.com"
                            required pattern=".+@.+\.com"
                            class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all"
                            title="Debes ingresar un correo electronico valido"
                            oninvalid="this.setCustomValidity('Debes ingresar un correo electronico valido')"
                            oninput="this.setCustomValidity('')" autocomplete="off">
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Direccion" for="direccion" placeholder="Direccion de habitacion o consultorio"
                        type="text" name="direccion" id="direccion" class="sky" required="true" />
                </div>

                <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-4 mt-2">
                    <span class="text-xs font-bold text-sky-600 uppercase tracking-wider">Credenciales
                        Profesionales</span>
                </div>

                <div>
                    <div>
                        <label for="colegiatura" class="block text-sm font-semibold text-gray-700 mb-2">N° Colegiatura
                            (COLVET)</label>
                        <select name="id_tuition" id="colegiatura"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all"
                            required>
                            <option value="" disabled selected>Seleccione una opción</option>
                            @foreach ($tuitions as $tuition)
                                <option value="{{ $tuition->id }}">{{ $tuition->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <x-lable-text label="Registro MPPS" for="mpp" placeholder="Ej. 67890" type="text"
                        name="MPPS" id="mpp" class="sky" required="true" />
                </div>

                <div>
                    <x-lable-text label="Especialidad" for="especialidad" placeholder="Ej. Cirugía, Dermatología..."
                        type="text" name="especialidad" id="especialidad" class="sky" required="true" />
                </div>

                <div>
                    <x-lable-text label="Contraseña" for="passwordImput" placeholder="••••••••••" type="password"
                        name="password" id="passwordImput" class="sky" required="true" pattern=".{8,20}" />
                </div>

            </div>

            <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                <button type="button" onclick="document.getElementById('formVeterinario').classList.add('hidden')"
                    class="w-full md:w-auto text-center px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:text-gray-900 transition-colors duration-200">
                    Limpiar Formulario
                </button>

                <x-btn-simple>
                    Registrar Veterinario
                </x-btn-simple>
            </div>
        </form>
    </div>
</div>
