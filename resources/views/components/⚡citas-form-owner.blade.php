<?php

use Livewire\Component;
use App\Models\pet;
use App\Models\veterinary;
use Livewire\WithFileUploads;
use App\Models\cita;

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
        $this->validate([
            'id_pet' => 'required|exists:pets,id',
            'id_veterinary' => 'required|exists:veterinary,id',
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255',
            'hora_entrada' => 'required|date_format:H:i',
            'hora_salida' => 'required|date_format:H:i',
            'recipe_medico' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        $rutaRecipe = null;

        if ($this->recipe_medico) {
            $nombreOriginal = $this->recipe_medico->getClientOriginalName();
            $nombreSeguro = time() . '_' . str_replace(' ', '_', $nombreOriginal);
            $rutaRecipe = $this->recipe_medico->storeAs('recipes', $nombreSeguro, 'public');
        }

        cita::create([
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
        $this->reset(['id_pet', 'id_veterinary', 'fecha', 'motivo', 'hora_entrada', 'hora_salida', 'recipe_medico']);
        $this->dispatch('cita-creada', message: 'La cita se ha creado exitosamente.', type: 'success');
    }
};
?>

<div>
    <form wire:submit.prevent="save" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label for="id_pet" class="block text-sm font-semibold text-gray-700 mb-2">Mascota</label>
                <div class="relative">
                    <select wire:model="id_pet" id="id_pet" required
                        class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-white cursor-pointer">
                        <option value="">Selecciona tu mascota...</option>
                        @foreach ($mascotas as $mascota)
                            <option value="{{ $mascota->id }}">{{ $mascota->nombre }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="id_veterinary" class="block text-sm font-semibold text-gray-700 mb-2">Veterinario</label>
                <div class="relative">
                    <select wire:model="id_veterinary" name="id_veterinary" id="id_veterinary" required
                        class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-white cursor-pointer">
                        <option value="">Selecciona un especialista...</option>
                        @foreach ($veterinarios as $veterinario)
                            <option value="{{ $veterinario->id }}">
                                {{ $veterinario->nombre . ' ' . $veterinario->apellido . ' | ' . $veterinario->specialty->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha deseada</label>
                <input wire:model="fecha" type="date" name="fecha" id="fecha" required autocomplete="off"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
            </div>

            <div>
                <label for="motivo" class="block text-sm font-semibold text-gray-700 mb-2">Motivo de Consulta</label>
                <input wire:model="motivo" type="text" name="motivo" id="motivo" required autocomplete="off"
                    placeholder="Ej. Vacunación, Malestar..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all">
            </div>

            <div>
                <label for="hora_entrada" class="block text-sm font-semibold text-gray-700 mb-2">Hora de Entrada</label>
                <input wire:model="hora_entrada" type="time" name="hora_entrada" id="hora_entrada" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
            </div>

            <div>
                <label for="hora_salida" class="block text-sm font-semibold text-gray-700 mb-2">Hora de Salida
                    (Estimada)</label>
                <input wire:model="hora_salida" type="time" name="hora_salida" id="hora_salida" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all cursor-pointer">
            </div>

            <div class="col-span-1 md:col-span-2">
                <label for="recipe_medico" class="block text-sm font-semibold text-gray-700 mb-2">Adjuntar Récipe Médico
                    (Opcional)</label>
                <input wire:model="recipe_medico" type="file" name="recipe_medico" id="recipe_medico"
                    accept=".pdf,.jpg,.png"
                    class="block w-full text-sm text-slate-500
                        file:mr-4 file:py-2.5 file:px-4
                        file:rounded-lg file:border-0
                        file:text-sm file:font-semibold
                        file:bg-emerald-50 file:text-emerald-700
                        hover:file:bg-emerald-100
                        cursor-pointer border border-gray-300 rounded-lg focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500
                    " />
                <p class="mt-1 text-xs text-gray-500">Formatos permitidos: PDF, JPG, PNG.</p>
            </div>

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
