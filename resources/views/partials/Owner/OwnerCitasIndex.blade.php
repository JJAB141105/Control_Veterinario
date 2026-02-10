@if ($citas->isEmpty())
    <div
        class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
        <x-mensaje-defoult type="emerald">Citas</x-mensaje-defoult>
    </div>
@else
    @foreach ($citas as $cita)
        <div class="p-5 border-b border-gray-200">
            <div class="flex items-start justify-between">
                <div class="flex gap-4">
                    <div
                        class="flex flex-col items-center justify-center bg-gray-100 rounded-lg p-2 w-16 h-16 text-center">
                        @if ($cita->estado == 'Pendiente')
                            <span
                                class="text-xs text-gray-500 font-bold uppercase">{{ \Carbon\Carbon::parse($cita->fecha)->format('M') }}</span>
                            <span
                                class="text-xl font-bold text-gray-600">{{ \Carbon\Carbon::parse($cita->fecha)->format('d') }}</span>
                        @elseif($cita->estado == 'Atendida')
                            <span
                                class="text-xs text-emerald-700 font-bold uppercase">{{ \Carbon\Carbon::parse($cita->fecha)->format('M') }}</span>
                            <span
                                class="text-xl font-bold text-emerald-800">{{ \Carbon\Carbon::parse($cita->fecha)->format('d') }}</span>
                        @elseif($cita->estado == 'Cancelada')
                            <span
                                class="text-xs text-red-600 font-bold uppercase">{{ \Carbon\Carbon::parse($cita->fecha)->format('M') }}</span>
                            <span
                                class="text-xl font-bold text-red-700">{{ \Carbon\Carbon::parse($cita->fecha)->format('d') }}</span>
                        @endif

                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @if ($cita->estado == 'Pendiente')
                                <span
                                    class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide border border-yellow-200">
                                    Pendiente
                                </span>
                            @elseif ($cita->estado == 'Atendida')
                                <span
                                    class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide border border-green-200">
                                    Atendida
                                </span>
                            @elseif ($cita->estado == 'Cancelada')
                                <span
                                    class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide border border-red-200">
                                    Cancelada
                                </span>
                            @endif
                            <span class="text-xs text-gray-400 hidden sm:inline">•
                                {{ \Carbon\Carbon::parse($cita->hora_entrada)->format('H:i') }} -</span>
                            <span class="text-xs text-gray-400 hidden sm:inline">
                                {{ \Carbon\Carbon::parse($cita->hora_salida)->format('H:i') }}
                            </span>
                        </div>
                        <h3 class="font-bold text-gray-800">{{ $cita->motivo }}</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fa-solid fa-user-doctor text-zooteal mr-1"></i> {{ $cita->veterinary->nombre }}
                            <span class="mx-2 text-gray-300">|</span>
                            <strong class="text-emerald-800">{{ $cita->pet->nombre }}</strong>
                        </p>
                    </div>
                </div>

                <div class="text-right flex flex-row gap-1">

                    @if ($cita->recipe_medico)
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-400 hidden sm:inline">Receta médica:</span>
                            <a href="{{ Storage::url($cita->recipe_medico) }}" target="_blank"
                                class="text-xs text-emerald-600 font-bold hover:text-emerald-800 hover:underline">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    @endif
                    <x-btn-edti-delt :edit-route="route('editCitaOwner', $cita->id)" />
                </div>
            </div>
        </div>
    @endforeach
@endif
