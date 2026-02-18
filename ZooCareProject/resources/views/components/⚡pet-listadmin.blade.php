<?php

use Livewire\Component;
use App\Models\pet;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;
    public $ownerId;
    public function mount($ownerId)
    {
        $this->ownerId = $ownerId;
    }
    public function render()
    {
        $mascotas = pet::where('owner_id', $this->ownerId)->with('especie')->orderBy('created_at', 'desc')->paginate(6);

        return view('components.⚡pet-listadmin', [
            'mascotas' => $mascotas,
        ]);
    }
};
?>

<div class="w-full">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
        @foreach ($mascotas as $mascota)
            <a href="{{ route('user.petMore', $mascota->id) }}"
                class="border-2 rounded-xl p-3 flex items-center gap-3 transition-all duration-200 relative cursor-pointer hover:border-teal-400 hover:shadow-md">

                <div class="h-10 w-10 rounded-full flex items-center justify-center {{ $mascota->color_class }}">
                    <i class="fa-solid fa-{{ $mascota->icon_class }}"></i>
                </div>

                <div class="flex-1">
                    <p class="font-bold text-sm text-gray-800">
                        {{ $mascota->nombre }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ $mascota->especie->nombre }}
                    </p>
                </div>

                <div class="text-teal-500">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </div>
            </a>
        @endforeach
    </div>

    @if ($mascotas instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-4">
            {{ $mascotas->links('vendor.pagination.pagination') }}
        </div>
    @endif

</div>
