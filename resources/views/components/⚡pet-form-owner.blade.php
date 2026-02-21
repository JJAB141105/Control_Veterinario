<?php

use Livewire\Component;
use App\Models\Pet;
use App\Models\Species;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $nombre;
    public $edad;
    public $genero;
    public $especie_id;
    public $raza;
    public $peso;
    public $altura;
    public $padecimiento;
    public $fecha_nacimiento;

    public function save()
    {
        $this->validate([
            'nombre' => 'required|min:2|max:45|regex:/^[a-zA-Z\s]+$/',
            'edad' => 'required|numeric|min:0|max:100',
            'genero' => 'required|in:Macho,Hembra',
            'especie_id' => 'required|exists:species,id',
            'raza' => 'nullable|min:2|max:45|regex:/^[a-zA-Z\s]+$/',
            'peso' => 'nullable|numeric|min:0.1|max:1000',
            'altura' => 'nullable|numeric|min:1|max:200',
            'padecimiento' => 'nullable|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'fecha_nacimiento' => 'nullable|date|before_or_equal:today',
        ]);

        Pet::create([
            'owner_id' => Auth::guard('owner')->id(),
            'nombre' => $this->nombre,
            'edad' => $this->edad,
            'genero' => $this->genero,
            'especie_id' => $this->especie_id,
            'raza' => $this->raza,
            'peso' => $this->peso,
            'altura' => $this->altura,
            'padecimiento' => $this->padecimiento,
            'fecha_nacimiento' => $this->fecha_nacimiento,
        ]);

        $this->reset();
        $this->dispatch('mascota-registrada');
        $this->dispatch('alert', message: 'Mascota registrada correctamente', type: 'success');
    }

    public function with()
    {
        return [
            'species' => Species::all(),
        ];
    }
};
?>

<div class="w-full lg:w-2/3">

    <div
        class="bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

        <div class="mb-6 border-b border-gray-200 pb-2">
            <h2 class="text-xl md:text-2xl font-bold text-emerald-600">Registrar Mascota</h2>
            <span class="text-sm text-gray-600">Ingresa los datos de tu mascota</span>
        </div>

        <form wire:submit.prevent="save" novalidate autocomplete="off">

            <div class="flex flex-col gap-5">
                <div>
                    <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                    <input type="text" wire:model="nombre" id="nombre" placeholder="Ej. Pelusa" required
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('nombre') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                    @error('nombre')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label for="edad" class="block text-sm font-semibold text-gray-700 w-1/2 mb-2">Edad (max
                        100)</label>
                    <input type="number" wire:model="edad" id="edad" placeholder="123" autocomplete="off"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('edad') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                if(this.value > 100) this.value = 100;">
                    @error('edad')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="genero" class="block text-sm font-semibold text-gray-700 mb-2">Género</label>
                        <div x-data="{
                            open: false,
                            selectedName: @entangle('genero'),
                            selectedId: @entangle('genero')
                        }" class="relative" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                                @error('genero') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 hover:border-emerald-300 @enderror">
                                <span x-text="selectedId ? selectedName : 'Seleccionar género'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-700': selectedId }"></span>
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
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto custom-scrollbar ring-1 ring-black ring-opacity-5"
                                style="display: none;">

                                <div class="py-1">
                                    <div @click="selectedName = 'Seleccionar género'; selectedId = ''; open = false"
                                        class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span class="font-medium group-hover:text-emerald-700">Seleccionar género</span>
                                        <span x-show="!selectedId" class="text-emerald-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>
                                    @foreach (['Macho', 'Hembra'] as $genero)
                                        <div @click="selectedName = '{{ $genero }}'; selectedId = '{{ $genero }}'; open = false"
                                            class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span
                                                class="font-medium group-hover:text-emerald-700">{{ $genero }}</span>
                                            <span x-show="selectedId == '{{ $genero }}'" class="text-emerald-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('genero')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="especie_id" class="block text-sm font-semibold text-gray-700 mb-2">Especie</label>
                        <div x-data="{
                            open: false,
                            selectedId: @entangle('especie_id'),
                            selectedName: '{{ $species->firstWhere('id', $especie_id)?->nombre ?? 'Selecciona...' }}',
                        }" class="relative" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                                @error('especie_id') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 hover:border-emerald-300 @enderror">
                                <span x-text="selectedId ? selectedName : 'Selecciona...'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-700': selectedId }"></span>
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
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5"
                                style="display: none;">
                                <div class="py-1">
                                    @foreach ($species as $specie)
                                        <div @click="selectedId = '{{ $specie->id }}'; selectedName = '{{ $specie->nombre }}'; open = false"
                                            class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                            <span
                                                class="font-medium group-hover:text-emerald-700">{{ $specie->nombre }}</span>
                                            <span x-show="selectedId == '{{ $specie->id }}'"
                                                class="text-emerald-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('especie_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>


                <div>
                    <label for="raza" class="block text-sm font-semibold text-gray-700 mb-2">Raza
                        (Opcional)</label>
                    <input type="text" wire:model="raza" id="raza" placeholder="Ej. Pastor Alemán"
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('raza') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                    @error('raza')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="peso" class="block text-sm font-semibold text-gray-700 mb-2">Peso (kg)
                            (Opcional)</label>
                        <input type="number" wire:model="peso" id="peso" placeholder="Ej. 12" step="0.1"
                            max="1000"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('peso') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                if(this.value > 1000) this.value = 1000;">
                        @error('peso')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="altura" class="block text-sm font-semibold text-gray-700 mb-2">Altura
                            (cm) (Opcional)</label>
                        <input type="number" wire:model="altura" id="altura" placeholder="Ej. 120"
                            max="200"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('altura') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                if(this.value > 200) this.value = 200;">
                        @error('altura')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <x-mensaje-instruc color="emerald"
                        mensaje="El peso debe ser menor a 1000 Kg y la altura debe ser mejor a 200 cm" />
                </div>
                <div>
                    <label for="padecimiento" class="block text-sm font-semibold text-gray-700 mb-2">Padecimientos
                        (Opcional)</label>
                    <textarea wire:model="padecimiento" id="padecimiento" rows="2" placeholder="Ej. Ninguno"
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all resize-none
                        @error('padecimiento') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"></textarea>
                    @error('padecimiento')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fecha_nacimiento" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                        nacimiento</label>
                    <input type="date" wire:model="fecha_nacimiento" id="fecha_nacimiento"
                        onclick="this.showPicker()"
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                        @error('fecha_nacimiento') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                    @error('fecha_nacimiento')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div
                class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                <button type="reset" wire:click="reset"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-lg border border-gray-300 text-gray-600 font-bold hover:bg-gray-50 transition-colors">
                    Limpiar
                </button>
                <div class="w-full sm:w-auto">
                    <x-btn-simple type="emerald" class="w-full justify-center">Registrar</x-btn-simple>
                </div>
            </div>

        </form>

    </div>

</div>
