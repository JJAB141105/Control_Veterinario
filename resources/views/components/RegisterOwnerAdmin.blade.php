<div id="formDueno" class="hidden w-full">

    <div
        class="w-full bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-2xl font-bold text-emerald-700">Registro de Dueño</h2>
            <p class="text-sm text-gray-500 mt-1">Ingresa los datos personales y de contacto del dueño.</p>
        </div>

        <form action="{{ route('createOwner') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <x-lable-text label="Nombre" for="nombre" placeholder="Juan Carlos" type="text" name="nombre"
                        id="nombre" class="emerald" required="true" />
                </div>

                <div>
                    <x-lable-text label="Apellido" for="apellido" placeholder="Bodoque" type="text" name="apellido"
                        id="apellido" class="emerald" required="true" />
                </div>

                <div>
                    <x-lable-text label="Cédula" for="cedula" placeholder="12345678" type="text" name="cedula"
                        id="cedula" class="emerald" required="true" />
                </div>

                <div>
                    <x-lable-text label="Teléfono" for="telefono" placeholder="04121234567" type="text"
                        name="telefono" id="telefono" class="emerald" required="true" />
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">Correo
                        Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <x-svg type="arroba" color="opacity" />
                        </div>
                        <input type="email" name="correo" id="correo" placeholder="usuario@ejemplo.com" required
                            class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all"
                            title="Debes ingresar un correo electronico valido"
                            oninvalid="this.setCustomValidity('Debes ingresar un correo electronico valido')"
                            oninput="this.setCustomValidity('')" autocomplete="off">
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Dirección" for="direccion" placeholder="Av. Principal, Calle 123, Casa #5"
                        type="text" name="direccion" id="direccion" class="emerald" required="true" />
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Contraseña" for="password" placeholder="••••••••••" type="password"
                        name="password" id="password" class="emerald" required="true" pattern=".{8,20}" />
                </div>
            </div>

            <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                <button type="reset" onclick="document.getElementById('formDueno').classList.add('hidden')"
                    class="w-full md:w-auto text-center px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:text-gray-900 transition-colors duration-200">
                    Limpiar Formulario
                </button>

                <x-btn-simple type="emerald">
                    Registrar Dueño
                </x-btn-simple>
            </div>
        </form>
    </div>
</div>
