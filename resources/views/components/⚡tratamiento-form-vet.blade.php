<?php

use Livewire\Component;
use App\Models\cita;
use App\Models\vacuna;
use App\Models\veterinary;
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
            'enfermedad' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|string',
            'vacuna_id' => 'nullable|exists:vacuna,id',
            'descripcion' => 'required|string',
        ]);

        $tratamiento = Tratamiento::create([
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
    <div
        class="mb-6 border-b border-gray-100 pb-2 flex items-center gap-2 text-black-600 font-bold uppercase tracking-wider text-sm">
        <x-svg type="create" color="black" />
        Nuevo Registro Médico
    </div>

    <form wire:submit.prevent="save" class="space-y-6" autocomplete="off">
        @csrf
        @php
            $oldCitaId = old('id_cita');
            $oldCitaName = 'Seleccione la cita...';
            if ($oldCitaId) {
                $c = $citas->firstWhere('id', $oldCitaId);
                if ($c) {
                    $oldCitaName = $c->pet->nombre . ' - ' . $c->motivo . ' Dueño: (' . $c->owner->nombre . ')';
                }
            }

            $oldEstado = old('estado');
            $oldEstadoName = $oldEstado ?: 'Seleccione el estado...';

            $oldVacunaId = old('vacuna_id');
            $oldVacunaName = 'Seleccione la vacuna...';
            if ($oldVacunaId) {
                $v = $vacunas->firstWhere('id', $oldVacunaId);
                if ($v) {
                    $oldVacunaName = $v->nombre . ' - ' . $v->category->nombre;
                }
            } elseif ($oldVacunaId === null && session()->has('errors')) {
            }
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="md:col-span-2">
                <label for="id_cita" class="block text-sm font-semibold text-gray-700 mb-2">Cita Asociada
                    (Mascota -
                    Motivo)</label>
                <div x-data="{ open: false, selectedId: '{{ $oldCitaId }}', selectedName: '{{ $oldCitaName }}' }" class="relative" @click.outside="open = false">
                    <input wire:model="id_cita" type="hidden" name="id_cita" x-model="selectedId">
                    <button type="button" @click="open = !open"
                        class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                                @error('id_cita') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                        <span x-text="selectedName"
                            :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                            :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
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
                            @forelse ($citas as $cita)
                                @if ($cita->estado == 'Pendiente' && $cita->veterinary->id == Auth::user()->id)
                                    <div @click="selectedId = '{{ $cita->id }}'; selectedName = '{{ $cita->pet->nombre }} - {{ $cita->motivo }} Dueño: ({{ $cita->owner->nombre }})'; open = false; $wire.set('id_cita', '{{ $cita->id }}')"
                                        class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span class="font-medium group-hover:text-red-700">
                                            {{ $cita->pet->nombre }} - {{ $cita->motivo }}
                                            <span class="text-sm text-gray-500">Dueño:
                                                ({{ $cita->owner->nombre }})
                                            </span>
                                        </span>
                                        <span x-show="selectedId == '{{ $cita->id }}'" class="text-red-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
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
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="enfermedad" class="block text-sm font-semibold text-gray-700 mb-2">Diagnóstico /
                    Enfermedad</label>
                <input type="text" wire:model="enfermedad" name="enfermedad" id="enfermedad"
                    placeholder="Ej. Infección cutánea" value="{{ old('enfermedad') }}"
                    class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('enfermedad') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                @error('enfermedad')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="fecha_inicio" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                    Inicio</label>
                <input type="date" wire:model="fecha_inicio" name="fecha_inicio" id="fecha_inicio"
                    value="{{ old('fecha_inicio', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                    onclick="this.showPicker()"
                    x-on:change="document.getElementById('fecha_fin').min = $event.target.value; if(document.getElementById('fecha_fin').value < $event.target.value) document.getElementById('fecha_fin').value = $event.target.value"
                    class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                            @error('fecha_inicio') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                @error('fecha_inicio')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="fecha_fin" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                    Finalización</label>
                <input type="date" wire:model="fecha_fin" name="fecha_fin" id="fecha_fin"
                    value="{{ old('fecha_fin') }}" min="{{ date('Y-m-d') }}" onclick="this.showPicker()"
                    class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                            @error('fecha_fin') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                @error('fecha_fin')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado
                        Inicial</label>
                    <div x-data="{ open: false, selectedId: '{{ $oldEstado }}', selectedName: '{{ $oldEstadoName }}' }" class="relative" @click.outside="open = false">
                        <input wire:model="estado" type="hidden" name="estado" x-model="selectedId">
                        <button type="button" @click="open = !open"
                            class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                                    @error('estado') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                            <span x-text="selectedName"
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
                                <div @click="selectedId = 'En proceso'; selectedName = 'En proceso'; open = false; $wire.set('estado', 'En proceso')"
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
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label for="vacuna_id" class="block text-sm font-semibold text-gray-700 mb-2">Vacuna
                        (Opcional)</label>
                    <div x-data="{ open: false, selectedId: '{{ $oldVacunaId }}', selectedName: '{{ $oldVacunaName }}' }" class="relative" @click.outside="open = false">
                        <input wire:model="vacuna_id" type="hidden" name="vacuna_id" x-model="selectedId">
                        <button type="button" @click="open = !open"
                            class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                                    @error('vacuna_id') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">
                            <span x-text="selectedName"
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
                                <div @click="selectedId = ''; selectedName = 'Ninguna'; open = false; $wire.set('vacuna_id', null)"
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
                                    @if ($vacuna->dosis > 0)
                                        <div @click="selectedId = '{{ $vacuna->id }}'; selectedName = '{{ $vacuna->nombre }} - {{ $vacuna->category->nombre }}'; open = false; $wire.set('vacuna_id', '{{ $vacuna->id }}')"
                                            class="px-4 py-3 hover:bg-red-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span class="font-medium group-hover:text-red-700">
                                                {{ $vacuna->nombre }} - {{ $vacuna->category->nombre }}
                                            </span>
                                            <span x-show="selectedId == '{{ $vacuna->id }}'" class="text-red-600">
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
                    @error('vacuna_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="md:col-span-2">
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción y
                    Medicación</label>
                <textarea wire:model="descripcion" name="descripcion" id="descripcion" rows="4"
                    placeholder="Detalles del tratamiento y dosis..."
                    class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('descripcion') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 @enderror">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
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
            <x-btn-simple type="red">
                Guardar Tratamiento
            </x-btn-simple>
        </div>
    </form>

</div>
