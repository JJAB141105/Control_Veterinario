<?php

use Livewire\Component;
use App\Models\Tratamiento;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $estado = '';
    public $otrosfiltros = '';
    public function updatedSearch()
    {
        $this->resetPage();
    }
    #[On('tratamiento-creado')]
    public function refreshTable()
    {
        $this->resetPage();
    }

    #[On('delete-tratamiento')]
    public function delete($id)
    {
        $tratamiento = Tratamiento::find($id);
        if ($tratamiento) {
            $tratamiento->delete();
            $this->dispatch('tratamiento-deleted');
        }
    }

    public function with()
    {
        $tratamientos = Tratamiento::query()
            ->select('tratamientos.*')

            ->when($this->search, function ($query) {
                $query
                    ->join('citas', 'tratamientos.id_cita', '=', 'citas.id')
                    ->join('pets', 'citas.id_pet', '=', 'pets.id')
                    ->join('owner', 'citas.id_owner', '=', 'owner.id')
                    ->where(function ($subQuery) {
                        $subQuery
                            ->where('pets.nombre', 'like', '%' . $this->search . '%')
                            ->orWhere('citas.id', 'like', '%' . $this->search . '%') // Especificamos tabla citas
                            ->orWhere('owner.nombre', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->estado, function ($query) {
                if ($this->estado == 'Finalizado') {
                    $query->where('tratamientos.estado', 'Finalizado');
                } else {
                    $query->where('tratamientos.estado', 'En Proceso');
                }
            })
            ->when($this->otrosfiltros, function ($query) {
                if ($this->otrosfiltros == 'Marecientes') {
                    $query->orderBy('tratamientos.fecha_inicio', 'desc');
                } elseif ($this->otrosfiltros == 'Merecientes') {
                    $query->orderBy('tratamientos.fecha_inicio', 'asc');
                } elseif ($this->otrosfiltros == 'CVacuna') {
                    $query->whereNotNull('tratamientos.vacuna_id');
                } elseif ($this->otrosfiltros == 'SVacuna') {
                    $query->whereNull('tratamientos.vacuna_id');
                }
            })
            ->paginate(6);

        return [
            'tratamientos' => $tratamientos,
        ];
    }

    public function limpiarFiltros()
    {
        $this->reset(['search', 'estado', 'otrosfiltros']);
        $this->resetPage();
    }
};
?>

<div>

    <div>
        @include('partials.Tratamientos.TratamientoFilters')
    </div>
    @if ($tratamientos->isEmpty())
        <div
            class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
            <x-mensaje-defoult type="red" mensaje="registrados.">tratamientos</x-mensaje-defoult>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-red-100 shadow-sm w-auto">
            <table class="w-full text-center border-collapse">
                <thead class="bg-red-900 text-white">
                    <tr>
                        <th class="py-4 px-4 font-semibold text-sm hidden md:table-cell">Mascota</th>
                        <th class="py-4 px-4 font-semibold text-sm">Dueño</th>
                        <th class="py-4 px-4 font-semibold text-sm">Diagnóstico</th>
                        <th class="py-4 px-4 font-semibold text-sm hidden md:table-cell">Periodo</th>
                        <th class="py-4 px-4 font-semibold text-sm">Estado</th>
                        <th class="py-4 px-4 font-semibold text-sm hidden md:table-cell">Vacuna</th>
                        <th class="py-4 px-4 font-semibold text-sm">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white-50 bg-white">
                    @foreach ($tratamientos as $t)
                        <tr class="hover:bg-white-50 transition-colors">
                            <td class="py-4 px-4 text-gray-800 font-bold hidden md:table-cell">
                                {{ $t->cita->pet->nombre }}</td>
                            <td class="py-4 px-4 text-gray-600 text-sm">
                                {{ $t->cita->owner->nombre }} {{ $t->cita->owner->apellido }}
                                <div class="md:hidden text-xs text-gray-400 mt-1">
                                    {{ $t->cita->pet->nombre }}
                                </div>
                            </td>
                            <td class="py-4 px-4 text-gray-700 italic">"{{ Str::limit($t->descripcion, 20) }}"</td>
                            <td class="py-4 px-4 text-xs hidden md:table-cell">
                                <div class="flex flex-col">
                                    <span class="text-gray-800 text-sm">
                                        {{ \Carbon\Carbon::parse($t->fecha_inicio)->format('d/m/Y') }} -
                                        {{ \Carbon\Carbon::parse($t->fecha_fin)->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                @if ($t->estado == 'Finalizado')
                                    <span
                                        class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">Finalizado</span>
                                @else
                                    <span
                                        class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">En_Proceso</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-gray-600 text-sm hidden md:table-cell">
                                @if ($t->vacuna_id)
                                    Si : {{ $t->vacuna->nombre }}
                                @else
                                    No
                                @endif
                            </td>
                            <td class="py-3 px-4 flex flex-col lg:flex-row gap-1">
                                @if ($t->estado == 'Finalizado')
                                    <x-btn-edti-delt :view-route="route('admin.tratamientos.more', $t->id)" />
                                @else
                                    <x-btn-edti-delt :edit-route="route('admin.tratamientos.edit', $t->id)" />
                                @endif
                                <button type="button" onclick="confirmDelete('{{ $t->id }}')"
                                    class="text-gray-500 hover:text-red-600 hover:bg-red-50 p-2 rounded-full transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $tratamientos->links('pagination::pagination') }}</div>
    @endif

</div>
