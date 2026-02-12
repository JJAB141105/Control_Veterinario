 <x-dashowner>
     <div class="flex justify-center p-4 md:p-8">

         <div
             class="w-full max-w-4xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

             <div class="mb-6 border-b border-gray-100 pb-4">
                 <h1 class="text-2xl font-bold text-gray-800">Editar Cita</h1>
                 <div class="col-span-1 md:col-span-2 flex items-center gap-2">
                     <span class="block text-lg font-semibold text-gray-500">Estado</span>
                     @if ($cita->estado == 'Pendiente')
                         <span
                             class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-sm font-bold border border-orange-200">
                             Pendiente
                         </span>
                     @elseif ($cita->estado == 'Atendida')
                         <span
                             class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-sm font-bold border border-emerald-200">
                             Atendida
                         </span>
                     @elseif ($cita->estado == 'Cancelada')
                         <span
                             class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-sm font-bold border border-red-200">
                             Cancelada
                         </span>
                     @endif
                 </div>
                 <p class="text-sm text-gray-500 mt-1">Actualiza la información de la consulta programada.</p>
             </div>

             <form action="{{ route('updateCitaOwner', $cita->id) }}" method="POST" enctype="multipart/form-data"
                 class="space-y-6">
                 @csrf
                 @method('PUT')

                 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                     <div>
                         <label for="id_pet" class="block text-sm font-semibold text-gray-700 mb-2">Mascota</label>
                         <div>
                             <select name="id_pet" id="id_pet" required
                                 class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-white"
                                 oninvalid="this.setCustomValidity('Debe seleccionar la mascota')"
                                 oninput="this.setCustomValidity('')">
                                 @foreach ($mascotas as $mascota)
                                     <option value="{{ $mascota->id }}"
                                         {{ $cita->id_pet == $mascota->id ? 'selected' : '' }}>
                                         {{ $mascota->nombre }}
                                     </option>
                                 @endforeach
                             </select>
                             <div
                                 class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                         d="M19 9l-7 7-7-7"></path>
                                 </svg>
                             </div>
                         </div>
                     </div>

                     <div>
                         <label for="id_veterinary"
                             class="block text-sm font-semibold text-gray-700 mb-2">Veterinario</label>
                         <div class=>
                             <select name="id_veterinary" id="id_veterinary" required
                                 class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-white"
                                 oninvalid="this.setCustomValidity('Debe seleccionar el veterinario')"
                                 oninput="this.setCustomValidity('')">

                                 @foreach ($veterinarios as $veterinario)
                                     <option value="{{ $veterinario->id }}"
                                         {{ $cita->id_veterinary == $veterinario->id ? 'selected' : '' }}>
                                         {{ $veterinario->nombre . ' ' . $veterinario->apellido . ' | ' . $veterinario->specialty->name }}
                                     </option>
                                 @endforeach
                             </select>
                         </div>
                     </div>

                     <div>
                         <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha</label>
                         <input type="date" name="fecha" id="fecha" value="{{ $cita->fecha }}" required
                             min="{{ date('Y-m-d') }}"
                             class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
                     </div>

                     <div class="grid grid-cols-2 gap-4">
                         <div>
                             <label for="hora_entrada"
                                 class="block text-sm font-semibold text-gray-700 mb-2">Entrada</label>
                             <input type="time" name="hora_entrada" id="hora_entrada"
                                 value="{{ $cita->hora_entrada }}" required step="900" min="06:00" max="18:00"
                                 class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
                         </div>
                         <div>
                             <label for="hora_salida"
                                 class="block text-sm font-semibold text-gray-700 mb-2">Salida</label>
                             <input type="time" name="hora_salida" id="hora_salida" value="{{ $cita->hora_salida }}"
                                 required step="900" min="06:00" max="18:00"
                                 class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
                         </div>
                     </div>

                     <div class="col-span-1 md:col-span-2">
                         <label for="motivo" class="block text-sm font-semibold text-gray-700 mb-2">Motivo de
                             Consulta</label>
                         <textarea name="motivo" id="motivo" rows="3" required
                             class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all resize-none">{{ $cita->motivo }}</textarea>
                     </div>

                     <div class="col-span-1 md:col-span-2">
                         <label for="recipe_medico" class="block text-sm font-semibold text-gray-700 mb-2">Actualizar
                             Récipe Médico (Opcional)</label>
                         <input type="file" name="recipe_medico" id="recipe_medico"
                             class="block w-full text-sm text-slate-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-semibold
                                file:bg-emerald-50 file:text-emerald-700
                                hover:file:bg-emerald-100
                                cursor-pointer border border-gray-300 rounded-lg focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" />
                         @if ($cita->recipe_medico)
                             <p class="text-xs text-emerald-500 mt-2">Archivo actual:
                                 {{ basename($cita->recipe_medico) }}</p>
                         @endif
                     </div>

                 </div>

                 <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                     <x-btn-simple href="{{ url()->previous() }}" type="slate"> Regresar </x-btn-simple>

                     <x-btn-simple type="emerald" class="{{ $cita->estado != 'Pendiente' ? 'hidden' : '' }}"> Actualizar Cita </x-btn-simple>
                 </div>

             </form>
         </div>
     </div>

 </x-dashowner>
