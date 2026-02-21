<?php
use App\Models\Species;
$species = Species::all();
?>
<x-dashowner>
    <section class="flex justify-center p-4 md:p-8">
        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">
            <div class="flex items-center justify-center mb-6">
                <h2 class="text-3xl font-bold text-emerald-500 text-center">Editar Mascota</h2>
            </div>

            <form class="flex flex-col gap-6" action="{{ route('updatePet', $pet->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="col-span-1">
                        <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                        <input type="text" name="nombre" id="nombre" placeholder="Ej. Pelusa" required
                            value="{{ $pet->nombre }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('nombre') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                        @error('nombre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-1">
                        <label for="edad" class="block text-sm font-semibold text-gray-700 mb-2">Edad (max
                            100)</label>
                        <input type="number" name="edad" id="edad" placeholder="123" required
                            value="{{ $pet->edad }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('edad') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                            if(this.value > 100) this.value = 100;">
                        @error('edad')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="genero" class="block text-sm font-semibold text-gray-700 mb-2">Género</label>
                            <div x-data="{
                                open: false,
                                selectedId: '{{ $pet->genero }}',
                                selectedName: '{{ $pet->genero }}'
                            }" class="relative" @click.outside="open = false">
                                <input type="hidden" name="genero" x-model="selectedId">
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
                                            <span class="font-medium group-hover:text-emerald-700">Seleccionar
                                                género</span>
                                            <span x-show="!selectedId" class="text-emerald-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        </div>
                                        @foreach (['Macho', 'Hembra'] as $genero)
                                            <div @click="selectedName = '{{ $genero }}'; selectedId = '{{ $genero }}'; open = false"
                                                class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                                <span
                                                    class="font-medium group-hover:text-emerald-700">{{ $genero }}</span>
                                                <span x-show="selectedId == '{{ $genero }}'"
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
                            @error('genero')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="especie_id"
                                class="block text-sm font-semibold text-gray-700 mb-2">Especie</label>
                            <div x-data="{
                                open: false,
                                selectedId: '{{ $pet->especie_id }}',
                                selectedName: '{{ $species->firstWhere('id', $pet->especie_id)?->nombre ?? 'Selecciona...' }}',
                            }" class="relative" @click.outside="open = false">
                                <input type="hidden" name="especie" x-model="selectedId">
                                <button type="button" @click="open = !open"
                                    class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                                    @error('especie') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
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
                            @error('especie')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>


                    <div class="col-span-1 md:col-span-2">
                        <label for="raza" class="block text-sm font-semibold text-gray-700 mb-2">Raza
                            (Opcional)</label>
                        <input type="text" name="raza" id="raza" placeholder="Ej. Pastor Alemán"
                            value="{{ $pet->raza }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('raza') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                        @error('raza')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="peso" class="block text-sm font-semibold text-gray-700 mb-2">Peso (kg)
                                (Opcional)</label>
                            <input type="number" name="peso" id="peso" placeholder="Ej. 12" step="0.1"
                                max="1000" value="{{ $pet->peso }}"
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
                            <input type="number" name="altura" id="altura" placeholder="Ej. 120"
                                max="200" value="{{ $pet->altura }}"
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

                    <div class="col-span-1 md:col-span-2">
                        <x-mensaje-instruc color="emerald"
                            mensaje="El peso debe ser menor a 1000 Kg y la altura debe ser mejor a 200 cm" />
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="padecimiento" class="block text-sm font-semibold text-gray-700 mb-2">Padecimientos
                            (Opcional)</label>
                        <textarea name="padecimiento" id="padecimiento" rows="2" placeholder="Ej. Ninguno"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all resize-none
                            @error('padecimiento') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">{{ $pet->padecimiento }}</textarea>
                        @error('padecimiento')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label for="fecha_nacimiento" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                            nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                            value="{{ $pet->fecha_nacimiento }}" onclick="this.showPicker()"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                            @error('fecha_nacimiento') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('fecha_nacimiento')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex flex-col-reverse md:flex-row items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                    <x-btn-simple href="{{ route('petMore', $pet->id) }}" type="slate">
                        Cancelar
                    </x-btn-simple>

                    <x-btn-simple type="emerald">
                        Editar Mascota
                    </x-btn-simple>
                </div>
            </form>
        </div>
    </section>
</x-dashowner>
