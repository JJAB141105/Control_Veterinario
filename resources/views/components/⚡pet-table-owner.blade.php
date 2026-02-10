<?php

use Livewire\Component;
use App\Models\Pet;

new class extends Component {
    public $pet;

    public function mount()
    {
        $this->pet = Pet::all();
    }
};
?>

<div>
    @if ($pet->isEmpty())
        <x-mensaje-defoult type="emerald">
            Mascotas
        </x-mensaje-defoult>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-1 gap-3">
            @foreach ($pet as $mascota)
                @php

                    switch ($mascota->especie->nombre) {
                        case 'Perro':
                            $svgpet = 'dog';
                            $color = 'h-10 w-10 rounded-full bg-sky-100 flex items-center justify-center text-sky-500';
                            break;
                        case 'Gato':
                            $svgpet = 'cat';
                            $color =
                                'h-10 w-10 rounded-full bg-violet-100 flex items-center justify-center text-violet-500';
                            break;
                        case 'Pez':
                            $svgpet = 'fish';
                            $color =
                                'h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-500';
                            break;
                        case 'Ave':
                            $svgpet = 'dove';
                            $color =
                                'h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500';
                            break;
                        case 'Reptil':
                            $svgpet = 'staff-snake';
                            $color = 'h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-500';
                            break;
                        case 'Caballo':
                            $svgpet = 'horse';
                            $color =
                                'h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-500';
                            break;
                        default:
                            $svgpet = 'paw';
                            $color =
                                'h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500';
                            break;
                    }
                @endphp
                <div>
                    <a href="{{ route('petMore', $mascota->id) }}"
                        class="cursor-pointer border-2 border-gray-100 rounded-xl p-3 flex items-center gap-3 transition-all duration-200 hover:border-teal-200 relative">
                        <div class="{{ $color }}">


                            <i class="fa-solid fa-{{ $svgpet }}"></i>

                        </div>
                        <div>
                            <p class="font-bold text-sm text-gray-800">
                                {{ $mascota->nombre }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $mascota->especie->nombre }}
                            </p>
                        </div>
                        <div>
                            asd
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
