<?php

use Livewire\Component;
use App\Models\cita;
use App\Models\vacuna;
use App\Models\Tratamiento;
use App\Mail\alertaTratamiento;
use Illuminate\Support\Facades\Mail;

new class extends Component {
    public $citas;
    public $vacunas;

    public $id_cita;
    public $enfermedad;
    public $fecha_inicio;
    public $fecha_fin;
    public $estado;
    public $vacuna_id;
    public $descripcion;

    public function mount()
    {
        $this->citas = cita::with(['pet', 'owner'])->get();
        $this->vacunas = vacuna::with('category')->get();
        $this->fecha_inicio = date('Y-m-d');
    }

    public function save()
    {
        $this->validate([
            'id_cita' => 'required|exists:citas,id',
            'enfermedad' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|string',
            'vacuna_id' => 'nullable|exists:vacuna,id',
            'descripcion' => 'required|string|regex:/^[a-zA-Z\s]+$/',
        ]);

        Tratamiento::create([
            'id_cita' => $this->id_cita,
            'enfermedad' => $this->enfermedad,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'estado' => $this->estado,
            'vacuna_id' => $this->vacuna_id ?: null,
            'descripcion' => $this->descripcion,
        ]);

        Mail::to($tratamiento->cita->owner->correo)->send(new alertaTratamiento($tratamiento));

        $this->reset(['id_cita', 'enfermedad', 'fecha_fin', 'estado', 'vacuna_id', 'descripcion']);
        $this->fecha_inicio = date('Y-m-d');

        $this->dispatch('tratamiento-creado');
        $this->dispatch('alert', message: 'Tratamiento creado correctamente', type: 'success');
    }
};
?>

