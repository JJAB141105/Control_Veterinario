<?php

use Livewire\Component;
use App\Models\vacuna;
use App\Models\Species;

new class extends Component {
    public $nombre;
    public $category_id;
    public $dosis;
    public $fecha;

    public function save()
    {
        $this->validate([
            'nombre' => 'required|min:5|max:45',
            'category_id' => 'required|exists:species,id',
            'dosis' => 'required|numeric|max:200|min:1',
            'fecha' => 'required|date|after:today',
        ]);

        vacuna::create([
            'nombre' => $this->nombre,
            'category_id' => $this->category_id,
            'dosis' => $this->dosis,
            'fecha' => $this->fecha,
        ]);

        $this->reset();
        $this->dispatch('vacuna-creada');
        $this->dispatch('alert', message: 'Vacuna creada correctamente', type: 'success');
    }

    public function with()
    {
        return [
            'species' => Species::all(),
        ];
    }
};
?>
<div
    class="px-4 border-violet-100 hover:border-violet-300 transition ease-in-out duration-300 shadow-xl shadow-violet-100 border-4 rounded-xl p-4 h-full w-full md:w-1/3">
    <div>

        <div class="mb-4">
            <h1 class="text-2xl font-bold">Registrar Vacuna</h1>
            <p class="text-sm text-gray-600">Formulario para registrar una vacuna</p>
        </div>

        <form wire:submit.prevent="save" novalidate>

            <div class="flex flex-col gap-2 w-full">
                <div class="col-span-1 md:col-span-2">
                    <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                    <input type="text" wire:model="nombre" id="nombre" placeholder="Nombre de la vacuna"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('nombre') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 @enderror"
                        autocomplete="off">
                    @error('nombre')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-2 w-full">
                    <label for="category_id"
                        class="block text-sm font-semibold w-1/2 text-gray-700 mb-2">Categoria</label>
                    <div x-data="{
                        open: false,
                        selectedName: '{{ $species->firstWhere('id', $category_id)?->nombre ?? 'Seleccionar categoria' }}',
                        selectedId: @entangle('category_id')
                    }" class="relative" @click.outside="open = false">
                        <button type="button" @click="open = !open"
                            class="w-full bg-white text-left flex justify-between items-center rounded-lg border px-4 py-2.5 outline-none transition-all shadow-sm
                            @error('category_id') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 hover:border-violet-300 @enderror">
                            <span x-text="selectedId ? selectedName : 'Seleccionar categoria'"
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
                                <div @click="selectedName = 'Seleccionar categoria'; selectedId = ''; open = false"
                                    class="px-4 py-3 hover:bg-violet-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                    <span class="font-medium group-hover:text-violet-700">Seleccionar categoria</span>
                                    <span x-show="!selectedId" class="text-violet-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                </div>
                                @foreach ($species as $especie)
                                    <div @click="selectedName = '{{ $especie->nombre }}'; selectedId = '{{ $especie->id }}'; open = false"
                                        class="px-4 py-3 hover:bg-violet-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span
                                            class="font-medium group-hover:text-violet-700">{{ $especie->nombre }}</span>
                                        <span x-show="selectedId == '{{ $especie->id }}'" class="text-violet-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @error('category_id')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>


                <div class="col-span-1 md:col-span-2">
                    <label for="dosis" class="block text-sm font-semibold text-gray-700 w-1/2 mb-2">Dosis (max
                        200)</label>
                    <input type="number" wire:model="dosis" id="dosis" placeholder="123" autocomplete="off"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('dosis') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 @enderror"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                if(this.value > 200) this.value = 200;">
                    @error('dosis')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                        Vencimiento</label>
                    <input type="date" wire:model="fecha" id="fecha" onclick="this.showPicker()"
                        class="w-full rounded-lg border pl-4 pr-4 py-2.5 text-gray-700 outline-none transition-all cursor-pointer
                        @error('fecha') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 @enderror">

                    <p id="fecha-error" class="text-red-500 text-xs mt-1 hidden"></p>
                    @error('fecha')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <x-btn-simple type="violet">Registrar</x-btn-simple>
            </div>
        </form>
    </div>
</div>


<script>
    (function() {
        const input = document.getElementById('nombre');
        if (!input) return;
        const sanitize = (value) => value.replace(/[^\p{L}\p{N} \-']/gu, '');

        input.addEventListener('input', (e) => {
            const sanitized = sanitize(e.target.value);
            if (sanitized !== e.target.value) {
                e.target.value = sanitized;
                e.target.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            }
        });
    })();
    (function() {
        const input = document.getElementById('fecha');
        const errorSpan = document.getElementById('fecha-error');

        if (!input || !errorSpan) return;

        input.addEventListener('input', (e) => {
            const today = new Date().toISOString().split('T')[0];
            const selectedDate = e.target.value;

            if (selectedDate && selectedDate <= today) {
                errorSpan.textContent = 'Minima fecha posible: 2 dias posterior a hoy';
                errorSpan.classList.remove('hidden');
                input.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                input.classList.remove('border-gray-300', 'focus:border-violet-500',
                    'focus:ring-violet-200');
                input.setCustomValidity('Fecha inválida');
            } else {
                errorSpan.classList.add('hidden');
                errorSpan.textContent = '';
                input.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                input.classList.add('border-gray-300', 'focus:border-violet-500', 'focus:ring-violet-200');
                input.setCustomValidity('');
            }
        });
    })();
</script>
