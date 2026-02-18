<?php

use App\Models\cita;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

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
    #[On('cita-creada')]
    public function refreshTable()
    {
        $this->resetPage();
    }
    public function with()
    {
        $citas = cita::query()
            ->where('id_owner', auth()->id())
            ->when($this->search, function ($query) {
                $query
                    ->whereHas('pet', function ($q) {
                        $q->where('nombre', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('veterinary', function ($q) {
                        $q->where('nombre', 'like', '%' . $this->search . '%')->orWhere('apellido', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->estado, function ($query) {
                $query->where('estado', 'like', '%' . $this->estado . '%');
            })
            ->when($this->otrosfiltros, function ($query) {
                if ($this->otrosfiltros == 'Srecetas') {
                    $query->where('recipe_medico', '=', null);
                }
                if ($this->otrosfiltros == 'Crecetas') {
                    $query->where('recipe_medico', '!=', null);
                }
                if ($this->otrosfiltros == 'Marecientes') {
                    $query->orderBy('fecha', 'asc');
                }
                if ($this->otrosfiltros == 'Merecientes') {
                    $query->orderBy('fecha', 'desc');
                }
            })
            ->paginate(5);
        return [
            'citas' => $citas,
        ];
    }
    #[On('deleteCita')]
    public function deleteCita($id)
    {
        $cita = cita::find($id);

        if ($cita) {
            $cita->delete();
            $this->dispatch('eliminada-cita', message: 'Cita eliminada correctamente.', type: 'success');
        }
    }
    public function limpiarFiltros()
    {
        $this->reset(['search', 'estado', 'otrosfiltros']);
        $this->resetPage();
    }
};
?>

<div
    class="w-full max-w-6xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">
    <h2 class="text-2xl font-bold text-gray-800">Citas Programadas</h2>
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b border-gray-100 pb-4">

        @include('partials.Citas.CitaFilterOwner')
    </div>

    @if ($citas->isEmpty())
        <div
            class="flex flex-col items-center justify-center py-12 text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
            <x-mensaje-defoult type="emerald">Citas</x-mensaje-defoult>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-emerald-100 shadow-sm w-auto">
            <table class="w-full text-center border-collapse">
                <thead class="bg-emerald-600 text-white">
                    <tr>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Mascota</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Veterinario</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm hidden md:table-cell">Fecha</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Estado</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-50 bg-white">
                    @foreach ($citas as $item)
                        <tr class="hover:bg-emerald-50 transition-colors">
                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm font-medium">
                                {{ $item->pet->nombre ?? $item->id_pet }}
                            </td>
                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm">
                                {{ $item->veterinary->nombre }} <span
                                    class="hidden md:inline">{{ $item->veterinary->apellido }}</span>
                            </td>
                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-xs hidden md:table-cell">
                                <span class="bg-gray-100 px-2 py-1 rounded text-gray-600 border border-gray-200">
                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-sm whitespace-nowrap">
                                @if ($item->estado == 'Pendiente')
                                    <span
                                        class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">Pendiente</span>
                                @elseif ($item->estado == 'Atendida')
                                    <span
                                        class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">Atendida</span>
                                @elseif ($item->estado == 'Cancelada')
                                    <span
                                        class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Cancelada</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex justify-center items-center gap-2">
                                    @if ($item->estado == 'Pendiente')
                                        <x-btn-edti-delt :edit-route="route('editCitaOwner', $item->id)" />
                                    @else
                                        <x-btn-edti-delt :view-route="route('CitaMoreOwner', $item->id)" />
                                    @endif
                                    <x-btn-edti-delt :download-route="route('downloadCitaPdf', $item->id)" />
                                    <button type="button"
                                        class="text-gray-500 hover:text-red-600 hover:bg-red-50 p-2 rounded-full transition"
                                        title="Eliminar"
                                        @click="$dispatch('confirmar-eliminacion', { id: {{ $item->id }} })">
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
        </div>

        <div class="mt-6">
            {{ $citas->links('pagination::pagination') }}
        </div>
    @endif
    <x-mensaje-instruc color="emerald"
        mensaje="El estado puede ser alterado por el veterinario antes de la consulta"></x-mensaje-instruc>
</div>
