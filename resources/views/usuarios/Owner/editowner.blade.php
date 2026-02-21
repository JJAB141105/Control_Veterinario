<x-dashadmin title="Editar Dueño">
    <div class="flex justify-center p-4 md:p-8">

        <div
            class="w-full max-w-3xl bg-white rounded-xl shadow-2xl shadow-emerald-100 border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Editar Dueño</h1>
                <p class="text-sm text-gray-500 mt-1">Actualiza la información personal del usuario.</p>
            </div>

            <form action="{{ route('updateOwner', $owner->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <x-lable-text label="Nombre" for="nombre" placeholder="Nombre" type="text" name="nombre"
                            id="nombre" class="emerald" value="{{ $owner->nombre }}" />
                    </div>

                    <div>
                        <x-lable-text label="Apellido" for="apellido" placeholder="Apellido" type="text"
                            name="apellido" id="apellido" class="emerald" value="{{ $owner->apellido }}" />
                    </div>

                    <div>
                        <x-lable-text label="Cédula" for="cedula" placeholder="Cédula" type="text" name="cedula"
                            id="cedula" class="emerald" value="{{ $owner->cedula }}" pattern="\d+" />
                    </div>

                    <div>
                        <x-lable-text label="Teléfono" for="telefono" placeholder="Teléfono" type="text"
                            name="telefono" id="telefono" class="emerald" value="{{ $owner->telefono }}"
                            pattern="\d+" />
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">
                                Correo Electrónico
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <x-svg type="arroba" color="opacity" />
                                </div>
                                <input type="email" name="correo" id="correo" value="{{ $owner->correo }}"
                                    required
                                    class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all">
                            </div>
                        </div>

                        <div>
                            <x-lable-text label="Dirección" for="direccion" placeholder="Dirección" type="text"
                                name="direccion" id="direccion" class="emerald" value="{{ $owner->direccion }}" />
                        </div>
                        <div>
                            <x-lable-text label="Contraseña" for="password" placeholder="Contraseña" type="password"
                                name="password" id="password" class="emerald" maxlength="12" minlength="8" />
                        </div>
                        <div>
                            <x-mensaje-instruc color="emerald"
                                mensaje="La contraseña debe tener entre 8 y 12 caracteres." />
                        </div>

                    </div>

                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('user.ownerMore', $owner->id) }}" type="slate">
                        Regresar
                    </x-btn-simple>

                    <x-btn-simple type="emerald">
                        Actualizar Dueño
                    </x-btn-simple>
                </div>

            </form>
        </div>
    </div>
</x-dashadmin>
