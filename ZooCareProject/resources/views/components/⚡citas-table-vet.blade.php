<?php

use Livewire\Component;
use App\Models\cita;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $estado = '';
    public $otrosfiltros = '';

    public function updatesearch()
    {
        $this->resetPage();
    }
    public function updateestado()
    {
        $this->resetPage();
    }
    public function updateotrosfiltros()
    {
        $this->resetPage();
    }

    public function with()
    {
        $query = cita::query()->where('id_veterinary', Auth::guard('veterinary')->id());

        $query->when($this->search, function ($q) {
            $q->where(function ($sub) {
                $sub->whereHas('owner', function ($o) {
                    $o->where('nombre', 'like', '%' . $this->search . '%')->orWhere('apellido', 'like', '%' . $this->search . '%');
                })->orWhereHas('pet', function ($p) {
                    $p->where('nombre', 'like', '%' . $this->search . '%');
                });
            });
        });

        $query->when($this->estado, function ($q) {
            $q->where('estado', $this->estado);
        });

        $query->when(
            $this->otrosfiltros,
            function ($q) {
                if ($this->otrosfiltros == 'Srecetas') {
                    $q->where(function ($query) {
                        $query->whereNull('recipe_medico')->orWhere('recipe_medico', '');
                    });
                }
                if ($this->otrosfiltros == 'Crecetas') {
                    $q->whereNotNull('recipe_medico')->where('recipe_medico', '!=', '');
                }

                if ($this->otrosfiltros == 'Marecientes') {
                    $q->orderBy('fecha', 'asc');
                }
                if ($this->otrosfiltros == 'Merecientes') {
                    $q->orderBy('fecha', 'desc');
                }
            },
            function ($q) {
                $q->latest();
            },
        );

        return [
            'citas' => $query->paginate(6),
        ];
    }

    public function limpiarFiltros()
    {
        $this->reset(['search', 'estado', 'otrosfiltros']);
        $this->resetPage();
    }
};
?>

<div class="w-full flex flex-col gap-4">
    @include('partials.Citas.CitaFilterAdmin')

    @if ($citas->isEmpty())
        <div
            class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
            <x-mensaje-defoult type="indigo">No se encontraron citas con estos filtros</x-mensaje-defoult>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-indigo-100 shadow-sm w-auto">
            <table class="w-full text-center border-collapse">
                <thead class="bg-teal-600 text-white">
                    <tr>
                        <th class="py-4 px-4 font-semibold text-sm">Dueño</th>
                        <th class="py-4 px-4 font-semibold text-sm">Mascota</th>
                        <th class="py-4 px-4 font-semibold text-sm">Fecha</th>
                        <th class="py-4 px-4 font-semibold text-sm">Estado</th>
                        <th class="py-4 px-4 font-semibold text-sm">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-teal-50 bg-white">
                    @foreach ($citas as $item)
                        <tr class="hover:bg-teal-50 transition-colors">
                            <td class="py-3 px-4 text-gray-700 text-sm">
                                {{ $item->owner->nombre }} {{ $item->owner->apellido }}
                            </td>
                            <td class="py-3 px-4 text-gray-900 font-bold text-sm">
                                {{ $item->pet->nombre }}
                            </td>
                            <td class="py-3 px-4 text-gray-700 text-xs">
                                <span class="bg-indigo-100 px-2 py-1 rounded text-gray-600 border border-gray-200">
                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-sm">
                                <span
                                    class="py-1 px-3 rounded-full text-xs font-bold border 
                                    {{ $item->estado == 'Pendiente' ? 'bg-orange-100 text-orange-700 border-orange-200' : '' }}
                                    {{ $item->estado == 'Atendida' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : '' }}
                                    {{ $item->estado == 'Cancelada' ? 'bg-red-100 text-red-700 border-red-200' : '' }}">
                                    {{ $item->estado }}
                                </span>
                            </td>
                            <td class="py-3 px-4">

                                <x-btn-simple href="{{ route('veterinary.atender', $item->id) }}"
                                    type="teal">Atender</x-btn-simple>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $citas->links('pagination::pagination') }}
        </div>
    @endif
</div>
