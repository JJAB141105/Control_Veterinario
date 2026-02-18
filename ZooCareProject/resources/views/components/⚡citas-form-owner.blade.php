<?php

use Livewire\Component;
use App\Models\pet;
use App\Models\veterinary;
use Livewire\WithFileUploads;
use App\Models\cita;
use App\Mail\alertaCita;
use Illuminate\Support\Facades\Mail;

new class extends Component {
    use WithFileUploads;

    public $mascotas;
    public $veterinarios;

    public $id_pet = null;
    public $id_veterinary = null;
    public $fecha;
    public $motivo;
    public $hora_entrada;
    public $hora_salida;
    public $recipe_medico;

    public function mount()
    {
        $this->mascotas = pet::all();
        $this->veterinarios = veterinary::all();
    }
    public function save()
    {
        $citasAgendadas = Cita::whereDate('fecha', $this->fecha)->where('estado', '!=', 'Cancelada')->count();
        if ($citasAgendadas >= 8) {
            return redirect()->route('general.error')->with('error', 'Lo sentimos, Este dia ya se encuentra agendado');
        }
        $this->validate([
            'id_pet' => 'required|exists:pets,id',
            'id_veterinary' => 'required|exists:veterinary,id',
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255',
            'hora_entrada' => 'required|date_format:H:i',
            'hora_salida' => 'required|date_format:H:i|after:hora_entrada',
            'recipe_medico' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        $rutaRecipe = null;

        if ($this->recipe_medico) {
            $nombreOriginal = $this->recipe_medico->getClientOriginalName();
            $nombreSeguro = time() . '_' . str_replace(' ', '_', $nombreOriginal);
            $rutaRecipe = $this->recipe_medico->storeAs('recipes', $nombreSeguro, 'public');
        }

        $cita = cita::create([
            'id_owner' => auth()->user()->id,
            'id_pet' => $this->id_pet,
            'id_veterinary' => $this->id_veterinary,
            'fecha' => $this->fecha,
            'hora_entrada' => $this->hora_entrada,
            'hora_salida' => $this->hora_salida,
            'motivo' => $this->motivo,
            'recipe_medico' => $rutaRecipe,
            'estado' => 'Pendiente',
        ]);
        Mail::to($cita->veterinary->correo)->send(new alertaCita($cita));
        $this->reset(['id_pet', 'id_veterinary', 'fecha', 'motivo', 'hora_entrada', 'hora_salida', 'recipe_medico']);
        $this->dispatch('alert', message: 'Cita creada exitosamente', type: 'success');
    }
};
?>

<div>

    <form wire:submit="save" class="space-y-6" novalidate>
        @csrf

        <div class="w-full">
            <x-mensaje-instruc color="emerald"
                mensaje="Si sale un error de que ya hay citas agendadas en esa fecha, es porque se alcanzo el maximo de citas por dia"></x-mensaje-instruc>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ entrada: @entangle('hora_entrada') }">
            <div class="md:col-span-2">
                <label for="pet_id" class="block text-sm font-semibold text-gray-700 mb-2">Mascota</label>
                <div x-data="{ open: false, selectedName: 'Seleccione una opción', selectedId: @entangle('id_pet') }" class="relative" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                        class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                        @error('id_pet') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-emerald-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        <span x-text="selectedId ? $refs['pet_' + selectedId].innerText : 'Seleccione una opción'"
                            :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                            :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="hidden">
                        @foreach ($mascotas as $pet)
                            <span x-ref="pet_{{ $pet->id }}">{{ $pet->nombre }}
                                ({{ $pet->specie?->nombre ?? 'Sin especie' }})
                            </span>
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
                            @foreach ($mascotas as $pet)
                                <div @click="selectedId = '{{ $pet->id }}'; open = false"
                                    class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                    <span class="font-medium group-hover:text-emerald-700">{{ $pet->nombre }}
                                    </span>
                                    <span x-show="selectedId == '{{ $pet->id }}'" class="text-emerald-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @error('id_pet')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="pet_id" class="block text-sm font-semibold text-gray-700 mb-2">Veterinario</label>
                <div x-data="{ open: false, selectedName: 'Seleccione una opción', selectedId: @entangle('id_veterinary') }" class="relative" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                        class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all shadow-sm
                        @error('id_veterinary') border-red-500 ring-2 ring-red-200 @else border-gray-300 hover:border-emerald-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        <span x-text="selectedId ? $refs['pet_' + selectedId].innerText : 'Seleccione una opción'"
                            :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                            :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="hidden">
                        @foreach ($veterinarios as $veterinario)
                            <span x-ref="pet_{{ $veterinario->id }}">{{ $veterinario->nombre }}
                                ({{ $veterinario->specialty->name ?? 'Sin especialidad' }})
                            </span>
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
                            @foreach ($veterinarios as $veterinario)
                                <div @click="selectedId = '{{ $veterinario->id }}'; open = false"
                                    class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                    <span class="font-medium group-hover:text-emerald-700">{{ $veterinario->nombre }}
                                        ({{ $veterinario->specialty->name ?? 'Sin especialidad' }})
                                    </span>
                                    <span x-show="selectedId == '{{ $veterinario->id }}'" class="text-emerald-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @error('id_pet')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha deseada</label>
                <input wire:model="fecha" type="date" name="fecha" id="fecha" required autocomplete="off"
                    min="{{ date('Y-m-d') }}" onclick="this.showPicker()"
                    class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                    @error('fecha') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                    @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                @error('fecha')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="motivo" class="block text-sm font-semibold text-gray-700 mb-2">Motivo de
                    Consulta</label>
                <input wire:model="motivo" type="text" name="motivo" id="motivo" required autocomplete="off"
                    placeholder="Ej. Vacunación, Malestar..."
                    class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                    @error('motivo') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                    @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                @error('motivo')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="hora_entrada" class="block text-sm font-semibold text-gray-700 mb-2">
                    Hora de Entrada
                </label>
                <div class="relative">
                    <select wire:model="hora_entrada" name="hora_entrada" id="hora_entrada" required
                        class="w-full appearance-none rounded-lg border bg-white px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                        @error('hora_entrada') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        <option value="" disabled selected>Selecciona una hora...</option>

                        @php
                            $start = strtotime('06:00');
                            $end = strtotime('18:00');
                            $step = 1800;
                        @endphp

                        @for ($i = $start; $i <= $end; $i += $step)
                            <option value="{{ date('H:i', $i) }}">
                                {{ date('h:i A', $i) }} </option>
                        @endfor
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </div>
                </div>
                @error('hora_entrada')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="hora_salida" class="block text-sm font-semibold text-gray-700 mb-2">Hora de Salida
                    (Estimada)</label>
                <div class="relative">
                    <select wire:model="hora_salida" name="hora_salida" id="hora_salida" required
                        class="w-full appearance-none rounded-lg border bg-white px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                        @error('hora_salida') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        <option value="" disabled selected>Selecciona una hora...</option>

                        @php
                            $start = strtotime('06:00');
                            $end = strtotime('18:00');
                            $step = 1800;
                        @endphp

                        @for ($i = $start; $i <= $end; $i += $step)
                            <option value="{{ date('H:i', $i) }}"
                                x-bind:disabled="'{{ date('H:i', $i) }}' <= entrada">
                                {{ date('h:i A', $i) }} </option>
                        @endfor
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </div>
                </div>
                @error('hora_salida')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="col-span-1 md:col-span-2">
                <label for="recipe_medico" class="block text-sm font-semibold text-gray-700 mb-2">Adjuntar Récipe
                    Médico
                    (Opcional)</label>
                <input wire:model="recipe_medico" type="file" name="recipe_medico" id="recipe_medico"
                    accept=".pdf,.jpg,.png"
                    class="block w-full text-sm text-slate-500
                        file:mr-4 file:py-2.5 file:px-4
                        file:rounded-lg file:border-0
                        file:text-sm file:font-semibold
                        file:bg-emerald-50 file:text-emerald-700
                        hover:file:bg-emerald-100
                        cursor-pointer border rounded-lg focus:outline-none focus:ring-1
                        @error('recipe_medico') border-red-500 focus:border-red-500 focus:ring-red-500 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 @enderror
                    " />
                <p class="mt-1 text-xs text-gray-500">Formatos permitidos: PDF, JPG, PNG.</p>
                @error('recipe_medico')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div>
            <x-mensaje-instruc color="emerald"
                mensaje="Una vez creada la solicitud, debe esperar a que el veterinario confirme la cita (esto atraves de un correo)." />
        </div>

        <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
            <button type="reset"
                class="w-full md:w-auto text-center px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:text-gray-900 transition-colors duration-200">
                Limpiar
            </button>
            <div class="w-full md:w-auto">
                <x-btn-simple type="emerald" class="w-full justify-center">Crear Cita</x-btn-simple>
            </div>
        </div>
    </form>
</div>
