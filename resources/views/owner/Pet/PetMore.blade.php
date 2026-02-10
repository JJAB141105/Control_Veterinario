<x-dashowner>
    <section class="flex justify-center p-4 md:p-8">
        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">
            <div class="flex items-center justify-center mb-6">
                <h2 class="text-3xl font-bold text-emerald-500 text-center">Datos de la Mascota</h2>
            </div>

            <form class="flex flex-col gap-6" action="{{ route('updatePet', $pet->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="col-span-1">
                        <x-lable-text label="Nombre" for="nombre" placeholder="Ej. Pelusa" type="text"
                            name="nombre" id="nombre" class="emerald" value="{{ $pet->nombre }}" readonly />
                    </div>

                    <div class="col-span-1">
                        <x-lable-text label="Edad" for="edad" placeholder="Ej. 12" type="text" name="edad"
                            id="edad" class="emerald" value="{{ $pet->edad }}" readonly />
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-lable-text label="Genero" for="genero" placeholder="Ej. Macho" type="text"
                                name="genero" id="genero" class="emerald" readonly value="{{ $pet->genero }}" />
                        </div>

                        <div>
                            <x-lable-text label="Especie" for="especie" placeholder="Ej. Macho" type="text"
                                name="especie" id="especie" class="emerald" readonly
                                value="{{ $pet->especie->nombre }}" />
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Raza" for="raza" placeholder="Ej. Pastor Alemán" type="text"
                            name="raza" id="raza" class="emerald" value="{{ $pet->raza }}" readonly />
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center gap-2">
                            <div class="w-full">
                                <x-lable-text label="Peso (kg)" for="peso" placeholder="120" type="number"
                                    name="peso" id="peso" class="emerald" value="{{ $pet->peso }}"
                                    readonly />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2">
                            <div class="w-full">
                                <x-lable-text label="Altura (cm)" for="altura" placeholder="120" type="number"
                                    name="altura" id="altura" class="emerald" value="{{ $pet->altura }}"
                                    readonly />
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Padecimientos (Opcional)" for="padecimiento"
                            placeholder="Ej. Problemas respiratorios" type="text" name="padecimiento"
                            id="padecimiento" class="emerald" value="{{ $pet->padecimiento }}" readonly />
                    </div>

                    <x-lable-text label="Fecha de nacimiento (Opcional)" for="fecha_nacimiento"
                        placeholder="Fecha de nacimiento" type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                        class="emerald" value="{{ $pet->fecha_nacimiento }}" readonly />
                </div>
                @include('partials.Pet.PetCitaList')
                @include('partials.Pet.PetTratamientoList')
                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ url()->previous() }}" type="slate">
                        Cancelar
                    </x-btn-simple>

                    <x-btn-simple type="emerald" href="{{ route('editPet', $pet->id) }}">
                        Editar Mascota
                    </x-btn-simple>
                </div>
            </form>
        </div>
    </section>
</x-dashowner>
