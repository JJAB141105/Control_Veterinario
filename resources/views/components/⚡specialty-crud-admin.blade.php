<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Specialty;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $name = '';
    public $description = '';

    protected $rules = [
        'name' => 'required|unique:specialties,name',
        'description' => 'nullable|string|max:255',
    ];

    protected $messages = [
        'name.required' => 'El nombre es obligatorio.',
        'name.unique' => 'Esta especialidad ya existe.',
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->validate();

        $exists = Specialty::whereRaw('LOWER(name) = ?', [strtolower($this->name)])->exists();

        if ($exists) {
            $this->addError('name', 'Esta especialidad ya existe (ignorando mayúsculas).');
            return;
        }

        Specialty::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        $this->reset(['name', 'description']);
        $this->dispatch('swal:modal', [
            'type' => 'success',
            'title' => 'Especialidad Creada',
            'text' => 'La especialidad se ha guardado correctamente.',
        ]);
    }

    public function delete($id)
    {
        $specialty = Specialty::find($id);
        if ($specialty) {
            $specialty->delete();
            $this->dispatch('swal:modal', [
                'type' => 'success',
                'title' => 'Especialidad Eliminada',
                'text' => 'La especialidad ha sido eliminada.',
            ]);
        }
    }

    public function with()
    {
        return [
            'specialties' => Specialty::query()
                ->when($this->search, function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%');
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
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b border-gray-100 pb-4">Gestión de Especialidades
        </h2>
        <div class="flex flex-col gap-4">

            <div class="w-full relative flex gap-2">
                <div class="relative w-full">
                    <input wire:model.live="search" type="text" placeholder="Buscar especialidad..."
                        class="w-full pl-4 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sky-200 focus:border-sky-500 outline-none transition-all text-gray-700" />
                </div>

                <div x-data="{ show: @entangle('search') }" x-show="show" x-transition.opacity.duration.500ms>
                    <button wire:click="limpiarFiltros" type="button"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-4 rounded-lg transition border border-gray-300 whitespace-nowrap">
                        Limpiar
                    </button>
                </div>
            </div>

            <form wire:submit.prevent="create" class="flex flex-col w-full gap-2 items-start">
                <div class="flex w-full gap-2">
                    <div class="grow w-full">
                        <input wire:model="name" type="text" placeholder="Nueva especialidad..."
                            class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-sky-200 focus:border-sky-500 outline-none transition-all text-gray-700 @error('name') border-red-500 ring-red-200 @else border-gray-300 @enderror" />
                        @error('name')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                        class="bg-sky-600 hover:bg-sky-700 text-white font-medium px-6 py-2.5 rounded-lg transition-colors shadow-sm whitespace-nowrap shrink-0 h-[46px]">
                        <i class="fa-solid fa-plus mr-1"></i> Agregar
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($specialties->isEmpty())
        <div
            class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
            <x-mensaje-defoult type="sky" mensaje="registrados.">especialidades</x-mensaje-defoult>
        </div>
    @else
        <div class="mt-4 overflow-x-auto rounded-xl border-2 border-sky-300 shadow-sm shadow-sky-100">
            <table class="w-full text-center border-collapse">
                <thead class="bg-sky-700 text-white sticky top-0 z-10 shadow-md">
                    <tr>
                        <th class="py-4 px-4 font-semibold text-left whitespace-nowrap">Nombre</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap w-32">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 bg-white">
                    @foreach ($specialties as $item)
                        <tr class="h-16 hover:bg-sky-50 transition-colors group">
                            <td class="px-4 py-3 text-left text-gray-700 font-medium whitespace-nowrap">
                                {{ $item->name }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex justify-center items-center">
                                    <button wire:click="delete({{ $item->id }})"
                                        wire:confirm="¿Estás seguro de que deseas eliminar esta especialidad?"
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
                {{ $specialties->links('pagination::pagination') }}
            </div>
        </div>
    @endif
</div>
