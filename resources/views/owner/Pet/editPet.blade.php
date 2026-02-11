<x-dashowner>
    <section class="flex justify-center p-4 md:p-8">
        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">
            <div class="flex items-center justify-center mb-6">
                <h2 class="text-3xl font-bold text-emerald-500 text-center">Editar Mascota</h2>
            </div>

            <form class="flex flex-col gap-6" action="{{ route('updatePet', $pet->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="col-span-1">
                        <x-lable-text label="Nombre" for="nombre" placeholder="Ej. Pelusa" type="text"
                            name="nombre" id="nombre" class="emerald" value="{{ $pet->nombre }}" />
                    </div>

                    <div class="col-span-1">
                        <x-lable-text label="Edad" for="edad" placeholder="Ej. 12" type="text" name="edad"
                            id="edad" class="emerald" value="{{ $pet->edad }}" />
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="genero" class="block text-sm font-semibold text-gray-700 mb-2">Genero</label>
                            <select name="genero" id="genero"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-white"
                                oninvalid="this.setCustomValidity('Debes seleccionar un genero')"
                                oninput="this.setCustomValidity('')">
                                <option value="" disabled>Selecciona una opción</option>

                                @php
                                    $genero = ['Macho', 'Hembra'];
                                @endphp

                                @foreach ($genero as $gen)
                                    <option value="{{ $gen }}" {{ $pet->genero == $gen ? 'selected' : '' }}>
                                        {{ $gen }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-list-esp type="especie" razon="edit" :tabla="$pet" campo="especie" />
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        @php
                            if ($pet->raza == null) {
                                $raza = 'No definido';
                            } else {
                                $raza = $pet->raza;
                            }
                        @endphp
                        <x-lable-text label="Raza" for="raza" placeholder="Ej. Pastor Alemán" type="text"
                            name="raza" id="raza" class="emerald" value="{{ $raza }}" />
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center gap-2">
                            <div class="w-full">
                                @php
                                    if ($pet->peso == null) {
                                        $peso = 'No definido';
                                    } else {
                                        $peso = $pet->peso;
                                    }
                                @endphp
                                <x-lable-text label="Peso (kg)" for="peso" placeholder="{{ $peso }}"
                                    type="number" name="peso" id="peso" class="emerald" min="1"
                                    max="900" step="1" value="{{ $peso }}" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2">
                            <div class="w-full">
                                @php
                                    if ($pet->altura == null) {
                                        $altura = 'No definido';
                                    } else {
                                        $altura = $pet->altura;
                                    }
                                @endphp
                                <x-lable-text label="Altura (cm)" for="altura" placeholder="{{ $altura }}"
                                    type="number" name="altura" id="altura" class="emerald" min="1"
                                    max="200" step="1" value="{{ $altura }}" />
                            </div>
                        </div>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <x-lable-text label="Padecimientos (Opcional)" for="padecimiento"
                            placeholder="Ej. Problemas respiratorios" type="text" name="padecimiento"
                            id="padecimiento" class="emerald" value="{{ $pet->padecimiento }}" />
                    </div>

                    <x-lable-text label="Fecha de nacimiento (Opcional)" for="fecha_nacimiento"
                        placeholder="Fecha de nacimiento" type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                        class="emerald" value="{{ $pet->fecha_nacimiento }}" />
                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('petMore', $pet->id) }}" type="slate">
                        Cancelar
                    </x-btn-simple>

                    <x-btn-simple type="emerald">
                        Editar Mascota
                    </x-btn-simple>
                </div>
            </form>
        </div>
    </section>
</x-dashowner>
