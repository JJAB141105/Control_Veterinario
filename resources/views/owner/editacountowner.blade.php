<x-dashowner>
    <div class="max-w-4xl mx-auto  mb-6 mt-6">
        <div class="mb-6 px-2">
            <h1 class="text-2xl md:text-3xl font-bold text-emerald-950">Editar Cuenta</h1>
            <p class="text-gray-500 text-sm mt-1">Actualiza tu información personal y de contacto</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl shadow-emerald-100/50 border border-gray-100 p-6 md:p-8">

            <form action="{{ route('updateOwnerOwner', $owner->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">

                    <div>
                        <label for="nombre" class="block text-sm font-bold text-gray-700 mb-2">Nombre</label>
                        <input type="text" name="nombre" id="nombre" value="{{ $owner->nombre }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 
                                   focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 
                                   outline-none transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>

                    <div>
                        <label for="apellido" class="block text-sm font-bold text-gray-700 mb-2">Apellido</label>
                        <input type="text" name="apellido" id="apellido" value="{{ $owner->apellido }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 
                                   focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 
                                   outline-none transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>

                    <div>
                        <label for="cedula" class="block text-sm font-bold text-gray-700 mb-2">Cédula de
                            Identidad</label>
                        <input type="text" name="cedula" id="cedula" value="{{ $owner->cedula }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 
                                   focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 
                                   outline-none transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>

                    <div>
                        <label for="telefono" class="block text-sm font-bold text-gray-700 mb-2">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" value="{{ $owner->telefono }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 
                                   focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 
                                   outline-none transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>

                    <div class="md:col-span-2">
                        <label for="correo" class="block text-sm font-bold text-gray-700 mb-2">Correo
                            Electrónico</label>
                        <input type="email" name="correo" id="correo" value="{{ $owner->correo }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 
                                   focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 
                                   outline-none transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>

                    <div class="md:col-span-2">
                        <label for="direccion" class="block text-sm font-bold text-gray-700 mb-2">Dirección de
                            Habitación</label>
                        <input type="text" name="direccion" id="direccion" value="{{ $owner->direccion }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 
                                   focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 
                                   outline-none transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <div
                    class="mt-8 pt-6 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">

                    <x-btn-simple href="{{ url()->previous() }}" type="slate">
                        Cancelar
                    </x-btn-simple>

                    <x-btn-simple type="emerald">
                        Guardar Cambios
                    </x-btn-simple>
                </div>
            </form>
        </div>
    </div>
</x-dashowner>
