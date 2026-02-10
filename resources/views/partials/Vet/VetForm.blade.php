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
                <x-lable-text label="Nombre" for="nombre" placeholder="Jose Gregorio" type="text" name="nombre"
                    id="nombre" class="sky" required="true" />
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
                <x-lable-text label="Telefono" for="telefono" placeholder="04121234567" type="text" name="telefono"
                    id="telefono" class="sky" required="true" />
            </div>

            <div class="col-span-1 md:col-span-2">
                <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">Correo
                    Electrónico</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-svg type="arroba" color="opacity" />
                    </div>
                    <input type="email" name="correo" id="correo" placeholder="veterinario@zoocare.com" required
                        pattern=".+@.+\.com"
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
                <x-lable-text label="N° Colegiatura (COLVET)" for="colegiatura" placeholder="Ej. 12345" type="text"
                    name="colegiatura" id="colegiatura" class="sky" required="true" />
            </div>

            <div>
                <x-lable-text label="Registro MPPS" for="mpp" placeholder="Ej. 67890" type="text" name="MPPS"
                    id="mpp" class="sky" required="true" />
            </div>

            <div>
                <x-lable-text label="Especialidad" for="especialidad" placeholder="Ej. Cirugía, Dermatología..."
                    type="text" name="especialidad" id="especialidad" class="sky" required="true" />
            </div>

            <div>
                <x-lable-text label="Contraseña" for="passwordImput" placeholder="••••••••••" type="password"
                    name="password" id="passwordImput" class="sky" required="true" pattern=".{8,20}" />
            </div>

            <script>
                (function(){
                    const script = document.currentScript;
                    const root = script ? script.parentElement : document;
                    const inputs = root.querySelectorAll('input[id="nombre"], input[id="apellido"]');
                    if (!inputs) return;

                    // Permitimos letras latinas (incluye acentos), espacios, guion y apóstrofe
                    const sanitize = (value) => value.replace(/[^A-Za-z\u00C0-\u024F \-']/g, '');

                    inputs.forEach(input => {
                        input.addEventListener('input', (e) => {
                            const sanitized = sanitize(e.target.value);
                            if (sanitized !== e.target.value) {
                                e.target.value = sanitized;
                            }
                        });
                    });

                    const input2 = root.querySelector('input[id="cedula"]');
                    if (!input2) return;

                    // Permitimos solo números
                    const sanitizeNumbers = (value) => value.replace(/[^0-9]/g, '');
                    input2.addEventListener('input', (e) => {
                        const sanitized = sanitizeNumbers(e.target.value);
                        if (sanitized !== e.target.value) {
                            e.target.value = sanitized;
                        }
                    });

                    const input3 = root.querySelector('input[id="telefono"]');
                    if (!input3) return;

                    // Permitimos solo números
                    const sanitizePhone = (value) => value.replace(/[^0-9]/g, '');
                    input3.addEventListener('input', (e) => {
                        const sanitized = sanitizePhone(e.target.value);
                        if (sanitized !== e.target.value) {
                            e.target.value = sanitized;
                        }
                    });

                    const input4 = root.querySelector('input[id="direccion"]');
                    if (!input4) return;

                    // Permitimos letras latinas, números, espacios, comas, puntos, guion y apóstrofe
                    const sanitizeAddress = (value) => value.replace(/[^A-Za-z0-9\u00C0-\u024F ,.\-']/g, '');
                    input4.addEventListener('input', (e) => {
                        const sanitized = sanitizeAddress(e.target.value);
                        if (sanitized !== e.target.value) {
                            e.target.value = sanitized;
                        }
                    });


                })();
            </script>
               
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
