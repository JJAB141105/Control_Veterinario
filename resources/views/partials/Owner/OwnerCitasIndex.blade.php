@if ($citas->isEmpty())
    <div class="flex flex-col items-center justify-center py-16 text-gray-400 bg-gray-50/50">
        <x-mensaje-defoult type="emerald">No tienes citas registradas</x-mensaje-defoult>
    </div>
@else
    @foreach ($citas as $cita)
        <div class="p-5 border-b border-gray-100 hover:bg-emerald-50/30 transition-colors duration-200 last:border-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                {{-- Bloque Izquierdo: Fecha e Info --}}
                <div class="flex gap-5 items-start">
                    {{-- Caja de Fecha Estilizada --}}
                    @php
                        $colorFecha = match ($cita->estado) {
                            'Atendida' => 'bg-emerald-100 text-emerald-700',
                            'Cancelada' => 'bg-red-50 text-red-600',
                            default => 'bg-orange-50 text-orange-600', // Pendiente
                        };
                    @endphp

                    <div
                        class="flex flex-col items-center justify-center {{ $colorFecha }} rounded-2xl p-2 w-16 h-16 shadow-sm flex-shrink-0">
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider">{{ \Carbon\Carbon::parse($cita->fecha)->format('M') }}</span>
                        <span
                            class="text-2xl font-extrabold leading-none">{{ \Carbon\Carbon::parse($cita->fecha)->format('d') }}</span>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            @if ($cita->estado == 'Pendiente')
                                <span
                                    class="bg-orange-100 text-orange-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-orange-200 uppercase tracking-wide">
                                    Pendiente
                                </span>
                            @elseif ($cita->estado == 'Atendida')
                                <span
                                    class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-emerald-200 uppercase tracking-wide">
                                    Atendida
                                </span>
                            @elseif ($cita->estado == 'Cancelada')
                                <span
                                    class="bg-red-100 text-red-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-red-200 uppercase tracking-wide">
                                    Cancelada
                                </span>
                            @endif

                            <span
                                class="text-xs font-medium text-gray-400 bg-gray-100 px-2 py-0.5 rounded-md flex items-center gap-1">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                {{ \Carbon\Carbon::parse($cita->hora_entrada)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($cita->hora_salida)->format('H:i') }}
                            </span>
                        </div>

                        <h3 class="font-bold text-gray-800 text-lg leading-tight mb-1">{{ $cita->motivo }}</h3>

                        <p class="text-sm text-gray-500 flex items-center gap-3">
                            <span class="flex items-center gap-1.5 hover:text-emerald-600 transition-colors">
                                <i class="fa-solid fa-user-doctor text-emerald-500"></i>
                                {{ $cita->veterinary->nombre }}
                            </span>
                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                            <span class="flex items-center gap-1.5 font-medium text-gray-700">
                                <i class="fa-solid fa-paw text-emerald-400"></i>
                                {{ $cita->pet->nombre }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 sm:border-l sm:border-gray-100 sm:pl-4">
                    @if ($cita->recipe_medico)
                        <a href="{{ Storage::url($cita->recipe_medico) }}" target="_blank"
                            class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-800 transition-colors text-xs font-bold group"
                            title="Ver Receta">
                            <span>Receta</span>
                            <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </a>
                    @endif

                    <div class="scale-90 origin-right">
                        <x-btn-edti-delt :edit-route="route('editCitaOwner', $cita->id)" />
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
