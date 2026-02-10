    <x-dashadmin title="Perfil del Veterinario">
        <div class="flex justify-center p-2 md:p-8">

            <div
                class="w-full max-w-3xl bg-white rounded-xl shadow-xl shadow-sky-100 border-4 border-sky-100 p-6 md:p-8 hover:border-sky-300 transition-colors duration-300">

                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h1 class="text-2xl font-bold text-gray-800">Perfil del Veterinario</h1>
                    <p class="text-sm text-gray-500 mt-1">Información personal del usuario.</p>
                </div>

                <div class="space-y-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <x-lable-text label="Nombre" for="nombre" placeholder="Nombre" type="text" name="nombre"
                                id="nombre" class="sky" value="{{ $veterinary->nombre }}" readonly=true />
                        </div>

                        <div>
                            <x-lable-text label="Apellido" for="apellido" placeholder="Apellido" type="text"
                                name="apellido" id="apellido" class="sky" value="{{ $veterinary->apellido }}"
                                readonly=true />
                        </div>

                        <div>
                            <x-lable-text label="Cédula" for="cedula" placeholder="Cédula" type="text"
                                name="cedula" id="cedula" class="sky" value="{{ $veterinary->cedula }}"
                                readonly=true />
                        </div>

                        <div>
                            <x-lable-text label="Teléfono" for="telefono" placeholder="Teléfono" type="text"
                                name="telefono" id="telefono" class="sky" value="{{ $veterinary->telefono }}"
                                readonly=true />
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
                                    <input type="email" name="correo" id="correo"
                                        value="{{ $veterinary->correo }}" readonly
                                        class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2.5 text-gray-700 bg-gray-50 cursor-not-allowed outline-none">
                                </div>
                            </div>

                            <div>
                                <x-lable-text label="Dirección" for="direccion" placeholder="Dirección" type="text"
                                    name="direccion" id="direccion" class="sky" value="{{ $veterinary->direccion }}"
                                    readonly=true />
                            </div>

                        </div>

                    </div>

                </div>


                <div class="mt-6">
                    <div class="mb-6 border-b border-gray-100 pb-4">
                        <h1 class="text-2xl font-bold text-gray-800">Citas</h1>
                        <p class="text-sm text-gray-500 mt-1">Citas asignadas a {{ $veterinary->nombre }}.</p>
                    </div>

                    @if ($citas->count() > 0)
                        <div class="overflow-x-auto rounded-xl border border-sky-100 shadow-sm w-auto">
                            <table class="w-full text-center min-w border-collapse">
                                <thead class="bg-sky-600 text-white">
                                    <tr>
                                        <th
                                            class="py-4 px-3 font-semibold whitespace-nowrap text-sm hidden md:table-cell">
                                            Mascota</th>
                                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm">Dueño</th>
                                        <th
                                            class="py-4 px-3 font-semibold whitespace-nowrap text-sm hidden md:table-cell">
                                            Fecha</th>
                                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm">Estado</th>
                                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-sky-50 bg-white">
                                    @foreach ($citas as $item)
                                        <tr class="hover:bg-sky-50 transition-colors">
                                            <td
                                                class="py-3 px-2 text-gray-700 whitespace-nowrap text-sm font-medium  hidden md:table-cell">
                                                {{ $item->pet->nombre ?? $item->id_pet }}
                                            </td>
                                            <td
                                                class="py-3 md:px-3 px-1 text-gray-700 whitespace-nowrap text-sm flex-col md:flex-row ">
                                                <div>{{ $item->owner->nombre }} {{ $item->owner->apellido }}</div>
                                                <div class="md:hidden flex flex-col mt-1 space-y-0.5">
                                                    <span
                                                        class="text-xs text-sky-600 font-semibold flex items-center gap-1">
                                                        {{ $item->pet->nombre ?? $item->id_pet }}
                                                    </span>
                                                    <span class="text-xs text-gray-400 flex items-center gap-1">
                                                        {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td
                                                class="py-3 md:px-3 px-1 text-sm whitespace-nowrap hidden md:table-cell">
                                                <span
                                                    class="bg-gray-100 px-3 py-1 rounded text-gray-600 border border-gray-200">
                                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                                </span>
                                            </td>
                                            <td class="py-3 md:px-3 px-1 text-sm whitespace-nowrap">
                                                @if ($item->estado == 'Pendiente')
                                                    <span
                                                        class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">Pendiente</span>
                                                @elseif ($item->estado == 'Atendida')
                                                    <span
                                                        class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold border border-green-200">Atendida</span>
                                                @elseif ($item->estado == 'Cancelada')
                                                    <span
                                                        class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Cancelada</span>
                                                @endif
                                            </td>
                                            <td class="py-3 md:px-3 px-1 whitespace-nowrap">
                                                <div
                                                    class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                                    <x-btn-edti-delt :edit-route="route('citas.editCita', $item->id)" />
                                                    <x-btn-edti-delt :download-route="route('downloadCitaPdf', $item->id)" />
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <x-mensaje-defoult type="sky">
                            Citas
                        </x-mensaje-defoult>
                    @endif
                </div>
                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('user') }}" type="slate">
                        Regresar
                    </x-btn-simple>

                    <x-btn-simple type="sky" href="{{ route('user.editVeterinary', $veterinary->id) }}">
                        Editar Veterinario
                    </x-btn-simple>
                </div>
            </div>
        </div>
    </x-dashadmin>
