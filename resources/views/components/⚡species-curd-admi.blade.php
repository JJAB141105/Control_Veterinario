<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Species;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $nombre = '';

    protected $rules = [
        'nombre' => 'required|unique:species,nombre',
    ];

    protected $messages = [
        'nombre.required' => 'El nombre es obligatorio.',
        'nombre.unique' => 'Esta especie ya existe.',
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->validate();

        $exists = Species::whereRaw('LOWER(nombre) = ?', [strtolower($this->nombre)])->exists();

        if ($exists) {
            $this->addError('nombre', 'Esta especie ya existe (ignorando mayúsculas).');
            return;
        }

        Species::create([
            'nombre' => $this->nombre,
        ]);

        $this->reset(['nombre']);
        $this->dispatch('swal:modal', [
            'type' => 'success',
            'title' => 'Especie Creada',
            'text' => 'La especie se ha guardado correctamente.',
        ]);
    }

    public function delete($id)
    {
        $species = Species::find($id);
        if ($species) {
            $species->delete();
            $this->dispatch('swal:modal', [
                'type' => 'success',
                'title' => 'Especie Eliminada',
                'text' => 'La especie ha sido eliminada.',
            ]);
        }
    }

    public function with()
    {
        return [
            'species' => Species::query()
                ->when($this->search, function ($query) {
                    $query->where('nombre', 'like', '%' . $this->search . '%');
                })
                ->orderBy('created_at', 'desc')
                ->paginate(5),
        ];
    }
    public function search()
    {
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->reset(['search']);
        $this->resetPage();
    }
};
?>
<div>
    <div class="w-full mb-2 p-2">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b border-gray-100 pb-4">Gestión de Especies</h2>
        <div class="flex flex-col gap-4">

            <div class="w-full relative flex gap-2">
                <div class="relative w-full">
                    <input wire:model.live="search" type="text" placeholder="Buscar especie..."
                        class="w-full pl-4 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-none transition-all text-gray-700" />
                </div>

                <div x-data="{ show: @entangle('search') }" x-show="show" x-transition.opacity.duration.500ms>
                    <button wire:click="limpiarFiltros" type="button"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-4 rounded-lg transition border border-gray-300 whitespace-nowrap">
                        Limpiar
                    </button>
                </div>
            </div>

            <form wire:submit.prevent="create" class="flex w-full gap-2 items-start">
                <div class="grow w-full">
                    <input wire:model="nombre" type="text" placeholder="Nueva especie..."
                        class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-none transition-all text-gray-700 @error('nombre') border-red-500 ring-red-200 @else border-gray-300 @enderror" />
                    @error('nombre')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-2.5 rounded-lg transition-colors shadow-sm whitespace-nowrap shrink-0">
                    <i class="fa-solid fa-plus mr-1"></i> Agregar
                </button>
            </form>
        </div>
    </div>

    @if ($species->isEmpty())
        <div
            class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
            <x-mensaje-defoult type="emerald" mensaje="registrados.">especies</x-mensaje-defoult>
        </div>
    @else
        <div class="mt-4 overflow-x-auto rounded-xl border-2 border-emerald-300 shadow-sm shadow-emerald-100">
            <table class="w-full text-center border-collapse">
                <thead class="bg-emerald-700 text-white sticky top-0 z-10 shadow-md">
                    <tr>
                        <th class="py-4 px-4 font-semibold text-left whitespace-nowrap">Nombre de la Especie</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap w-32">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100 bg-white">
                    @foreach ($species as $item)
                        <tr class="h-16 hover:bg-emerald-50 transition-colors group">
                            <td class="px-4 py-3 text-left text-gray-700 font-medium whitespace-nowrap">
                                {{ $item->nombre }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex justify-center items-center">
                                    <button wire:click="delete({{ $item->id }})"
                                        wire:confirm="¿Estás seguro de que deseas eliminar esta especie?"
                                        class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-full transition-colors flex items-center justify-center"
                                        title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 pb-4 mt-4">
                {{ $species->links('pagination::pagination') }}
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('swal:modal', (data) => {
            Swal.fire({
                title: data[0].title,
                text: data[0].text,
                icon: data[0].type,
                confirmButtonColor: '#059669',
            });
        });
    });
</script>
