<div class="flex flex-col pt-4 border-t border-gray-100 mt-6 w-full">
    <div class="flex flex-col mb-2">
        <h1 class="text-2xl font-bold text-black ">Citas asociadas</h1>
        <p class="text-sm text-gray-500">Citas que posee su mascota {{ $pet->nombre }}</p>
    </div>
    <div class="w-full">
        @if ($citas->isEmpty())
            <div
                class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                <x-mensaje-defoult type="emerald">Citas</x-mensaje-defoult>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-emerald-100 shadow-sm w-auto">
                <table class="w-full text-center border-collapse">
                    <thead class="bg-emerald-600 text-white">
                        <tr>
                            <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Veterinario
                            </th>
                            <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm hidden md:table-cell">
                                Fecha</th>
                            <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm hidden md:table-cell">Recipe
                            </th>
                            <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Estado</th>
                            <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-50 bg-white">
                        @foreach ($citas as $item)
                            <tr class="hover:bg-emerald-50 transition-colors">
                                <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm font-medium">
                                    {{ $item->veterinary->nombre }} <span
                                        class="hidden md:inline">{{ $item->veterinary->apellido }}</span>
                                </td>
                                <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-xs hidden md:table-cell">
                                    <span class="bg-gray-100 px-2 py-1 rounded text-gray-600 border border-gray-200">
                                        {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td
                                    class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm font-medium hidden md:table-cell">
                                    @if ($item->recipe_medico)
                                        <span
                                            class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">Con
                                            Recipe</span>
                                    @else
                                        <span
                                            class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Sin
                                            Recipe</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-sm whitespace-nowrap">
                                    @if ($item->estado == 'Pendiente')
                                        <span
                                            class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">Pendiente</span>
                                    @elseif ($item->estado == 'Atendida')
                                        <span
                                            class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">Atendida</span>
                                    @elseif ($item->estado == 'Cancelada')
                                        <span
                                            class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Cancelada</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-2">
                                        @if ($item->estado == 'Pendiente')
                                            <x-btn-edti-delt :edit-route="route('editCitaOwner', $item->id)" />
                                        @else
                                            <x-btn-edti-delt :view-route="route('CitaMoreOwner', $item->id)" />
                                        @endif



                                        <x-btn-edti-delt :download-route="route('downloadCitaPdf', $item->id)" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
            </div>
        @endif
    </div>
</div>
