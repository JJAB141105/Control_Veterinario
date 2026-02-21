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
                        <div x-data="{ open: false, selectedName: '{{ $veterinary->tuition->name ?? 'Seleccione una opción' }}', selectedId: '{{ $veterinary->id_tuition }}' }" class="relative" @click.outside="open = false">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Colegiatura</label>
                            <input type="hidden" name="id_tuition" x-model="selectedId" required>
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all shadow-sm hover:border-sky-300">
                                <span x-text="selectedId ? selectedName : 'Seleccione una opción'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto custom-scrollbar ring-1 ring-black ring-opacity-5">

                                <div class="py-1">
                                    @forelse ($tuitions as $tuition)
                                        <div @click="selectedName = '{{ $tuition->name }}'; selectedId = '{{ $tuition->id }}'; open = false"
                                            class="px-4 py-3 hover:bg-sky-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span
                                                class="font-medium group-hover:text-sky-700">{{ $tuition->name }}</span>
                                            <span x-show="selectedId == '{{ $tuition->id }}'" class="text-sky-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    @empty
                                        <div class="px-4 py-3 text-gray-400 italic text-center">No hay colegiaturas
                                            registradas
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <x-lable-text label="Registro MPPS" for="MPPS" placeholder="Registro MPPS"
                            type="text" name="MPPS" id="MPPS" class="sky"
                            value="{{ $veterinary->MPPS }}" />
                    </div>

                    <div>
                        <div x-data="{ open: false, selectedName: '{{ $veterinary->specialty->name ?? 'Seleccione una opción' }}', selectedId: '{{ $veterinary->especialidad_id }}' }" class="relative" @click.outside="open = false">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Especialidad</label>
                            <input type="hidden" name="especialidad_id" x-model="selectedId" required>
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all shadow-sm hover:border-sky-300">
                                <span x-text="selectedId ? selectedName : 'Seleccione una opción'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto custom-scrollbar ring-1 ring-black ring-opacity-5">

                                <div class="py-1">
                                    @forelse ($specialties as $specialty)
                                        <div @click="selectedName = '{{ $specialty->name }}'; selectedId = '{{ $specialty->id }}'; open = false"
                                            class="px-4 py-3 hover:bg-sky-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span
                                                class="font-medium group-hover:text-sky-700">{{ $specialty->name }}</span>
                                            <span x-show="selectedId == '{{ $specialty->id }}'" class="text-sky-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    @empty
                                        <div class="px-4 py-3 text-gray-400 italic text-center">No hay colegiaturas
                                            registradas
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <x-lable-text label="Contraseña" for="contraseña" placeholder="Contraseña" type="password"
                            name="contraseña" id="contraseña" class="sky" maxlength="12" minlength="8" />
                    </div>

                </div>
                <div class="mt-6">
                    <x-mensaje-instruc color="sky"
                        mensaje="La contraseña debe tener al menos 8 caracteres y no mas de 12" />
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
