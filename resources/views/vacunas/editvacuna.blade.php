<x-dashadmin title="Editar Vacuna">
    <div class="flex justify-center p-4 md:p-8">

        <div
            class="w-full max-w-3xl bg-white rounded-xl shadow-xl shadow-violet-100 border-4 border-violet-100 p-6 md:p-8 hover:border-violet-300 transition-colors duration-300">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <span class="text-violet-700 text-2xl font-bold">Editar Vacuna</span>
                <p class="text-sm text-gray-500 mt-1">Actualiza la información de la vacuna seleccionada.</p>
            </div>

            <form action="{{ route('updateVacuna', $vacuna->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Nombre de la vacuna" for="nombre" placeholder="Ej. Rabia, Parvovirus..."
                            type="text" name="nombre" id="nombre" class="violet" value="{{ $vacuna->nombre }}" />
                    </div>

                    <div>
                        <div class="relative">
                            <x-list-esp type="category" razon="edit" :tabla="$vacuna" campo="category" />
                        </div>
                    </div>

                    <div>
                        <x-lable-text label="Dosis Disponibles" for="dosis" placeholder="Ej. 1" type="number"
                            name="dosis" id="dosis" class="violet" value="{{ $vacuna->dosis }}" />
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Fecha de Vencimiento" for="fecha" placeholder="Fecha de Vencimiento"
                            type="date" name="fecha" id="fecha" class="violet" value="{{ $vacuna->fecha }}" />
                    </div>
                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('vacuna') }}" type="slate">
                        Regresar
                    </x-btn-simple>

                    <x-btn-simple type="violet">
                        Actualizar Vacuna
                    </x-btn-simple>
                </div>

            </form>
        </div>
    </div>
</x-dashadmin>
