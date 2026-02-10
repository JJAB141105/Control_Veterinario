<div class="w-full lg:w-2/3">

    <div
        class="bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

        <div class="mb-6 border-b border-gray-200 pb-2">
            <h2 class="text-xl md:text-2xl font-bold text-emerald-600">Registrar Mascota</h2>
            <span class="text-sm text-gray-600">Ingresa los datos de tu mascota</span>
        </div>

        <form class="flex flex-col gap-5" action="{{ route('storePet') }}" method="POST">
            @csrf

            <x-lable-text label="Nombre" for="nombre" placeholder="Ej. Pelusa" type="text" name="nombre"
                id="nombre" class="emerald" required="true" pattern="[A-Za-z ]+" />

            <x-lable-text label="Edad" for="edad" placeholder="Ej. 12" type="text" name="edad"
                id="edad" class="emerald" required="true" pattern="[0-9]+" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="genero" class="block text-sm font-semibold text-gray-700 mb-2">Género</label>
                    <select name="genero" id="genero"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-white cursor-pointer"
                        required oninvalid="this.setCustomValidity('Debes seleccionar un genero')"
                        oninput="this.setCustomValidity('')">
                        <option selected disabled value="">Selecciona...</option>
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                </div>

                <div>
                    <x-list-esp />
                </div>
            </div>

            <x-lable-text label="Raza (Opcional)" for="raza" placeholder="Ej. Pastor Alemán" type="text"
                name="raza" id="raza" class="emerald" pattern="[A-Za-z ]+" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Peso (kg) (Opcional)" for="peso" placeholder="123" type="number"
                        name="peso" id="peso" class="emerald" min="1" max="900" step="1" />
                </div>

                <x-lable-text label="Altura (cm) (Opcional)" for="altura" placeholder="120" type="number"
                    name="altura" id="altura" class="emerald" min="1" max="200" step="1" />
            </div>

            <div>
                <label for="padecimiento" class="block text-sm font-semibold text-gray-700 mb-2">Padecimientos</label>
                <textarea name="padecimiento" id="padecimiento" rows="2" placeholder="Ej. Ninguno" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all resize-none"></textarea>
            </div>

            <x-lable-text label="Fecha de nacimiento (Opcional)" for="fecha_nacimiento"
                placeholder="Fecha de nacimiento" type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                class="emerald" />

            <div
                class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100 mt-2">
                <button type="reset"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-lg border border-gray-300 text-gray-600 font-bold hover:bg-gray-50 transition-colors">
                    Limpiar
                </button>
                <div class="w-full sm:w-auto">
                    <x-btn-simple type="emerald" class="w-full justify-center">Registrar</x-btn-simple>
                </div>
            </div>
        </form>
    </div>
</div>