<div>
    <div x-show="showForm" x-collapse.duration.800ms x-transition.opacity.duration.800ms
        class="mb-8 md:p-6 p-2 bg-white rounded-xl md:border-4 md:border-red-100 md:shadow-inner">
        <div
            class="mb-6 border-b border-gray-100 pb-2 flex items-center gap-2 text-black-600 font-bold uppercase tracking-wider text-sm">
            <x-svg type="create" color="black" />
            Nuevo Registro Médico
        </div>

        <form wire:submit.prevent="save" class="space-y-6" novalidate>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="md:col-span-2">
                    <div x-data="{ open: false, selectedName: 'Seleccione una opción', selectedId: @entangle('id_cita') }" class="relative" @click.outside="open = false">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cita Asociada
                            (Mascota - Dueño)</label>

                        <button type="button" @click="open = !open"
                            class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                            @error('id_cita') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                            <span x-text="selectedId ? $refs['cita_' + selectedId].innerText : 'Seleccione una opción'"
                                :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                            <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="hidden">
                            @foreach ($citas as $cita)
                                <span x-ref="cita_{{ $cita->id }}">{{ $cita->pet->nombre }} -
                                    {{ $cita->owner->nombre }}</span>
                            @endforeach
                        </div>

                        <div x-show="open" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5">

                            <div class="py-1">
                                @forelse ($citas as $cita)
                                    @if ($cita->estado == 'Pendiente')
                                        <div @click="selectedId = '{{ $cita->id }}'; open = false"
                                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span class="font-medium group-hover:text-red-700">{{ $cita->pet->nombre }}
                                                - Dueño: ({{ $cita->owner->nombre }})</span>
                                            <span x-show="selectedId == '{{ $cita->id }}'" class="text-red-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    @else
                                        <div class="px-4 py-3 text-gray-400 italic text-center">No hay citas
                                            registradas
                                        </div>
                                    @endif
                                @empty
                                    <div class="px-4 py-3 text-gray-400 italic text-center">No hay citas
                                        registradas
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @error('id_cita')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="enfermedad" class="block text-sm font-semibold text-gray-700 mb-2">Diagnóstico /
                        Enfermedad</label>
                    <input type="text" wire:model="enfermedad" id="enfermedad" placeholder="Ej. Infección cutánea"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('enfermedad') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror"
                        autocomplete="off">
                    @error('enfermedad')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="fecha_inicio" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                        Inicio</label>
                    <input type="date" wire:model="fecha_inicio" id="fecha_inicio" min="{{ date('Y-m-d') }}"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('fecha_inicio') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                    @error('fecha_inicio')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="fecha_fin" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                        Finalización</label>
                    <input type="date" wire:model="fecha_fin" id="fecha_fin"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('fecha_fin') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                    @error('fecha_fin')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado
                            Inicial</label>
                        <div x-data="{ open: false, selectedName: 'Seleccione una opción', selectedId: @entangle('estado') }" class="relative" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                                @error('estado') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                                <span x-text="selectedId ? selectedId : 'Seleccione una opción'"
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
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5">

                                <div class="py-1">
                                    <div @click="selectedId = 'En proceso'; open = false"
                                        class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span class="font-medium group-hover:text-red-700">En proceso</span>
                                        <span x-show="selectedId == 'En proceso'" class="text-red-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('estado')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="vacuna_id" class="block text-sm font-semibold text-gray-700 mb-2">Vacuna
                            (Opcional)</label>
                        <div x-data="{ open: false, selectedName: 'Seleccione una opción', selectedId: @entangle('vacuna_id') }" class="relative" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all shadow-sm hover:border-red-300">
                                <span
                                    x-text="selectedId ? $refs['vacuna_' + selectedId].innerText : 'Seleccione una opción'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="hidden">
                                @foreach ($vacunas as $vacuna)
                                    <span x-ref="vacuna_{{ $vacuna->id }}">{{ $vacuna->nombre }} -
                                        {{ $vacuna->category->nombre }} | Cantidad {{ $vacuna->dosis }}</span>
                                @endforeach
                            </div>

                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5">

                                <div class="py-1">
                                    <div @click="selectedId = ''; open = false"
                                        class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span class="font-medium group-hover:text-red-700">Ninguna</span>
                                        <span x-show="selectedId == ''" class="text-red-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>
                                    @foreach ($vacunas as $vacuna)
                                        @if ($vacuna->dosis > 0 && $vacuna->fecha > date('Y-m-d'))
                                            <div @click="selectedId = '{{ $vacuna->id }}'; open = false"
                                                class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                                <span
                                                    class="font-medium group-hover:text-red-700">{{ $vacuna->nombre }}
                                                    -
                                                    {{ $vacuna->category->nombre }} | Cantidad
                                                    {{ $vacuna->dosis }}</span>
                                                <span x-show="selectedId == '{{ $vacuna->id }}'"
                                                    class="text-red-600">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="md:col-span-2">
                    <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción y
                        Medicación</label>
                    <textarea wire:model="descripcion" id="descripcion" rows="4" placeholder="Detalles del tratamiento y dosis..."
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('descripcion') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-red-400 focus:ring-2 focus:ring-red-100 @enderror"></textarea>
                    @error('descripcion')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div>
                <x-mensaje-instruc color="red"
                    mensaje="Al asignar un tratamiento el estado de la cita cambiara automaticamente a 'Atendida'" />
            </div>

            <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                <button type="button" @click="showForm = false"
                    class="hover:bg-slate-100 border-2 border-slate-300 text-black font-bold py-2 px-4 rounded-lg transition inline-block text-center">
                    Cancelar
                </button>
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center shadow-md shadow-red-200">
                    Guardar Tratamiento
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function() {
        const input = document.getElementById('descripcion');
        const input2 = document.getElementById('enfermedad');
        const fechaInicio = document.getElementById('fecha_inicio');
        const fechaFin = document.getElementById('fecha_fin');

        const sanitize = (value) => value.replace(/[^\p{L} \-']/gu, '');

        if (input) {
            input.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }

        if (input2) {
            input2.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }

        if (fechaInicio && fechaFin) {
            // Set initial min for fecha_fin
            if (fechaInicio.value) {
                fechaFin.min = fechaInicio.value;
            }

            fechaInicio.addEventListener('change', function() {
                fechaFin.min = this.value;
                if (fechaFin.value && fechaFin.value < this.value) {
                    fechaFin.value = this.value;
                    // Trigger input event for Livewire updates if needed
                    fechaFin.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }
    })();
</script>
