<?php

use Livewire\Component;
use App\Models\Pet;
use Livewire\Attributes\On;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;
    protected $listeners = ['mascota-registrada' => '$refresh'];

    #[On('deletePet')]
    public function deletePet($id)
    {
        $pet = Pet::find($id);

        if ($pet) {
            $pet->delete();
            $this->dispatch('eliminada-Pet', message: 'Mascota eliminada correctamente.', type: 'success');
        }
    }

    public function with()
    {
        return [
            'pet' => Pet::where('owner_id', auth()->guard('owner')->id())->paginate(5),
        ];
    }
};
?>

<div>
    @if ($pet->isEmpty())
        <x-mensaje-defoult type="emerald">
            No tienes mascotas registradas
        </x-mensaje-defoult>
    @else
        <div class="flex flex-col gap-3">
            @foreach ($pet as $mascota)
                @php
                    $estilo = match ($mascota->especie->nombre) {
                        'Perro' => ['icon' => 'dog', 'bg' => 'bg-sky-100 text-sky-600'],
                        'Gato' => ['icon' => 'cat', 'bg' => 'bg-violet-100 text-violet-600'],
                        'Pez' => ['icon' => 'fish', 'bg' => 'bg-orange-100 text-orange-600'],
                        'Ave' => ['icon' => 'dove', 'bg' => 'bg-emerald-100 text-emerald-600'],
                        'Reptil' => ['icon' => 'staff-snake', 'bg' => 'bg-red-100 text-red-600'],
                        'Caballo' => ['icon' => 'horse', 'bg' => 'bg-yellow-100 text-yellow-600'],
                        default => ['icon' => 'paw', 'bg' => 'bg-gray-100 text-gray-500'],
                    };
                @endphp

                <div
                    class="group bg-white border border-gray-100 rounded-xl p-3 flex items-center justify-between transition-all duration-200 hover:border-emerald-200 hover:shadow-md">

                    <div class="flex items-center gap-4">
                        <div
                            class="h-12 w-12 rounded-full flex items-center justify-center flex-shrink-0 {{ $estilo['bg'] }}">
                            <i class="fa-solid fa-{{ $estilo['icon'] }} text-lg"></i>
                        </div>
                        <div>
                            <h3
                                class="font-bold text-gray-800 text-base leading-tight group-hover:text-emerald-700 transition-colors">
                                {{ $mascota->nombre }}
                            </h3>
                            <span
                                class="text-xs font-medium text-gray-400 bg-gray-50 px-2 py-0.5 rounded-md border border-gray-100 mt-1 inline-block">
                                {{ $mascota->especie->nombre }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-btn-edti-delt :view-route="route('petMore', $mascota->id)" />
                        <button type="button"
                            class="text-gray-500 hover:text-red-600 hover:bg-red-50 p-2 rounded-full transition"
                            title="Eliminar" @click="$dispatch('confirmar-eliminacion', { id: {{ $mascota->id }} })">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        <div>
            {{ $pet->links('pagination::pagination') }}
        </div>
    @endif
</div>
