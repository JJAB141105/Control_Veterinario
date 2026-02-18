<?php

use Livewire\Component;
use App\Models\cita;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $citas;
    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $estado = '';
    public $otrosfiltros = '';
    public function updatesearch()
    {
        $this->resetPage();
    }
    public function with()
    {
        $citas = cita::query()
            ->when($this->search, function ($query) {
                $query
                    ->where('id_owner', 'like', '%' . $this->search . '%')
                    ->orWhere('id_pet', 'like', '%' . $this->search . '%')
                    ->orWhere('id_veterinary', 'like', '%' . $this->search . '%')
                    ->orWhere('estado', 'like', '%' . $this->search . '%');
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
                    $query->orderBy('fecha', 'desc');
                }
                if ($this->otrosfiltros == 'Merecientes') {
                    $query->orderBy('fecha', 'asc');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        return [
            'citas' => $citas,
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
            <x-mensaje-defoult type="teal">Citas</x-mensaje-defoult>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-teal-100 shadow-sm w-auto">
            <table class="w-full text-center border-collapse">
                <thead class="bg-teal-700 text-white">
                    <tr>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Dueño</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm hidden md:table-cell">Mascota</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Veterinario</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm hidden md:table-cell">Fecha
                            Programada</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Estado</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap text-sm">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-teal-50 bg-white">
                    @foreach ($citas as $item)
                        <tr class="hover:bg-teal-50 transition-colors">
                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm">
                                {{ $item->owner->nombre }} <span
                                    class="hidden md:inline">{{ $item->owner->apellido }}</span>
                                <span class="md:hidden">{{ $item->pet->nombre ?? $item->id_pet }}</span>
                            </td>

                            <td
                                class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm font-medium hidden md:table-cell">
                                {{ $item->pet->nombre ?? $item->id_pet }}
                            </td>

                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap text-sm">
                                <span class="hidden md:inline">{{ $item->veterinary->nombre }}
                                    {{ $item->veterinary->apellido }}</span>
                                <span class="md:hidden">{{ $item->veterinary->nombre }}</span>
                            </td>

                            <td class="py-3 px-4 text-gray-700 hidden md:table-cell">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-gray-800 text-sm">
                                        {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                    </span>

                                    <span class="text-xs text-gray-500 italic">
                                        {{ \Carbon\Carbon::parse($item->fecha)->locale('es')->diffForHumans() }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-3 px-4 text-sm">
                                @if ($item->estado == 'Pendiente')
                                    <span
                                        class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">
                                        Pendiente
                                    </span>
                                @elseif ($item->estado == 'Atendida')
                                    <span
                                        class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">
                                        Atendida
                                    </span>
                                @elseif ($item->estado == 'Cancelada')
                                    <span
                                        class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">
                                        Cancelada
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4">
                                <div class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                    <x-btn-edti-delt :view-route="route('citas.citasmore', $item->id)" :delete-route="route('destroyCita', $item->id)" />

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-mensaje-instruc color="teal" mensaje="Las citas pendientes seran atendidas por el veterinario asignado." />

        <div class="mt-4">
            {{ $citas->links('pagination::pagination') }}
        </div>
    @endif
</div>
