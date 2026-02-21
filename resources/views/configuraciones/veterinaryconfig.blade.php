<x-dashadmin title="Perfil del Veterinario">
    <div class="flex justify-center p-2 md:p-8">
        <div class="w-full max-w-3xl bg-white rounded-xl shadow-xl shadow-sky-100 border-4 border-sky-100 p-6 md:p-8">
            
            <div class="mb-6 border-b border-gray-100 pb-4">
                <h1 class="text-2xl font-bold text-gray-800">Mi Perfil Profesional</h1>
                <p class="text-sm text-gray-500 mt-1">Actualiza tu información personal.</p>
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('veterinary.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-lable-text label="Nombre" name="nombre" class="sky" value="{{ Auth::guard('veterinary')->user()->nombre }}" />
                    </div>

                    <div>
                        <x-lable-text label="Apellido" name="apellido" class="sky" value="{{ Auth::guard('veterinary')->user()->apellido }}" />
                    </div>

                    <div>
                        <x-lable-text label="Cédula" class="sky" value="{{ Auth::guard('veterinary')->user()->cedula }}" readonly />
                    </div>

                    <div>
                        <x-lable-text label="Teléfono" name="telefono" class="sky" value="{{ Auth::guard('veterinary')->user()->telefono }}" />
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Correo Electrónico" name="correo" type="email" class="sky" value="{{ Auth::guard('veterinary')->user()->correo }}" />
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Dirección" name="direccion" class="sky" value="{{ Auth::guard('veterinary')->user()->direccion }}" />
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple type="sky">
                        Guardar Cambios
                    </x-btn-simple>
                </div>
            </form>

        </div>
    </div>
</x-dashadmin>