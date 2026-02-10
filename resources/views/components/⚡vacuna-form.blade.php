<?php

use Livewire\Component;
use App\Models\vacuna;
use App\Models\species;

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
            'fecha' => 'required|date',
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
            'species' => species::all(),
        ];
    }
};
?>
<div
    class="px-4 border-violet-100 hover:border-violet-300 transition ease-in-out duration-300 shadow-xl shadow-violet-100 border-4 rounded-xl p-4 h-full w-full md:w-1/3">

    <div class="mb-4">
        <h1 class="text-2xl font-bold">Registrar Vacuna</h1>
        <p class="text-sm text-gray-600">Formulario para registrar una vacuna</p>
    </div>

    <form wire:submit.prevent="save">

        <div class="flex flex-col gap-2 w-full">
            <div class="col-span-1 md:col-span-2">
                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                <input type="text" wire:model="nombre" id="nombre" placeholder="Nombre de la vacuna"
                    class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                    required oninvalid="this.setCustomValidity('Ingrese un valor valido')"
                    oninput="this.setCustomValidity('')" autocomplete="off">

                <script>
                    (function(){
                        const input = document.getElementById('nombre');
                        if (!input) return;

                        // Permitimos letras Unicode, números, espacios, guion y apóstrofe
                        const sanitize = (value) => value.replace(/[^\p{L}\p{N} \-']/gu, '');

                        input.addEventListener('input', (e) => {
                            const sanitized = sanitize(e.target.value);
                            if (sanitized !== e.target.value) {
                                e.target.value = sanitized;
                                // Disparar evento input para que Livewire actualice el modelo
                                e.target.dispatchEvent(new Event('input', { bubbles: true }));
                            }
                        });
                    })();
                </script>
            </div>

            <div class="flex flex-col gap-2 w-full">
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Categoria</label>
                <select wire:model="category_id" id="category_id"
                    class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all">
                    <option value="">Seleccionar categoria</option>
                    @foreach ($species as $especie)
                        <option value="{{ $especie->id }}">{{ $especie->nombre }}</option>
                    @endforeach
                </select>
            </div>


            <div class="col-span-1 md:col-span-2">
                <label for="dosis" class="block text-sm font-semibold text-gray-700 mb-2">Dosis (max 200)</label>
                <input type="number" wire:model="dosis" id="dosis" placeholder="123" autocomplete="off"
                    class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                if(this.value > 200) this.value = 200;">
            </div>

            <div class="col-span-1 md:col-span-2">
                <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de
                    Vencimiento</label>
                <input type="date" wire:model="fecha" id="fecha" placeholder="Fecha de vencimiento"
                    class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                    required oninvalid="this.setCustomValidity('Seleccione una fecha posterior a hoy')"
                    oninput="this.setCustomValidity('')" autocomplete="off">

                <script>
                
                    // LEERME //

                    // Realmente no me gusta la logica de este script, si tienes otra idea la aplicas

                    (function(){
                        const input = document.getElementById('fecha');
                        if (!input) return;

                        input.addEventListener('input', (e) => {
                            const today = new Date().toISOString().split('T')[0];
                            if (e.target.value <= today) {
                                e.target.setCustomValidity('Seleccione una fecha posterior a hoy');
                            } else {
                                e.target.setCustomValidity('');
                            }
                        });
                    })();
                </script>
            </div>

            <x-btn-simple type="violet">Registrar</x-btn-simple>
        </div>
    </form>
</div>
