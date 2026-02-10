<x-dashadmin title="Editar Veterinario">
    <div class="flex justify-center p-4 md:p-8">

        <div
            class="w-full max-w-3xl bg-white rounded-xl shadow-xl shadow-sky-100 border-4 border-sky-100 p-6 md:p-8 hover:border-sky-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Editar Veterinario</h1>
                <p class="text-sm text-gray-500 mt-1">Actualiza los datos profesionales y personales del especialista.
                </p>
            </div>

            <form action="{{ route('updateVeterinary', $veterinary->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <x-lable-text label="Nombre" for="nombre" placeholder="Jose Gregorio" type="text"
                            name="nombre" id="nombre" class="sky" value="{{ $veterinary->nombre }}" />
                    </div>

                    <div>
                        <x-lable-text label="Apellido" for="apellido" placeholder="Hernandez" type="text"
                            name="apellido" id="apellido" class="sky" value="{{ $veterinary->apellido }}" />
                    </div>

                    <div>
                        <x-lable-text label="Cédula" for="cedula" placeholder="12345678" type="text" name="cedula"
                            id="cedula" class="sky" value="{{ $veterinary->cedula }}" pattern="\d+"
                            maxlength="8" minlength="7" />
                    </div>

                    <div>
                        <x-lable-text label="Teléfono" for="telefono" placeholder="04123456789" type="text"
                            name="telefono" id="telefono" class="sky" value="{{ $veterinary->telefono }}"
                            pattern="\d+" maxlength="11" minlength="11" />
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">Correo
                            Electrónico</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <x-svg type="arroba" color="opacity" />
                            </div>
                            <input type="email" name="correo" id="correo" value="{{ $veterinary->correo }}"
                                required
                                class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all"
                                oninvalid="this.setCustomValidity('Debes llenar todos los campos')"
                                oninput="this.setCustomValidity('')">
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Dirección" for="direccion" placeholder="Dirección" type="text"
                            name="direccion" id="direccion" class="sky" value="{{ $veterinary->direccion }}" />
                    </div>

                    <div class="col-span-1 md:col-span-2 border-t border-gray-100 pt-4 mt-2">
                        <span class="text-xs font-bold text-sky-600 uppercase tracking-wider">Información
                            Profesional</span>
                    </div>

                    <div>
                        <x-lable-text label="N° Colegiatura" for="colegiatura" placeholder="N° Colegiatura"
                            type="text" name="colegiatura" id="colegiatura" class="sky"
                            value="{{ $veterinary->colegiatura }}" />
                    </div>

                    <div>
                        <x-lable-text label="Registro MPPS" for="MPPS" placeholder="Registro MPPS" type="text"
                            name="MPPS" id="MPPS" class="sky" value="{{ $veterinary->MPPS }}" />
                    </div>

                    <div>
                        <x-lable-text label="Especialidad" for="especialidad" placeholder="Especialidad" type="text"
                            name="especialidad" id="especialidad" class="sky"
                            value="{{ $veterinary->especialidad }}" />
                    </div>

                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('user.veterinaryMore', $veterinary->id) }}" type="slate">
                        Regresar
                    </x-btn-simple>

                    <x-btn-simple type="sky">
                        Actualizar Veterinario
                    </x-btn-simple>
                </div>

            </form>
        </div>
    </div>
</x-dashadmin>
